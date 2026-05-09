<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use Illuminate\Http\Request;

class BloodRequestController extends Controller
{
    private const BLOOD_GROUPS   = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
    private const URGENCY_LEVELS = ['emergency', 'urgent', 'planned'];

    public function index()
    {
        // FIX: Added pagination - previously used ->get()
        $requests = BloodRequest::with('bloodBank')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.requests.index', compact('requests'));
    }

    public function create()
    {
        $groups         = self::BLOOD_GROUPS;
        $urgencyLevels  = self::URGENCY_LEVELS;
        return view('user.requests.create', compact('groups', 'urgencyLevels'));
    }

    public function store(Request $request)
    {
        // FIX: Proper validation rules - blood_group and urgency_level were not validated earlier
        $request->validate([
            'required_group' => ['required', 'in:' . implode(',', self::BLOOD_GROUPS)],
            'urgency_level'  => ['required', 'in:' . implode(',', self::URGENCY_LEVELS)],
            'notes'          => 'nullable|string|max:1000',
        ]);

        $bloodRequest = BloodRequest::create([
            'user_id'        => auth()->id(),
            'required_group' => $request->required_group,
            'urgency_level'  => $request->urgency_level,
            'notes'          => $request->notes,
            'status'         => 'pending',
        ]);

        // FIX: Eager load user first - prevents possible null error in broadcastWith()
        $bloodRequest->load('user');
        broadcast(new \App\Events\BloodRequestCreated($bloodRequest))->toOthers();

        return redirect()->route('user.requests.index')
            ->with('success', 'Blood request successfully submit ho gayi!');
    }

    public function cancel($id)
    {
        $req = BloodRequest::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Sirf pending request hi cancel ho sakti hai
        if ($req->status !== 'pending') {
            return back()->with('error', 'Sirf pending request cancel ho sakti hai.');
        }

        $req->update(['status' => 'cancelled']);
        return back()->with('success', 'Request cancel ho gayi.');
    }
}