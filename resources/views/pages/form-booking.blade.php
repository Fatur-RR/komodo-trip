<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Booking</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-800 text-white font-[Instrument_Sans]">

<div
    x-data="{
        maxPax: 1,
        pax: {{ $totalPax ?? 1 }},
        price: 0,
        ticketPrice: 0,
        includeTicket: false,
        selectedTrip: '{{ $tripableType }}'
    }"

    class="min-h-screen flex items-center justify-center px-4 py-12"
>

    <div class="w-full max-w-3xl bg-gray-900 border border-gray-800 rounded-2xl p-6 space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Trip Booking</h1>

            <button
                onclick="history.back()"
                class="text-sm text-gray-400 hover:text-white"
            >
                ← Back
            </button>
        </div>

        <!-- Form -->
        <form action="{{ route('trip-booking.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Trip Type -->
            <div>
                <label class="text-sm text-gray-400">Trip Type</label>
                <select
                    name="tripable_type"
                    required
                    x-model="selectedTrip"
                    @change="
                        const option = $event.target.selectedOptions[0];
                        if (!option) return;

                        maxPax      = Number(option.dataset.maxPax ?? 1);
                        price       = Number(option.dataset.price ?? 0);
                        ticketPrice = Number(option.dataset.ticketPrice ?? 0);

                        if (pax > maxPax) pax = maxPax;
                    "
                    x-init="
                        if (selectedTrip) {
                            const option = [...$el.options].find(o => o.value === selectedTrip);
                            if (option) {
                                maxPax      = Number(option.dataset.maxPax ?? 1);
                                price       = Number(option.dataset.price ?? 0);
                                ticketPrice = Number(option.dataset.ticketPrice ?? 0);
                            }
                        }
                    "

                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >



                    <option value="">Select Trip</option>

                    <!-- One Day Trip -->
                    @foreach ($openTrips as $trip)
                        <option
                            value="open_trip:{{ $trip->id }}"
                            data-max-pax="{{ $trip->pax_capacity }}"
                            data-price="{{ $trip->price }}"
                            data-ticket-price="{{ $trip->ticket_price }}"
                            {{ $tripableType === 'open_trip:'.$trip->id ? 'selected' : '' }}
                        >

                            {{ $trip->title }} – Rp {{ number_format($trip->price,0,',','.') }}
                            (Max {{ $trip->pax_capacity }} pax)
                        </option>
                    @endforeach

                    @foreach ($privateCharters as $trip)
                        <option
                            value="private_charter:{{ $trip->id }}"
                            data-max-pax="{{ $trip->pax_capacity }}"
                            data-price="{{ $trip->price }}"
                            data-ticket-price="{{ $trip->ticket_price ?? 0 }}"
                        >

                            {{ $trip->title }} – Rp {{ number_format($trip->price,0,',','.') }}
                            (Max {{ $trip->pax_capacity }} pax)
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tourist Type -->
            <div>
                <label class="text-sm text-gray-400">Tourist Type</label>
                <select
                    name="tourist_type"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
                    <option value="overseas_tourist">Overseas Tourist</option>
                    <option value="domestic_tourist">Domestic Tourist</option>
                </select>
            </div>

            <!-- Trip Date -->
            <div>
                <label class="text-sm text-gray-400">Trip Date</label>
                <input
                    type="date"
                    name="trip_date"
                    required
                    min="{{ now()->toDateString() }}"
                    value="{{ $tripDate }}"
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >

            </div>


            <!-- Name -->
            <div>
                <label class="text-sm text-gray-400">Full Name</label>
                <input
                    type="text"
                    name="name"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
            </div>

            <!-- Nationality -->
            <div>
                <label class="text-sm text-gray-400">Nationality</label>
                <input
                    type="text"
                    name="nationality"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
            </div>

            <!-- Passport -->
            <div>
                <label class="text-sm text-gray-400">Passport Number (optional)</label>
                <input
                    type="text"
                    name="passport_number"
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
            </div>

            <!-- Birth Date -->
            <div>
                <label class="text-sm text-gray-400">Birth Date</label>
                <input
                    type="date"
                    name="birth_date"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
            </div>

            <!-- Gender -->
            <div>
                <label class="text-sm text-gray-400">Gender</label>
                <select
                    name="gender"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <!-- Pax -->
            <div>
                <label class="text-sm text-gray-400">
                    Total Pax
                    <span class="text-xs text-gray-500">(Max: <span x-text="maxPax"></span>)</span>
                </label>
                <input
                    type="number"
                    name="total_pax"
                    min="1"
                    :max="maxPax"
                    x-model="pax"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >


            </div>

            <!-- Email -->
            <div>
                <label class="text-sm text-gray-400">Email</label>
                <input
                    type="email"
                    name="email"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
            </div>

            <!-- Phone -->
            <div>
                <label class="text-sm text-gray-400">Phone</label>
                <input
                    type="text"
                    name="phone"
                    required
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                >
            </div>

            <!-- Additional Message -->
            <div>
                <label class="text-sm text-gray-400">Additional Message</label>
                <textarea
                    name="additional_message"
                    rows="3"
                    class="mt-1 w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2"
                ></textarea>
            </div>

            <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 space-y-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        x-model="includeTicket"
                        class="w-4 h-4 rounded bg-gray-700 border-gray-600 text-indigo-500 focus:ring-indigo-500"
                    >

                    <span class="text-sm">
                        Include Ticket
                        <span class="text-xs text-gray-500 block">
                            Rp <span x-text="ticketPrice.toLocaleString('id-ID')"></span> / pax
                        </span>
                    </span>
                </label>

                <template x-if="includeTicket">
                    <p class="text-xs text-gray-400">
                        Ticket total:
                        Rp <span x-text="(ticketPrice * pax).toLocaleString('id-ID')"></span>
                    </p>
                </template>
            </div>


            <div class="bg-gray-800 border border-gray-700 rounded-xl p-4">
                <p class="text-sm text-gray-400">Total Price</p>

                <p class="text-2xl font-bold text-indigo-400 mt-1">
                    Rp
                    <span
                        x-text="(
                            (price * pax) +
                            (includeTicket ? ticketPrice * pax : 0)
                        ).toLocaleString('id-ID')"
                    ></span>
                </p>

                <p class="text-xs text-gray-500 mt-1">
                    <span x-text="pax"></span> pax ×
                    Rp <span x-text="price.toLocaleString('id-ID')"></span>
                </p>

                <template x-if="includeTicket">
                    <p class="text-xs text-gray-500">
                        + Ticket:
                        Rp <span x-text="(ticketPrice * pax).toLocaleString('id-ID')"></span>
                    </p>
                </template>
            </div>
            <input type="hidden" name="include_ticket" :value="includeTicket ? 1 : 0">




            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 transition rounded-xl py-3 font-semibold"
            >
                Book Now
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
