<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BloodBank;
use App\Models\BloodRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBanks    = BloodBank::count();
        $totalDonors   = User::where('role', 'user')->count();
        $pendingBanks  = BloodBank::where('is_verified', false)->count();
        $activeRequests = BloodRequest::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalBanks', 'totalDonors', 'pendingBanks', 'activeRequests'
        ));
    }
}