<?php

namespace App\Http\Controllers;

use App\Models\OpenTrip;
use App\Models\DetailOpenTrip;
use App\Models\ItineraryTrip;
use App\Models\IncludeTrip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OpenTripController extends Controller
{
    public function index()
    {
        // untuk halaman publik
        $openTrips = OpenTrip::latest()->get();
        return view('pages.open-trip', compact('openTrips'));
    }

    public function create()
    {
        // halaman admin
        $openTrips = OpenTrip::latest()->get();
        return view('admin.open-trip.index', compact('openTrips'));
    }

    public function show(OpenTrip $openTrip)
    {
        $openTrip->load([
            'itineraryTrips',
            'openTrips', // gallery images
        ]);

        return view('pages.detail-trip', compact('openTrip'));
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'image' => 'nullable|image|max:2048',
            'title' => 'required|string|max:255',
            'boat_name' => 'required|string|max:255',
            'boat_code' => 'required|string|max:255',
            'pax_capacity' => 'required|integer',
            'destination_capacity' => 'required|integer',
            'price' => 'required|numeric',
            'ticket_price' => 'required|numeric',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('open-trips', 'public');
        }

        OpenTrip::create($data);

        return redirect()
            ->route('dashboard.open-trip.index')
            ->with('success', 'Open Trip created successfully');
    }

    public function update(Request $request, OpenTrip $openTrip)
    {
        $data = $request->validate([
            'image' => 'nullable|image|max:2048',
            'title' => 'required|string|max:255',
            'boat_name' => 'required|string|max:255',
            'boat_code' => 'required|string|max:255',
            'pax_capacity' => 'required|integer',
            'destination_capacity' => 'required|integer',
            'price' => 'required|numeric',
            'ticket_price' => 'required|numeric',
        ]);

        if ($request->hasFile('image')) {
            if ($openTrip->image) {
                Storage::disk('public')->delete($openTrip->image);
            }

            $data['image'] = $request->file('image')->store('open-trips', 'public');
        }

        $openTrip->update($data);

        return back()->with('success', 'Open Trip updated successfully');
    }

    public function delete(OpenTrip $openTrip)
    {
        // 1. Hapus detail images + filenya
        foreach ($openTrip->openTrips as $detail) {
            if ($detail->image) {
                Storage::disk('public')->delete($detail->image);
            }
            $detail->delete();
        }

        // 2. Hapus itinerary
        $openTrip->itineraryTrips()->delete();

        $openTrip->includeTrips()->delete();

        // 3. Hapus image utama
        if ($openTrip->image) {
            Storage::disk('public')->delete($openTrip->image);
        }

        // 4. Hapus open trip
        $openTrip->delete();

        return back()->with('success', 'Open Trip & all related data deleted successfully');
    }


    public function detail(OpenTrip $openTrip)
    {
        $details = $openTrip->openTrips;
        $itineraries = $openTrip->itineraryTrips()->latest()->get();
        return view('admin.open-trip.detail', compact('openTrip', 'details', 'itineraries'));
    }

    public function storeDetail(Request $request, OpenTrip $openTrip)
    {
        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        $path = $request->file('image')->store('open-trip-details', 'public');

        DetailOpenTrip::create([
            'open_trip_id' => $openTrip->id,
            'image' => $path,
        ]);

        return back()->with('success', 'Detail image added');
    }

    public function deleteDetail(DetailOpenTrip $detailOpenTrip)
    {
        // Hapus file gambar
        if ($detailOpenTrip->image) {
            Storage::disk('public')->delete($detailOpenTrip->image);
        }

        // Hapus data
        $detailOpenTrip->delete();

        return back()->with('success', 'Detail image deleted successfully');
    }

    public function storeItinerary(Request $request, openTrip $openTrip)
    {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $data['open_trip_id'] = $openTrip->id;

        ItineraryTrip::create($data);

        return back()->with('success', 'Itinerary added successfully');
    }

    public function updateItinerary(Request $request, ItineraryTrip $itinerary) {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $itinerary->update($data);

        return back()->with('success', 'Itinerary updated successfully');
    }

    public function deleteItinerary(ItineraryTrip $itinerary) {
        $itinerary->delete();

        return back()->with('success', 'Itinerary deleted successfully');
    }

    public function storeInclude(Request $request, OpenTrip $openTrip)
    {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $data['open_trip_id'] = $openTrip->id;

        IncludeTrip::create($data);

        return back()->with('success', 'Include added successfully');
    }

    public function updateInclude(Request $request, IncludeTrip $include) {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $include->update($data);

        return back()->with('success', 'Include updated successfully');
    }

    public function deleteInclude(IncludeTrip $include) {
        $include->delete();

        return back()->with('success', 'Include deleted successfully');
    }

}
