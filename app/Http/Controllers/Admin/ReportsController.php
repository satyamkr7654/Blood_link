<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use App\Models\BloodBank;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function index()
    {
        // 1. Blood group wise demand (Donut Chart)
        $bloodGroupDemand = BloodRequest::select('required_group', DB::raw('count(*) as total'))
            ->groupBy('required_group')
            ->orderByDesc('total')
            ->get();

        // 2. Most requested blood groups (Top 5)
        $topBloodGroups = $bloodGroupDemand->take(5);

        // 3. Monthly requests (Last 6 months) for Line/Bar Chart
        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
        $monthlyRequestsRaw = BloodRequest::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('count(*) as total')
        )
        ->where('created_at', '>=', $sixMonthsAgo)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Format for Chart.js
        $months = [];
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStr = now()->subMonths($i)->format('Y-m');
            $months[] = now()->subMonths($i)->format('M Y');
            $count = $monthlyRequestsRaw->where('month', $monthStr)->first();
            $monthlyCounts[] = $count ? $count->total : 0;
        }

        // 4. Blood bank wise stock comparison (Top 10 banks by total stock)
        $bloodBanksStock = BloodBank::with('user')->get()->map(function($bank) {
            $stock = is_string($bank->stock_details) ? json_decode($bank->stock_details, true) : $bank->stock_details;
            $totalStock = 0;
            if (is_array($stock)) {
                $totalStock = array_sum(array_column($stock, 'units'));
            }
            return [
                'name' => $bank->name,
                'total_stock' => $totalStock
            ];
        })->sortByDesc('total_stock')->take(10)->values();

        return view('admin.reports.index', compact(
            'bloodGroupDemand', 'topBloodGroups', 'months', 'monthlyCounts', 'bloodBanksStock'
        ));
    }
}
