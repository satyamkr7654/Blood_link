<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Show upcoming events first, with attendees count and current user registration check
        $events = Event::with(['organizer.bloodBank'])
            ->withCount('attendees')
            ->withExists(['attendees as is_registered' => function ($query) {
                $query->where('user_id', auth()->id());
            }])
            ->whereDate('event_date', '>=', now())
            ->where('status', 'approved')
            ->orderBy('event_date', 'asc')
            ->paginate(10);

        return view('user.events.index', compact('events'));
    }

    public function register($id)
    {
        $event = Event::findOrFail($id);
        $user = auth()->user();

        // Check if event is in the past
        if (\Carbon\Carbon::parse($event->event_date)->isPast()) {
            return back()->with('error', 'This event has already passed, so you cannot register for it.');
        }

        // Toggle registration
        if ($user->registeredEvents()->where('event_id', $id)->exists()) {
            // Already registered, so cancel
            $user->registeredEvents()->detach($id);
            $message = 'Your registration has been cancelled.';
            $type = 'success'; // or info
        } else {
            // Register
            $user->registeredEvents()->attach($id);
            $message = 'Thank you! You have successfully registered for this event.';
            $type = 'success';
        }

        return back()->with($type, $message);
    }
}
