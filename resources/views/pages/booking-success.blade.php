<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Successful</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center px-4">

<div class="w-full max-w-2xl bg-gray-800/60 border border-white/10 rounded-3xl p-10 text-center">

    <!-- Icon -->
    <div class="flex justify-center mb-6">
        <div class="w-20 h-20 rounded-full bg-teal-500/20 flex items-center justify-center">
            <svg class="w-10 h-10 text-teal-400" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M5 13l4 4L19 7"/>
            </svg>
        </div>
    </div>

    <!-- Title -->
    <h1 class="text-3xl font-bold mb-2">
        Booking Successful 🎉
    </h1>

    <p class="text-gray-400 mb-8">
        Thank you for your booking. We have received your request.
    </p>

    <!-- Summary -->
    <div class="bg-gray-900/60 rounded-2xl p-6 text-left space-y-4">

        <div class="flex justify-between text-sm">
            <span class="text-gray-400">Booking Code</span>
            <span class="font-medium">
                {{ $booking->booking_code ?? '-' }}
            </span>
        </div>

        <div class="flex justify-between text-sm">
            <span class="text-gray-400">Trip</span>
            <span class="font-medium">
                {{ $booking->tripable->title ?? '-' }}
            </span>
        </div>

        <div class="flex justify-between text-sm">
            <span class="text-gray-400">Trip Date</span>
            <span>
                {{ \Carbon\Carbon::parse($booking->trip_date)->format('d M Y') }}
            </span>
        </div>

        <div class="flex justify-between text-sm">
            <span class="text-gray-400">Total Pax</span>
            <span>{{ $booking->total_pax }} pax</span>
        </div>

        <div class="flex justify-between text-sm">
            <span class="text-gray-400">Tourist Name</span>
            <span>{{ $booking->name }}</span>
        </div>

        <div class="flex justify-between text-sm">
            <span class="text-gray-400">Email</span>
            <span>{{ $booking->email }}</span>
        </div>

        <div class="border-t border-white/10 pt-4 flex justify-between font-semibold">
            <span>Total Price</span>
            <span class="text-teal-400">
                Rp {{
                    number_format(
                        ($booking->tripable->price * $booking->total_pax)
                        + (
                            $booking->include_ticket == 1
                                ? ($booking->tripable->ticket_price ?? 0) * $booking->total_pax
                                : 0
                        ),
                        0, ',', '.'
                    )
                }}
            </span>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-4 mt-10">
        <a
            href="{{ route('index') }}"
            class="flex-1 py-3 rounded-xl bg-gray-700 hover:bg-gray-600 transition text-center"
        >
            Back to Home
        </a>

        <a
            href="{{ route('booking.pay', $booking->id) }}"
            class="flex-1 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 transition text-center font-semibold"
        >
            Pay Now
        </a>

        <a
            href="{{ route('open-trip.index') }}"
            class="flex-1 py-3 rounded-xl bg-teal-600 hover:bg-teal-500 transition text-center font-semibold"
        >
            Explore More Trips
        </a>
    </div>

    <!-- Note -->
    <p class="text-xs text-gray-500 mt-6">
        Our team will contact you shortly for further confirmation.
    </p>

</div>

</body>
</html>
