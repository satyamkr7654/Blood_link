<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $bloodBanks = BloodBank::with(['user', 'bloodStock'])->get();

        // Aggregate overall stock
        $overallStock = [
            'A+' => 0, 'A-' => 0, 'B+' => 0, 'B-' => 0,
            'O+' => 0, 'O-' => 0, 'AB+' => 0, 'AB-' => 0
        ];

        $totalSystemUnits = 0;
        $criticalBanks = collect();

        foreach ($bloodBanks as $bank) {
            $bankTotal = 0;

            foreach ($bank->bloodStock as $stock) {
                $group = $stock->group_type;
                if (array_key_exists($group, $overallStock)) {
                    $units = (int) $stock->units_available;
                    $overallStock[$group] += $units;
                    $bankTotal += $units;
                    $totalSystemUnits += $units;
                }
            }

            // Attach pre-computed total for easier rendering in the view.
            $bank->total_stock_units = $bankTotal;

            // Define critical logic: if a blood bank has less than 20 units in total, or less than 5 units in a common group (like O+)
            // Let's use total units < 20 for simplicity
            if ($bankTotal < 20) {
                $criticalBanks->push([
                    'bank' => $bank,
                    'total_stock' => $bankTotal,
                    'is_verified' => $bank->is_verified
                ]);
            }
        }

        // Sort critical banks by lowest stock first
        $criticalBanks = $criticalBanks->sortBy('total_stock')->values();

        return view('admin.stock.index', compact('overallStock', 'totalSystemUnits', 'criticalBanks', 'bloodBanks'));
    }
}
