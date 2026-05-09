<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\BloodStock;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        $groups   = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
        $allBanks = BloodBank::where('is_verified', true)->get();
        return view('user.search.index', compact('groups', 'allBanks'));
    }

    public function search(Request $request)
    {
        $request->validate(['blood_group' => 'required']);

        $group    = $request->blood_group;
        $allBanks = BloodBank::where('is_verified', true)->get();
        $stocks   = BloodStock::with('bloodBank')
            ->where('group_type', $group)
            ->where('units_available', '>', 0)
            ->whereHas('bloodBank', fn($q) => $q->where('is_verified', true))
            ->get();

        $groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
        return view('user.search.index', compact('stocks', 'groups', 'group', 'allBanks'));
    }
}