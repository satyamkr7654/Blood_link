<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\User;

class BloodBankController extends Controller
{
    public function index()
    {
        // FIX: Added pagination - previously used ->get() and loaded all records
        $bloodBanks = BloodBank::with('user')->latest()->paginate(15);
        return view('admin.blood_banks.index', compact('bloodBanks'));
    }

    public function verify($id)
    {
        // FIX: Authorization check controller level par
        abort_unless(auth()->user()->isAdmin(), 403);

        $bloodBank = BloodBank::findOrFail($id);
        $bloodBank->update(['is_verified' => !$bloodBank->is_verified]);

        $status = $bloodBank->is_verified ? 'verified' : 'unverified';
        return back()->with('success', "Blood bank has been {$status} successfully.");
    }
}