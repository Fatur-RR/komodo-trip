<?php

namespace App\Http\Controllers;

use App\Models\PrivateCharter;
use App\Models\DetailPrivateCharter;
use App\Models\ItineraryCharter;
use App\Models\IncludeCharter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class PrivateCharterController extends Controller
{
    public function index()
    {
        // untuk halaman publik
        $privateCharters = PrivateCharter::latest()->get();
        return view('pages.private-charter', compact('privateCharters'));
    }

    public function create()
    {
        // halaman admin
        $privateCharters = PrivateCharter::latest()->get();
        return view('admin.private-charter.index', compact('privateCharters'));
    }

    public function show(PrivateCharter $privateCharter)
    {
        $privateCharter->load([
            'itineraryCharters',
            'privateCharters', // gallery images
        ]);

        return view('pages.detail-charter', compact('privateCharter'));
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
            $data['image'] = $request->file('image')->store('private-charters', 'public');
        }

        PrivateCharter::create($data);

        return redirect()
            ->route('dashboard.private-charter.index')
            ->with('success', 'Open Trip created successfully');
    }

    public function update(Request $request, PrivateCharter $privateCharter)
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
            if ($privateCharter->image) {
                Storage::disk('public')->delete($privateCharter->image);
            }

            $data['image'] = $request->file('image')->store('private-charters', 'public');
        }

        $privateCharter->update($data);

        return back()->with('success', 'Open Trip updated successfully');
    }

    public function delete(PrivateCharter $privateCharter)
    {
        // 1. Hapus detail images + filenya
        foreach ($privateCharter->privateCharters as $detail) {
            if ($detail->image) {
                Storage::disk('public')->delete($detail->image);
            }
            $detail->delete();
        }

        // 2. Hapus itinerary
        $privateCharter->itineraryCharters()->delete();

        $privateCharter->includeCharters()->delete();

        // 3. Hapus image utama
        if ($privateCharter->image) {
            Storage::disk('public')->delete($privateCharter->image);
        }

        // 4. Hapus open trip
        $privateCharter->delete();

        return back()->with('success', 'Open Trip & all related data deleted successfully');
    }

    public function detail(PrivateCharter $privateCharter)
    {
        $details = $privateCharter->privateCharters;
        $itineraries = $privateCharter->itineraryCharters()->latest()->get();

        return view(
            'admin.private-charter.detail',
            compact('privateCharter', 'details', 'itineraries')
        );
    }

    public function storeDetail(Request $request, PrivateCharter $privateCharter)
    {
        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        $path = $request->file('image')->store('private-charter-details', 'public');

        DetailPrivateCharter::create([
            'private_charter_id' => $privateCharter->id,
            'image' => $path,
        ]);

        return back()->with('success', 'Detail image added');
    }

    public function deleteDetail(DetailPrivateCharter $detailPrivateCharter)
    {
        // Hapus file gambar
        if ($detailPrivateCharter->image) {
            Storage::disk('public')->delete($detailPrivateCharter->image);
        }

        // Hapus data
        $detailPrivateCharter->delete();

        return back()->with('success', 'Detail image deleted successfully');
    }

    public function storeItinerary(Request $request, PrivateCharter $privateCharter)
    {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $data['private_charter_id'] = $privateCharter->id;

        ItineraryCharter::create($data);

        return back()->with('success', 'Itinerary added successfully');
    }

    public function updateItinerary(Request $request, ItineraryCharter $itinerary) {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $itinerary->update($data);

        return back()->with('success', 'Itinerary updated successfully');
    }

    public function deleteItinerary(ItineraryCharter $itinerary) {
        $itinerary->delete();

        return back()->with('success', 'Itinerary deleted successfully');
    }

    public function storeInclude(Request $request, PrivateCharter $privateCharter)
    {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $data['private_charter_id'] = $privateCharter->id;

        IncludeCharter::create($data);

        return back()->with('success', 'Include added successfully');
    }

    public function updateInclude(Request $request, IncludeCharter $include) {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        $include->update($data);

        return back()->with('success', 'Include updated successfully');
    }

    public function deleteInclude(IncludeCharter $include) {
        $include->delete();

        return back()->with('success', 'Include deleted successfully');
    }



}
