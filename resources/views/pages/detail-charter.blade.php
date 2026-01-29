<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Charter Detail</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white">

<div class="max-w-7xl mx-auto px-6 py-24 space-y-16">
    <a
        href="{{ url()->previous() ?? route('open-trip.index') }}"
        class="fixed top-6 left-6 z-50
            flex items-center gap-2
            bg-gray-800/80 backdrop-blur
            text-gray-200 hover:text-white
            px-4 py-2 rounded-xl
            border border-white/10
            transition"
    >
        ← Back
    </a>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- LEFT : IMAGES -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Main Image -->
            <img
                src="{{ asset('storage/'.$privateCharter->image) }}"
                class="w-full h-[420px] object-cover rounded-2xl border border-white/10"
            >

            <!-- Thumbnails -->
            <div class="grid grid-cols-3 gap-4">
                @foreach ($privateCharter->privateCharters->take(3) as $detail)
                    <img
                        src="{{ asset('storage/'.$detail->image) }}"
                        class="h-32 w-full object-cover rounded-xl border border-white/10"
                    >
                @endforeach
            </div>
        </div>

        <!-- RIGHT : BOOKING -->
        <div
            x-data="{
                date: '',
                pax: 1,
                maxPax: {{ $privateCharter->pax_capacity }}
            }"
            class="space-y-6"
        >

            <!-- Price -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-teal-800 rounded-xl px-6 py-2 text-center font-semibold">
                    Rp {{ number_format($privateCharter->price, 0, ',', '.') }} / pax
                </div>

                <div class="bg-indigo-800 rounded-xl px-6 py-2 text-center font-semibold">
                    Ticket Price
                    <div class="text-lg">
                        Rp {{ number_format($privateCharter->ticket_price, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- Date Picker -->
            <div class="bg-gray-800 rounded-xl px-6 py-4 space-y-2">
                <p class="text-sm text-gray-400">Select Date</p>

                <input
                    type="date"
                    x-model="date"
                    class="w-full bg-gray-700 border border-white/10 rounded-lg px-4 py-2 text-white
                        focus:outline-none focus:ring-2 focus:ring-teal-500"
                >
            </div>

            <!-- Pax Selector -->
            <div class="bg-gray-800 rounded-xl px-6 py-4">
                <p class="text-sm text-gray-400 mb-3">Passengers</p>

                <div class="flex items-center justify-center gap-6">
                    <button
                        @click="if (pax > 1) pax--"
                        :disabled="pax <= 1"
                        class="px-3 py-1 rounded-lg bg-gray-700 disabled:opacity-40"
                    >
                        −
                    </button>

                    <span class="text-lg font-semibold">
                        <span x-text="pax"></span> pax
                    </span>

                    <button
                        @click="if (pax < maxPax) pax++"
                        :disabled="pax >= maxPax"
                        class="px-3 py-1 rounded-lg bg-gray-700 disabled:opacity-40"
                    >
                        +
                    </button>
                </div>

                <p class="text-xs text-gray-500 text-center mt-2">
                    Max {{ $privateCharter->pax_capacity }} pax
                </p>
            </div>

            <!-- Book Button -->
            <a
                :href="`{{ route('trip-booking.create') }}?tripable_type=private_charter:{{ $privateCharter->id }}&trip_date=${date}&total_pax=${pax}`"
                :class="!date
                    ? 'pointer-events-none opacity-50'
                    : 'hover:bg-orange-500'"
                class="block text-center w-full bg-orange-600 transition rounded-xl py-4 font-semibold"
            >
                BOOK NOW
            </a>

            <!-- Info -->
            <div class="bg-gray-800/60 rounded-xl p-4 space-y-1 text-sm text-gray-300">
                <p><span class="text-gray-400">Boat Name</span> : {{ $privateCharter->boat_name }}</p>
                <p><span class="text-gray-400">Boat Code</span> : {{ $privateCharter->boat_code }}</p>
                <p><span class="text-gray-400">Pax Capacity</span> : {{ $privateCharter->pax_capacity }}</p>
                <p><span class="text-gray-400">Destination Capacity</span> : {{ $privateCharter->destination_capacity }}</p>
            </div>

        </div>

    </div>

    <!-- ITINERARY -->
    <div>
        <h3 class="text-xl font-semibold mb-4">Itinerary</h3>

        <div class="space-y-3">
            @forelse ($privateCharter->itineraryCharters as $itinerary)
                <div class="bg-gray-800/60 border border-white/10 rounded-xl p-4">
                    <p class="whitespace-pre-line text-gray-300">
                        {{ $itinerary->text }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500 italic">No itinerary available</p>
            @endforelse
        </div>
    </div>

    <div>
        <h3 class="text-xl font-semibold mb-4">Include & Exclude</h3>

        <div class="space-y-3">
            @forelse ($privateCharter->includeCharters as $itinerary)
                <div class="bg-gray-800/60 border border-white/10 rounded-xl p-4">
                    <p class="whitespace-pre-line text-gray-300">
                        {{ $itinerary->text }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500 italic">No Include & Exclude available</p>
            @endforelse
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
