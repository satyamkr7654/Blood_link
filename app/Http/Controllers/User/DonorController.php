<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DonorController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $leaderboard = User::query()
            ->where('is_donor', true)
            ->orderByDesc('donor_points')
            ->orderByDesc('total_donations')
            ->take(10)
            ->get();

        return view('user.donor.index', [
            'user' => $user,
            'isEligible' => $user->isEligibleToDonate(),
            'nextEligibleDate' => $user->nextDonationEligibleDate(),
            'badges' => $user->donorBadges(),
            'leaderboard' => $leaderboard,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->is_donor) {
            return back()->with('success', 'You are already registered as a donor.');
        }

        $user->update([
            'is_donor' => true,
            'donor_registered_at' => now(),
        ]);

        return back()->with('success', 'Donor registration successful.');
    }

    public function recordDonation(Request $request): RedirectResponse
    {
        $request->validate([
            'donation_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $user = $request->user();

        if (! $user->is_donor) {
            return back()->with('error', 'Please register as a donor first.');
        }

        if (! $user->isEligibleToDonate()) {
            $nextDate = optional($user->nextDonationEligibleDate())->format('d M Y');
            return back()->with('error', "You are not eligible yet. Next eligibility: {$nextDate}.");
        }

        $user->update([
            'last_donation_at' => $request->date('donation_date'),
            'total_donations' => $user->total_donations + 1,
            'donor_points' => $user->donor_points + 100,
        ]);

        return back()->with('success', 'Donation recorded. You earned 100 donor points.');
    }

    public function donorCard(Request $request): Response
    {
        $user = $request->user();

        abort_unless($user->is_donor, 403, 'Only registered donors can download a donor card.');

        $certificateId = $this->buildCertificateId($user);
        $verificationPayload = [
            'certificate_id' => $certificateId,
            'name' => $user->name,
            'blood_group' => $user->blood_group,
            'registered_on' => optional($user->donor_registered_at)->toDateString(),
            'issued_at' => now()->toIso8601String(),
        ];

        $renderer = new ImageRenderer(
            new RendererStyle(160),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrSvg = $writer->writeString(json_encode($verificationPayload));
        $qrDataUri = 'data:image/svg+xml;base64,'.base64_encode($qrSvg);

        $signaturePath = '/Users/rajmohan/.cursor/projects/Users-rajmohan-bloodlink/assets/PHOTO-2026-04-29-17-19-38-7aa15e3c-3111-42c8-9e97-27989ea00ff6.png';
        $signatureDataUri = null;
        if (is_readable($signaturePath)) {
            $signatureDataUri = 'data:image/png;base64,'.base64_encode((string) file_get_contents($signaturePath));
        }

        $pdf = Pdf::loadView('user.donor.card-pdf', [
            'user' => $user,
            'isEligible' => $user->isEligibleToDonate(),
            'nextEligibleDate' => $user->nextDonationEligibleDate(),
            'certificateId' => $certificateId,
            'qrDataUri' => $qrDataUri,
            'signatureDataUri' => $signatureDataUri,
        ]);

        return $pdf->download('donor-card-'.$user->id.'.pdf');
    }

    private function buildCertificateId(User $user): string
    {
        $registeredDate = optional($user->donor_registered_at)->format('Ymd') ?? now()->format('Ymd');
        $checksum = strtoupper(substr(sha1($user->id.'|'.$user->email.'|'.$registeredDate), 0, 6));

        return "BL-{$registeredDate}-{$user->id}-{$checksum}";
    }
}
