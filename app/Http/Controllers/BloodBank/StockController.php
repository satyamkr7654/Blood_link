<?php
namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\BloodStock;
use App\Models\BloodStockBatch;
use Illuminate\Http\Request;

class StockController extends Controller
{
    private const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

    public function index()
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->first();
        if (!$bloodBank) {
            return redirect()->route('blood_bank.profile.create')
                ->with('error', 'Please complete your profile first.');
        }

        $autoRemovedUnits = $this->cleanupExpiredBatches($bloodBank);

        $stocks = BloodStock::where('blood_bank_id', $bloodBank->id)->get()->keyBy('group_type');
        $expiringSoonBatches = BloodStockBatch::query()
            ->whereHas('stock', fn ($q) => $q->where('blood_bank_id', $bloodBank->id))
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addDays(3)->toDateString())
            ->orderBy('expiry_date')
            ->get();

        $trackedBatches = BloodStockBatch::query()
            ->with('stock')
            ->whereHas('stock', fn ($q) => $q->where('blood_bank_id', $bloodBank->id))
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->orderBy('expiry_date')
            ->get();

        $groups = self::BLOOD_GROUPS;
        return view('blood_bank.stock.index', compact(
            'stocks',
            'groups',
            'bloodBank',
            'expiringSoonBatches',
            'trackedBatches',
            'autoRemovedUnits'
        ));
    }

    public function update(Request $request)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();
        $groups    = self::BLOOD_GROUPS;

        // FIX: Added input validation - previously missing, allowing invalid/negative values
        $validationRules = [];
        foreach ($groups as $group) {
            $key = 'stock.' . str_replace(['+', '-'], ['plus', 'minus'], $group);
            $validationRules[$key] = 'nullable|integer|min:0|max:99999';
        }
        $request->validate($validationRules);

        foreach ($groups as $group) {
            $key   = 'stock.' . str_replace(['+', '-'], ['plus', 'minus'], $group);
            $units = (int) ($request->input($key, 0));

            BloodStock::updateOrCreate(
                ['blood_bank_id' => $bloodBank->id, 'group_type' => $group],
                ['units_available' => $units]
            );
        }

        return back()->with('success', 'Stock updated successfully!');
    }

    public function addBatch(Request $request)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();

        $request->validate([
            'group_type' => ['required', 'in:' . implode(',', self::BLOOD_GROUPS)],
            'units' => ['required', 'integer', 'min:1', 'max:99999'],
            'expiry_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $stock = BloodStock::firstOrCreate(
            ['blood_bank_id' => $bloodBank->id, 'group_type' => $request->string('group_type')->toString()],
            ['units_available' => 0]
        );

        BloodStockBatch::create([
            'blood_stock_id' => $stock->id,
            'units' => (int) $request->input('units'),
            'expiry_date' => $request->date('expiry_date'),
        ]);

        $stock->increment('units_available', (int) $request->input('units'));

        return back()->with('success', 'Expiry-tracked stock batch added successfully.');
    }

    private function cleanupExpiredBatches(BloodBank $bloodBank): int
    {
        $expiredBatches = BloodStockBatch::query()
            ->whereHas('stock', fn ($q) => $q->where('blood_bank_id', $bloodBank->id))
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->get();

        $removedUnits = 0;

        foreach ($expiredBatches as $batch) {
            $stock = $batch->stock;

            if ($stock) {
                $stock->units_available = max(0, (int) $stock->units_available - (int) $batch->units);
                $stock->save();
            }

            $removedUnits += (int) $batch->units;
        }

        BloodStockBatch::query()
            ->whereIn('id', $expiredBatches->pluck('id'))
            ->delete();

        return $removedUnits;
    }
}