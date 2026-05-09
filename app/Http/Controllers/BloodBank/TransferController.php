<?php

namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\InterBankTransfer;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    private const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

    public function index()
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->first();
        if (!$bloodBank) {
            return redirect()->route('blood_bank.profile.create')
                ->with('error', 'Please complete your profile first.');
        }

        // Incoming requests (other banks want stock from us)
        $incoming = InterBankTransfer::with('fromBank')
            ->where('to_bank_id', $bloodBank->id)
            ->latest()
            ->get();

        // Outgoing requests (we want stock from other banks)
        $outgoing = InterBankTransfer::with('toBank')
            ->where('from_bank_id', $bloodBank->id)
            ->latest()
            ->get();

        // All other verified blood banks to request from
        $otherBanks = BloodBank::where('id', '!=', $bloodBank->id)
            ->where('is_verified', true)
            ->get();

        $groups = self::BLOOD_GROUPS;

        return view('blood_bank.transfers.index', compact(
            'bloodBank', 'incoming', 'outgoing', 'otherBanks', 'groups'
        ));
    }

    public function store(Request $request)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();

        $request->validate([
            'to_bank_id'      => ['required', 'exists:blood_banks,id'],
            'blood_group'     => ['required', 'in:' . implode(',', self::BLOOD_GROUPS)],
            'units_requested' => ['required', 'integer', 'min:1', 'max:9999'],
            'message'         => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->integer('to_bank_id') === $bloodBank->id) {
            return back()->with('error', 'You cannot request from yourself.');
        }

        InterBankTransfer::create([
            'from_bank_id'    => $bloodBank->id,
            'to_bank_id'      => $request->integer('to_bank_id'),
            'blood_group'     => $request->string('blood_group'),
            'units_requested' => $request->integer('units_requested'),
            'message'         => $request->input('message'),
            'status'          => 'pending',
        ]);

        return back()->with('success', 'Transfer request sent successfully!');
    }

    public function accept(Request $request, $id)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();
        $transfer  = InterBankTransfer::where('to_bank_id', $bloodBank->id)->findOrFail($id);

        if (!$transfer->isPending()) {
            return back()->with('error', 'Transfer is not pending.');
        }

        $request->validate([
            'units_sent' => ['required', 'integer', 'min:1', 'max:' . $transfer->units_requested],
        ]);

        $transfer->update([
            'status'     => 'accepted',
            'units_sent' => $request->integer('units_sent'),
        ]);

        return back()->with('success', "Transfer accepted! Sending {$request->integer('units_sent')} units of {$transfer->blood_group}.");
    }

    public function decline($id)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();
        $transfer  = InterBankTransfer::where('to_bank_id', $bloodBank->id)->findOrFail($id);

        if (!$transfer->isPending()) {
            return back()->with('error', 'Transfer is not pending.');
        }

        $transfer->update(['status' => 'declined']);
        return back()->with('success', 'Transfer request declined.');
    }

    public function cancel($id)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();
        $transfer  = InterBankTransfer::where('from_bank_id', $bloodBank->id)->findOrFail($id);

        if (!$transfer->isPending()) {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $transfer->update(['status' => 'cancelled']);
        return back()->with('success', 'Transfer request cancelled.');
    }
}
