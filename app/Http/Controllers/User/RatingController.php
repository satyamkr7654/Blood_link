<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\BloodBankRating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, $bankId)
    {
        $bank = BloodBank::findOrFail($bankId);

        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        // Upsert — user can update their existing rating
        BloodBankRating::updateOrCreate(
            ['blood_bank_id' => $bank->id, 'user_id' => auth()->id()],
            ['rating' => $request->integer('rating'), 'review' => $request->input('review')]
        );

        return back()->with('success', 'Thank you for rating ' . $bank->name . '!');
    }
}
