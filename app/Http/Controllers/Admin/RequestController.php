<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use Illuminate\Support\Facades\Gate;

class RequestController extends Controller
{
    public function index()
    {
        // FIX: DB-level counts
        $total     = BloodRequest::count();
        $pending   = BloodRequest::where('status', 'pending')->count();
        $fulfilled = BloodRequest::where('status', 'fulfilled')->count();
        $cancelled = BloodRequest::where('status', 'cancelled')->count();

        // FIX: Pagination and eager load user & bloodBank
        $requests = BloodRequest::with(['user', 'bloodBank'])
            ->latest()
            ->paginate(20);

        return view('admin.requests.index', compact(
            'requests', 'total', 'pending', 'fulfilled', 'cancelled'
        ));
    }

    public function cancel($id)
    {
        // FIX: Added authorization check at controller level as well
        abort_unless(auth()->user()->isAdmin(), 403, 'Sirf Admin yeh action kar sakta hai.');

        $bloodRequest = BloodRequest::findOrFail($id);

        if ($bloodRequest->status !== 'pending') {
            return back()->with('error', 'Sirf pending request cancel ki ja sakti hai.');
        }

        $bloodRequest->update(['status' => 'cancelled']);
        return back()->with('success', 'Request cancel ho gayi.');
    }
}