<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Models\OpenTrip;
use App\Models\PrivateCharter;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Ambil 1 data landing page (misalnya cuma satu yang aktif)
        $landingPage = LandingPage::with([
            'openTrips',
            'privateCharters'
        ])->first();

        return view('welcome', compact('landingPage'));
    }

    public function create()
    {
        $landingPage = LandingPage::with(['openTrips', 'privateCharters'])->first();

        $allOpenTrips = OpenTrip::all();
        $allPrivateCharters = PrivateCharter::all();

        return view('admin.landing.landing-page', compact(
            'landingPage',
            'allOpenTrips',
            'allPrivateCharters'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'sub_title' => 'nullable|string',
            'hero'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Ambil landing page pertama (satu-satunya)
        $landingPage = LandingPage::first();

        // Upload hero jika ada
        $heroPath = $landingPage?->hero;

        if ($request->hasFile('hero')) {
            $heroPath = $request->file('hero')->store(
                'landing-page/hero',
                'public'
            );
        }

        // Jika belum ada → create
        if (!$landingPage) {
            LandingPage::create([
                'title'     => $request->title,
                'sub_title' => $request->sub_title,
                'hero'      => $heroPath,
            ]);
        }
        // Jika sudah ada → update
        else {
            $landingPage->update([
                'title'     => $request->title,
                'sub_title' => $request->sub_title,
                'hero'      => $heroPath,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Landing page berhasil disimpan');
    }

    public function syncOpenTrips(Request $request)
    {
        $request->validate([
            'open_trips'   => 'nullable|array|max:3',
            'open_trips.*' => 'exists:open_trips,id',
        ]);

        $landingPage = LandingPage::firstOrFail();

        $selectedIds = $request->open_trips ?? [];

        // Reset semua open trip di landing page ini
        OpenTrip::where('landing_page_id', $landingPage->id)
            ->update(['landing_page_id' => null]);

        // Assign yang dipilih
        OpenTrip::whereIn('id', $selectedIds)
            ->update(['landing_page_id' => $landingPage->id]);

        return back()->with('success', 'Open Trip updated (max 3)');
    }


    public function syncPrivateCharters(Request $request)
    {
        $request->validate([
            'private_charters'   => 'nullable|array|max:3',
            'private_charters.*' => 'exists:private_charters,id',
        ]);

        $landingPage = LandingPage::firstOrFail();

        $selectedIds = $request->private_charters ?? [];

        // Reset semua private charter di landing page ini
        PrivateCharter::where('landing_page_id', $landingPage->id)
            ->update(['landing_page_id' => null]);

        // Assign yang dipilih
        PrivateCharter::whereIn('id', $selectedIds)
            ->update(['landing_page_id' => $landingPage->id]);

        return back()->with('success', 'Private Charter updated (max 3)');
    }

}
