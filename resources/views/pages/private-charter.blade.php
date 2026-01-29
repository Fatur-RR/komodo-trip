<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>1 Day Trip Komodo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">
    @include('layouts.navbar-guest')
    <section class="bg-gray-900 py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <!-- Heading -->
            <div class="max-w-2xl mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">
                    Private Charter
                </h2>
                <p class="text-lg text-gray-400">
                    Learn how to grow your business with our expert advice.
                </p>
            </div>

            <!-- Articles -->
            <div class="space-y-16">

                @forelse ($privateCharters as $trip)
                    <a href="{{ route('private-charter.show', $trip->id) }}" class="block group">
                        <article
                            class="grid grid-cols-1 md:grid-cols-3 gap-10 items-start
                                   hover:bg-white/5 p-4 rounded-2xl transition">

                            <!-- Image -->
                            <img src="{{ asset('storage/' . $trip->image) }}"
                                 class="rounded-2xl object-cover w-full h-64 md:h-72"
                                 alt="{{ $trip->title }}">

                            <!-- Content -->
                            <div class="md:col-span-2">

                                <!-- Meta -->
                                <div class="flex items-center gap-4 text-sm text-gray-400 mb-3">
                                    <span>{{ $trip->created_at->format('d M Y') }}</span>
                                    <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs">
                                        Private Charter
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 class="text-2xl font-semibold mb-4 group-hover:text-indigo-400 transition">
                                    {{ $trip->title }}
                                </h3>

                                <!-- Description -->
                                <p class="text-gray-400 leading-relaxed mb-6">
                                    Max {{ $trip->pax_capacity }} Pax ·
                                    {{ $trip->destination_capacity }} Destinations
                                </p>

                                <!-- Footer -->
                                <div class="flex items-center justify-between pt-6 border-t border-white/10">
                                    <div>
                                        <p class="text-sm text-gray-400">Start from</p>
                                        <p class="text-lg font-semibold text-white">
                                            Rp {{ number_format($trip->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </article>
                    </a>
                @empty
                    <p class="text-center text-gray-500 italic">
                        Private Charter belum tersedia.
                    </p>
                @endforelse

            </div>

        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
