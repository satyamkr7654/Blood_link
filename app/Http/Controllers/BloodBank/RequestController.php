<?php

namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use App\Models\BloodBank;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function index()
    {
        // Get the current user's blood bank
        $bloodBank = BloodBank::where('user_id', auth()->id())->first();

        if (!$bloodBank) {
            return redirect()->route('blood_bank.profile.create')
                ->with('error', 'Please complete your profile first.');
        }

        if (!$bloodBank->is_verified) {
            return redirect()->route('blood_bank.dashboard')
                ->with('error', 'Your blood bank is not verified yet. Verification is required to fulfill requests.');
        }

        // Show pending requests and requests fulfilled by THIS blood bank
        $requests = BloodRequest::with('user')
            ->where('status', 'pending')
            ->orWhere(function($query) use ($bloodBank) {
                $query->where('status', 'fulfilled')
                      ->where('blood_bank_id', $bloodBank->id);
            })
            ->latest()
            ->paginate(15);

        return view('blood_bank.requests.index', compact('requests', 'bloodBank'));
    }

    public function fulfill($id)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->first();

        if (!$bloodBank || !$bloodBank->is_verified) {
            return back()->with('error', 'You cannot fulfill requests (profile is incomplete or unverified).');
        }

        $bloodRequest = BloodRequest::findOrFail($id);

        if ($bloodRequest->status !== 'pending') {
            return back()->with('error', 'This request is no longer pending.');
        }

        $bloodRequest->update([
            'status' => 'fulfilled',
            'blood_bank_id' => $bloodBank->id
        ]);

        // Option to notify user can be added here in future via events

        return back()->with('success', 'Request fulfilled successfully! The user can now view your details.');
    }
}
