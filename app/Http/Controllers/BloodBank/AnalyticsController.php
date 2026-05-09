<?php

namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\BloodRequest;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->first();
        if (!$bloodBank) {
            return redirect()->route('blood_bank.profile.create')
                ->with('error', 'Please complete your profile first.');
        }

        // ── Total requests received by this blood bank ──
        $totalReceived = BloodRequest::where('blood_bank_id', $bloodBank->id)->count()
            + BloodRequest::where('status', 'pending')->count(); // pending = visible to all

        // Requests fulfilled by this blood bank
        $totalFulfilled = BloodRequest::where('blood_bank_id', $bloodBank->id)
            ->where('status', 'fulfilled')
            ->count();

        // Total pending (global)
        $totalPending = BloodRequest::where('status', 'pending')->count();

        // Fulfillment rate %
        $allRequests = BloodRequest::count();
        $fulfillmentRate = $allRequests > 0
            ? round(($totalFulfilled / $allRequests) * 100, 1)
            : 0;

        // ── Most demanded blood group (all pending requests) ──
        $mostDemanded = BloodRequest::select('required_group', DB::raw('count(*) as total'))
            ->where('status', 'pending')
            ->groupBy('required_group')
            ->orderByDesc('total')
            ->first();

        // ── Monthly graph — fulfilled by this bank, last 6 months ──
        $monthlyData = BloodRequest::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('count(*) as total')
            )
            ->where('blood_bank_id', $bloodBank->id)
            ->where('status', 'fulfilled')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Fill missing months with 0
        $months = [];
        $counts = [];
        for ($i = 5; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $label = now()->subMonths($i)->format('M Y');
            $months[] = $label;
            $record = $monthlyData->firstWhere('month', $key);
            $counts[] = $record ? (int) $record->total : 0;
        }

        // ── Blood group breakdown — fulfilled by this bank ──
        $groupBreakdown = BloodRequest::select('required_group', DB::raw('count(*) as total'))
            ->where('blood_bank_id', $bloodBank->id)
            ->where('status', 'fulfilled')
            ->groupBy('required_group')
            ->orderByDesc('total')
            ->get();

        return view('blood_bank.analytics.index', compact(
            'bloodBank',
            'totalReceived',
            'totalFulfilled',
            'totalPending',
            'fulfillmentRate',
            'mostDemanded',
            'months',
            'counts',
            'groupBreakdown'
        ));
    }
}
