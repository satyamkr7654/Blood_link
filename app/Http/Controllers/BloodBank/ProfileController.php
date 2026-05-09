<?php

namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Show blood bank profile creation form.
     */
    public function create()
    {
        $existing = BloodBank::where('user_id', auth()->id())->first();
        if ($existing) {
            return redirect()->route('blood_bank.dashboard');
        }
        return view('blood_bank.profile.create');
    }

    /**
     * Store a new blood bank profile.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string',
            'contact'        => 'required|string|max:20',
            'license_number' => 'nullable|string|max:100',
            'latitude'       => 'nullable|numeric|between:-90,90',
            'longitude'      => 'nullable|numeric|between:-180,180',
        ]);

        BloodBank::create([
            'user_id'        => auth()->id(),
            'name'           => $request->name,
            'address'        => $request->address,
            'contact'        => $request->contact,
            'license_number' => $request->license_number,
            'latitude'       => $request->latitude ?? null,
            'longitude'      => $request->longitude ?? null,
            'is_verified'    => false,
        ]);

        return redirect()->route('blood_bank.dashboard')
            ->with('success', 'Blood bank profile submitted successfully! It will be reviewed by admin.');
    }

    /**
     * FIX: Edit form - previously missing (only create existed).
     */
    public function edit()
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();
        return view('blood_bank.profile.edit', compact('bloodBank'));
    }

    /**
     * FIX: Update method - previously missing.
     */
    public function update(Request $request)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();

        $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string',
            'contact'        => 'required|string|max:20',
            'license_number' => 'nullable|string|max:100',
            'latitude'       => 'nullable|numeric|between:-90,90',
            'longitude'      => 'nullable|numeric|between:-180,180',
        ]);

        $bloodBank->update([
            'name'           => $request->name,
            'address'        => $request->address,
            'contact'        => $request->contact,
            'license_number' => $request->license_number,
            'latitude'       => $request->latitude ?? $bloodBank->latitude,
            'longitude'      => $request->longitude ?? $bloodBank->longitude,
        ]);

        return redirect()->route('blood_bank.dashboard')
            ->with('success', 'Profile updated successfully!');
    }
}