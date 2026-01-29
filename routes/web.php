<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OpenTripController;
use App\Http\Controllers\PrivateCharterController;
use App\Http\Controllers\TripBookingController;
use App\Http\Controllers\BookingPaymentController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\XenditWebhookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/open-trip', [OpenTripController::class, 'index'])
    ->name('open-trip.index');

Route::get('/private-charter', [PrivateCharterController::class, 'index'])
    ->name('private-charter.index');

Route::get('/open-trip/{openTrip}', [OpenTripController::class, 'show'])->name('open-trip.show');
Route::get('/private-charter/{privateCharter}', [PrivateCharterController::class, 'show'])->name('private-charter.show');

Route::get('/', [LandingPageController::class, 'index'])
    ->name('index');

Route::get('/trip-booking', [TripBookingController::class, 'create'])->middleware('auth')->name('trip-booking.create');
Route::post('/trip-booking', [TripBookingController::class, 'store'])->middleware('auth')->name('trip-booking.store');
Route::get('/trip-booking/success/{id}', [TripBookingController::class, 'success'])->name('trip-booking.success');

Route::get('/booking/{id}/pay', [BookingPaymentController::class, 'pay'])->name('booking.pay');

Route::post('/xendit/webhook', [XenditWebhookController::class, 'handle'])
    ->withoutMiddleware([VerifyCsrfToken::class]);



// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User dashboard (role: user)
    Route::get('/dashboard', function () {
        $user = Auth::user();

        // Redirect admin to admin landing page
        if ($user->role === \App\Models\User::ROLE_ADMIN) {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard', [
            'user' => $user,
            'bookings' => \App\Models\TripBooking::where('user_id', $user->id)
                ->with(['tripable', 'payment'])
                ->latest('trip_date')
                ->get(),
        ]);
    })->name('dashboard');

    // Admin dashboard (role: admin)
    Route::get('/admin/dashboard', [LandingPageController::class, 'create'])->name('admin.dashboard');
    Route::post('/landing-page', [LandingPageController::class, 'store'])->name('landing-page.store');
    Route::post('/landing-page/sync-open-trips', [LandingPageController::class, 'syncOpenTrips'])->name('landing-page.sync-open-trips');
    Route::post('/landing-page/sync-private-charters', [LandingPageController::class, 'syncPrivateCharters'])->name('landing-page.sync-private-charters');


    Route::get('/trip-booking/list', [TripBookingController::class, 'index'])->name('trip-booking.index');



    Route::prefix('dashboard')->group(function () {
        Route::get('/open-trip', [OpenTripController::class, 'create'])->name('dashboard.open-trip.index');
        Route::get('/open-trip/{openTrip}/detail', [OpenTripController::class, 'detail'])->name('dashboard.open-trip.detail');
        Route::post('/open-trip/{openTrip}/detail', [OpenTripController::class, 'storeDetail'])->name('dashboard.open-trip.detail.store');
        Route::delete('/open-trip/detail/{detailOpenTrip}', [OpenTripController::class, 'deleteDetail'])->name('dashboard.open-trip.detail.delete');
        Route::post('/open-trip', [OpenTripController::class, 'store'])->name('dashboard.open-trip.store');
        Route::put('/open-trip/{openTrip}', [OpenTripController::class, 'update'])->name('dashboard.open-trip.update');
        Route::delete('/open-trip/{openTrip}', [OpenTripController::class, 'delete'])->name('dashboard.open-trip.delete');
        Route::get('/private-charter', [PrivateCharterController::class, 'create'])->name('dashboard.private-charter.index');
        Route::post('/private-charter', [PrivateCharterController::class, 'store'])->name('dashboard.private-charter.store');
        Route::get('/private-charter/{privateCharter}/detail', [PrivateCharterController::class, 'detail'])->name('dashboard.private-charter.detail');
        Route::post('/private-charter/{privateCharter}/detail', [PrivateCharterController::class, 'storeDetail'])->name('dashboard.private-charter.detail.store');
        Route::delete('/private-charter/detail/{detailPrivateCharter}', [PrivateCharterController::class, 'deleteDetail'])->name('dashboard.private-charter.detail.delete');
        Route::put('/private-charter/{privateCharter}', [PrivateCharterController::class, 'update'])->name('dashboard.private-charter.update');
        Route::delete('/private-charter/{privateCharter}', [PrivateCharterController::class, 'delete'])->name('dashboard.private-charter.delete');
        Route::post('/private-charter/{privateCharter}/itinerary', [PrivateCharterController::class, 'storeItinerary'])->name('dashboard.private-charter.itinerary.store');
        Route::put('/private-charter/itinerary/{itinerary}', [PrivateCharterController::class, 'updateItinerary'])->name('dashboard.private-charter.itinerary.update');
        Route::delete('/private-charter-itinerary/{itinerary}', [PrivateCharterController::class, 'deleteItinerary'])->name('dashboard.private-charter.itinerary.delete');
        Route::post('/open-trip/{openTrip}/itinerary', [OpenTripController::class, 'storeItinerary'])->name('dashboard.open-trip.itinerary.store');
        Route::put('/open-trip/itinerary/{itinerary}', [OpenTripController::class, 'updateItinerary'])->name('dashboard.open-trip.itinerary.update');
        Route::delete('/open-trip-itinerary/{itinerary}', [OpenTripController::class, 'deleteItinerary'])->name('dashboard.open-trip.itinerary.delete');
        Route::post('/open-trip/{openTrip}/include', [OpenTripController::class, 'storeInclude'])->name('dashboard.open-trip.include.store');
        Route::put('/open-trip/include/{include}', [OpenTripController::class, 'updateInclude'])->name('dashboard.open-trip.include.update');
        Route::delete('/open-trip-include/{include}', [OpenTripController::class, 'deleteInclude'])->name('dashboard.open-trip.include.delete');
        Route::post('/private-charter/{privateCharter}/include', [PrivateCharterController::class, 'storeInclude'])->name('dashboard.private-charter.include.store');
        Route::put('/private-charter/include/{include}', [PrivateCharterController::class, 'updateInclude'])->name('dashboard.private-charter.include.update');
        Route::delete('/private-charter-include/{include}', [PrivateCharterController::class, 'deleteInclude'])->name('dashboard.private-charter.include.delete');
    });

});

require __DIR__.'/auth.php';
