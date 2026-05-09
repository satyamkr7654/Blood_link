<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['organizer.bloodBank'])->orderBy('event_date', 'desc')->paginate(15);

        $mapEvents = $events->getCollection()->map(function ($event) {
            $bank = $event->organizer?->bloodBank;

            $latitude = $event->latitude ?? $bank?->latitude;
            $longitude = $event->longitude ?? $bank?->longitude;

            // Event venue first preference, otherwise organizer address/city.
            $locationLabel = $event->venue ?: ($bank?->address ?: ($bank?->city ?? 'Location N/A'));

            return [
                'id' => $event->id,
                'title' => $event->title,
                'event_date' => $event->event_date,
                'status' => $event->status,
                'latitude' => $latitude !== null ? (float) $latitude : null,
                'longitude' => $longitude !== null ? (float) $longitude : null,
                'location_label' => $locationLabel,
                'organizer_name' => $event->organizer?->name ?? 'Unknown Organizer',
            ];
        })->values();

        return view('admin.events.index', compact('events', 'mapEvents'));
    }

    public function toggleStatus(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $event->update(['status' => $request->status]);

        return back()->with('success', "Event status updated to {$request->status}!");
    }
}
