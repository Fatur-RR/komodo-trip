<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking List</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white">
    @include('layouts.navigation')

<div class="max-w-7xl mx-auto px-6 py-24 space-y-8">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Bookings</h1>

        <a href="{{ url()->previous() }}"
           class="text-sm px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition">
            ← Back
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto bg-gray-800/60 border border-white/10 rounded-2xl">
        <table class="w-full text-sm">
            <thead class="bg-gray-800 text-gray-300">
                <tr>
                    <th class="px-6 py-4 text-left">Trip</th>
                    <th class="px-6 py-4 text-left">Trip Type</th>
                    <th class="px-6 py-4 text-left">Trip Date</th>
                    <th class="px-6 py-4 text-left">Pax</th>
                    <th class="px-6 py-4 text-left">Total Price</th>
                    <th class="px-6 py-4 text-left">Tourist</th>
                    <th class="px-6 py-4 text-left">Contact</th>
                </tr>
            </thead>


            <tbody class="divide-y divide-white/10">
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-white/5 transition">
                        <!-- Trip Title -->
                        <td class="px-6 py-4 font-medium">
                            {{ $booking->tripable->title ?? '-' }}
                        </td>

                        <!-- Trip Type -->
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ $booking->tripable_type === \App\Models\OpenTrip::class
                                    ? 'bg-teal-600/20 text-teal-400'
                                    : 'bg-indigo-600/20 text-indigo-400' }}">
                                {{ class_basename($booking->tripable_type) }}
                            </span>
                        </td>

                        <!-- Date -->
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($booking->trip_date)->format('d M Y') }}
                        </td>

                        <!-- Pax -->
                        <td class="px-6 py-4">
                            {{ $booking->total_pax }} pax
                        </td>

                        <td class="px-6 py-4 font-semibold text-teal-400">
                            @php
                                $price = $booking->tripable->price ?? 0;
                                $total = $price * $booking->total_pax;
                            @endphp

                            Rp {{ number_format($total, 0, ',', '.') }}
                        </td>

                        <!-- Tourist -->
                        <td class="px-6 py-4">
                            <p class="font-medium">{{ $booking->name }}</p>
                            <p class="text-gray-400 text-xs">{{ ucfirst($booking->tourist_type) }}</p>
                        </td>

                        <!-- Contact -->
                        <td class="px-6 py-4 text-gray-300">
                            <p>{{ $booking->email }}</p>
                            <p class="text-xs">{{ $booking->phone }}</p>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            No bookings found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
