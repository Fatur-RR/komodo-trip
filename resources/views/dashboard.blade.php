<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1DayTripKomodo</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white font-[Instrument_Sans]">
    @include('layouts.navbar-guest')

<div class="max-w-7xl mx-auto px-6 py-20 space-y-12">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">My Dashboard</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-sm text-gray-400 hover:text-white transition">
                Logout
            </button>
        </form>
    </div>

    <!-- PROFILE -->
    <div class="bg-gray-800/70 border border-white/10 rounded-2xl p-6 flex gap-6">
        <div
            class="h-16 w-16 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-500
                   flex items-center justify-center text-2xl font-semibold text-white">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div class="flex-1 space-y-2">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-semibold">{{ $user->name }}</h2>
                <span class="px-3 py-1 text-xs rounded-full bg-emerald-500/20 text-emerald-400">
                    Verified
                </span>
            </div>
            <p class="text-sm text-gray-400">{{ $user->email }}</p>

            <div class="flex gap-3 mt-3 text-xs">
                <span class="px-3 py-1 rounded-full bg-gray-700">
                    Role: {{ ucfirst($user->role ?? 'user') }}
                </span>

                <a href="{{ route('profile.edit') }}"
                   class="px-3 py-1 rounded-full bg-gray-700 hover:bg-gray-600 transition">
                    Edit Profile
                </a>
            </div>
        </div>
    </div>

    <!-- BOOKINGS -->
    <div class="space-y-6">
        <div>
            <h3 class="text-xl font-semibold">My Trip Bookings</h3>
            <p class="text-sm text-gray-400">
                Riwayat pemesanan trip Anda
            </p>
        </div>

        @if($bookings->isEmpty())
            <div class="bg-gray-800/60 border border-dashed border-gray-700 rounded-2xl p-10 text-center">
                <p class="text-gray-400 mb-4">
                    Belum ada booking
                </p>
                <a href="{{ route('open-trip.index') }}"
                   class="inline-block bg-emerald-600 hover:bg-emerald-500
                          px-5 py-2 rounded-xl font-semibold transition">
                    Lihat Open Trip
                </a>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($bookings as $booking)
                    <div
                        class="bg-gray-800/70 border border-white/10 rounded-2xl overflow-hidden
                               hover:border-emerald-500/40 transition">

                        <!-- TOP -->
                        <div class="p-4 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs uppercase tracking-wide text-emerald-400">
                                        {{ $booking->tripable?->title ?? 'Trip Booking' }}
                                    </p>
                                    <p class="text-xs text-gray-400 font-mono">
                                        {{ $booking->booking_code ?? '—' }}
                                    </p>
                                </div>

                                @php
                                    $statusColor = match($booking->status) {
                                        'paid' => 'bg-emerald-500/20 text-emerald-400',
                                        'pending' => 'bg-amber-500/20 text-amber-400',
                                        'cancelled' => 'bg-rose-500/20 text-rose-400',
                                        default => 'bg-gray-500/20 text-gray-400'
                                    };
                                @endphp

                                <span class="px-3 py-1 text-xs rounded-full {{ $statusColor }}">
                                    {{ ucfirst($booking->status ?? 'pending') }}
                                </span>
                            </div>
                        </div>

                        <!-- BODY -->
                        <div class="p-4 space-y-3 text-sm text-gray-300">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Trip Date</span>
                                <span>
                                    {{ \Carbon\Carbon::parse($booking->trip_date)->translatedFormat('d F Y') }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-400">Name</span>
                                <span>{{ $booking->name }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-400">Total Pax</span>
                                <span class="font-semibold">
                                    {{ $booking->total_pax }} pax
                                </span>
                            </div>

                            @if($booking->payment && $booking->payment->amount)
                                <div class="pt-3 border-t border-dashed border-white/10">
                                    <p class="text-sm font-semibold text-emerald-400">
                                        Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        <!-- FOOTER -->
                        <div class="p-4 pt-0 flex items-center justify-between text-xs">
                            <span class="text-gray-400">
                                {{ $booking->tourist_type === 'domestic'
                                    ? 'Domestik'
                                    : 'Internasional' }}
                            </span>

                            @if($booking->status === 'pending')
                                <a href="{{ route('booking.pay', $booking->id) }}"
                                   class="px-3 py-1 rounded-full bg-emerald-600
                                          hover:bg-emerald-500 transition text-white font-semibold">
                                    Bayar Sekarang
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
