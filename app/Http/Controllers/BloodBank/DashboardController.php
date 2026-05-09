<?php
namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\Event;
use App\Models\InterBankTransfer;

class DashboardController extends Controller
{
    public function index()
    {
        $bloodBank  = BloodBank::where('user_id', auth()->id())->first();
        $totalStock = 0;
        $lowStock   = 0;
        $totalEvents = 0;
        $pendingRequests = 0;
        $fulfilledRequests = 0;
        $pendingTransfers  = 0;
        $avgRating  = 0;
        $totalRatings = 0;
        $stocks = collect();

        if ($bloodBank) {
            $stocks          = BloodStock::where('blood_bank_id', $bloodBank->id)->get();
            $totalStock      = $stocks->sum('units_available');
            $lowStock        = $stocks->where('units_available', '<', 10)->count();
            $totalEvents     = Event::where('organizer_id', auth()->id())->count();
            $pendingRequests = BloodRequest::where('blood_bank_id', $bloodBank->id)->where('status','pending')->count()
                             + BloodRequest::where('status','pending')->whereNull('blood_bank_id')->count();
            $fulfilledRequests = BloodRequest::where('blood_bank_id', $bloodBank->id)->where('status','fulfilled')->count();
            $pendingTransfers  = InterBankTransfer::where('to_bank_id', $bloodBank->id)->where('status','pending')->count();
            $avgRating   = round($bloodBank->ratings()->avg('rating') ?? 0, 1);
            $totalRatings = $bloodBank->ratings()->count();
        }

        return view('blood_bank.dashboard', compact(
            'bloodBank','totalStock','lowStock','totalEvents',
            'pendingRequests','fulfilledRequests','pendingTransfers',
            'avgRating','totalRatings','stocks'
        ));
    }
}