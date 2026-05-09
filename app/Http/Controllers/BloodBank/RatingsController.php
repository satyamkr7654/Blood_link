<?php

namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\BloodBankRating;

class RatingsController extends Controller
{
    public function index()
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->first();
        if (!$bloodBank) {
            return redirect()->route('blood_bank.profile.create')
                ->with('error', 'Please complete your profile first.');
        }

        $ratings = BloodBankRating::with('user')
            ->where('blood_bank_id', $bloodBank->id)
            ->latest()
            ->paginate(15);

        $avgRating    = round(BloodBankRating::where('blood_bank_id', $bloodBank->id)->avg('rating') ?? 0, 1);
        $totalRatings = BloodBankRating::where('blood_bank_id', $bloodBank->id)->count();

        // Distribution (1–5 stars count)
        $distribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $distribution[$i] = BloodBankRating::where('blood_bank_id', $bloodBank->id)
                ->where('rating', $i)
                ->count();
        }

        return view('blood_bank.ratings.index', compact(
            'bloodBank', 'ratings', 'avgRating', 'totalRatings', 'distribution'
        ));
    }
}
