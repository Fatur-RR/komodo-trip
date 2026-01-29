<?php

namespace App\Http\Controllers;
use App\Models\TripBooking;
use App\Models\OpenTrip;
use App\Models\PrivateCharter;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


class TripBookingController extends Controller
{
    public function index()
    {
        $bookings = TripBooking::with('tripable')
            ->latest()
            ->get();

        return view('pages.booking-list', compact('bookings'));
    }


    /**
     * Menampilkan form booking
     */
    public function create(Request $request)
    {
        $tripableType = $request->query('tripable_type');
        $tripDate     = $request->query('trip_date');
        $totalPax     = $request->query('total_pax');

        $openTrips = OpenTrip::select('id', 'title', 'pax_capacity', 'price', 'ticket_price')->get();
        $privateCharters = PrivateCharter::select('id', 'title', 'pax_capacity', 'price', 'ticket_price')->get();

        return view('pages.form-booking', compact(
            'openTrips',
            'privateCharters',
            'tripableType',
            'tripDate',
            'totalPax'
        ));
    }




    public function store(Request $request)
    {
        // =========================
        // Validasi dasar
        // =========================
        $request->validate([
            'tripable_type'      => 'required|string',
            'trip_date'          => 'required|date|after_or_equal:today',
            'tourist_type'       => 'required|string',
            'name'               => 'required|string|max:255',
            'nationality'        => 'required|string|max:100',
            'passport_number'    => 'nullable|string|max:100',
            'birth_date'         => 'required|date',
            'gender'             => 'required|in:male,female',
            'total_pax'          => 'required|integer|min:1',
            'email'              => 'required|email',
            'phone'              => 'required|string|max:20',
            'additional_message' => 'nullable|string',
            'include_ticket' => 'nullable|boolean',
        ]);

        // =========================
        // Pecah trip_type
        // =========================
        [$tripSource, $tripId] = explode(':', $request->tripable_type);

        // =========================
        // Ambil data trip
        // =========================
        $trip = match ($tripSource) {
            'open_trip'       => OpenTrip::findOrFail($tripId),
            'private_charter' => PrivateCharter::findOrFail($tripId),
            default           => abort(404, 'Trip tidak valid'),
        };

        // =========================
        // Validasi max pax
        // =========================
        if ($request->total_pax > $trip->pax_capacity) {
            return back()
                ->withErrors([
                    'total_pax' => 'Jumlah pax melebihi batas maksimal (' . $trip->pax_capacity . ' pax)'
                ])
                ->withInput();
        }

        $includeTicket = $request->boolean('include_ticket');

        // =========================
        // Simpan booking
        // =========================
        $booking = DB::transaction(function () use ($request, $tripSource, $tripId, $includeTicket) {
            return TripBooking::create([
                'user_id'            => Auth::id(), // ✅ user login
                'tripable_type'      => $tripSource === 'open_trip'
                    ? OpenTrip::class
                    : PrivateCharter::class,

                'tripable_id'        => $tripId,
                'trip_date'          => $request->trip_date,
                'tourist_type'       => $request->tourist_type,
                'name'               => $request->name,
                'nationality'        => $request->nationality,
                'passport_number'    => $request->passport_number,
                'birth_date'         => $request->birth_date,
                'gender'             => $request->gender,
                'total_pax'          => $request->total_pax,
                'email'              => $request->email,
                'phone'              => $request->phone,
                'include_ticket' => $includeTicket ? 1 : 0,
                'booking_code'       => 'BK-' . strtoupper(Str::random(8)),
                'additional_message' => $request->additional_message,
            ]);
        });


        // =========================
        // Redirect ke Booking Success (CUSTOMER)
        // =========================
        return redirect()->route('trip-booking.success', $booking->id);
    }

    public function success($id)
    {
        $booking = TripBooking::with('tripable')->findOrFail($id);

        return view('pages.booking-success', compact('booking'));
    }




}
