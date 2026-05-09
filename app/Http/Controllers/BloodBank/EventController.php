<?php
namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('organizer_id', auth()->id())->latest()->get();
        return view('blood_bank.events.index', compact('events'));
    }

    public function create()
    {
        $bloodBank = auth()->user()->bloodBank;

        return view('blood_bank.events.create', [
            'defaultLatitude' => $bloodBank?->latitude ? (float) $bloodBank->latitude : 26.9124,
            'defaultLongitude' => $bloodBank?->longitude ? (float) $bloodBank->longitude : 75.7873,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'event_date'     => 'required|date',
            'venue'          => 'required|string',
            'description'    => 'nullable|string',
            'expected_donors'=> 'nullable|integer',
            'latitude'       => 'nullable|numeric|between:-90,90',
            'longitude'      => 'nullable|numeric|between:-180,180',
        ]);

        $venue = trim($request->venue);
        $bloodBank = auth()->user()->bloodBank;
        $manualLatitude = $request->filled('latitude') ? (float) $request->latitude : null;
        $manualLongitude = $request->filled('longitude') ? (float) $request->longitude : null;

        $searchAddress = $venue;
        if ($bloodBank && !empty($bloodBank->city) && !str_contains(strtolower($venue), strtolower($bloodBank->city))) {
            $searchAddress .= ', ' . $bloodBank->city;
        }

        // Priority: manually dropped map pin > geocoded venue > blood bank coordinates.
        if ($manualLatitude !== null && $manualLongitude !== null) {
            $latitude = $manualLatitude;
            $longitude = $manualLongitude;
        } else {
            [$latitude, $longitude] = $this->geocodeAddress($searchAddress);
        }

        // Fallback to blood bank coordinates when exact geocoding is unavailable.
        if (($latitude === null || $longitude === null) && $bloodBank) {
            $latitude = $bloodBank->latitude;
            $longitude = $bloodBank->longitude;
        }

        Event::create([
            'title'           => $request->title,
            'description'     => $request->description,
            'event_date'      => $request->event_date,
            'venue'           => $venue,
            'organizer_id'    => auth()->id(),
            'expected_donors' => $request->expected_donors ?? 0,
            'status'          => 'pending',
            'latitude'        => $latitude,
            'longitude'       => $longitude,
        ]);

        return redirect()->route('blood_bank.events.index')
            ->with('success', 'Event created successfully!');
    }

    public function attendees($id)
    {
        $event = Event::with(['attendees' => function($query) {
            $query->orderBy('pivot_created_at', 'desc');
        }])->where('id', $id)->where('organizer_id', auth()->id())->firstOrFail();

        return view('blood_bank.events.attendees', compact('event'));
    }

    public function destroy($id)
    {
        Event::where('id', $id)->where('organizer_id', auth()->id())->delete();
        return back()->with('success', 'Event deleted successfully.');
    }

    private function geocodeAddress(string $address): array
    {
        if ($address === '') {
            return [null, null];
        }

        $response = Http::timeout(8)
            ->withHeaders([
                'User-Agent' => 'BloodLink Event Geocoder/1.0',
                'Accept' => 'application/json',
            ])
            ->get('https://nominatim.openstreetmap.org/search', [
                'q' => $address,
                'format' => 'jsonv2',
                'limit' => 1,
                'countrycodes' => 'in',
                'addressdetails' => 0,
            ]);

        if (!$response->ok()) {
            return [null, null];
        }

        $results = $response->json();
        if (!is_array($results) || empty($results[0]['lat']) || empty($results[0]['lon'])) {
            return [null, null];
        }

        return [(float) $results[0]['lat'], (float) $results[0]['lon']];
    }
}