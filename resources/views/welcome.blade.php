<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>1 Day Trip Komodo</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: '#667eea',
                            secondary: '#764ba2',
                        }
                    }
                }
            }
        </script>


    </head>
    <body class="bg-gray-900 text-white">
        <!-- Navigation -->
        @include('layouts.navbar-guest')

        <!-- Hero Section -->
        <section id="home"
            class="relative h-screen flex items-center justify-center overflow-hidden">

            <!-- Background Image -->
            <div class="absolute inset-0">
                @if(!empty($landingPage?->hero))
                    <img
                        src="{{ asset('storage/'.$landingPage->hero) }}"
                        alt="Hero Image"
                        class="w-full h-full object-cover"
                    >
                @else
                    <!-- fallback image -->
                    <img
                        src="/img/hero.jpg"
                        alt="Default Hero"
                        class="w-full h-full object-cover"
                    >
                @endif
            </div>

            <!-- Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-black/70 via-black/40 to-black/70"></div>

            <!-- Subtle Pattern -->
            <div class="absolute inset-0 opacity-10"
                style="background-image:
                repeating-linear-gradient(0deg, transparent, transparent 50px, rgba(255,255,255,0.08) 50px, rgba(255,255,255,0.08) 51px),
                repeating-linear-gradient(90deg, transparent, transparent 50px, rgba(255,255,255,0.08) 50px, rgba(255,255,255,0.08) 51px);">
            </div>

            <!-- Content -->
            <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 text-white">

                <h1 class="text-5xl sm:text-6xl md:text-7xl font-bold mb-6 animate-fade-in-up">
                    {{ $landingPage->title ?? 'Discover Komodo Island' }}
                </h1>

                <p class="text-xl sm:text-2xl md:text-3xl mb-8 opacity-90
                        animate-fade-in-up animation-delay-200">
                    {{ $landingPage->sub_title ?? 'Your Ultimate Adventure in Paradise' }}
                </p>

                <a href="{{ url('/open-trip') }}"
                class="inline-block px-8 py-4 bg-white text-black rounded-full
                        font-semibold text-lg hover:scale-105 hover:shadow-2xl
                        transition-all duration-300 animate-fade-in-up animation-delay-400">
                    Explore Our Trips
                </a>

            </div>
        </section>



        <!-- Packages Section -->
        <section id="open-trip" class="bg-gradient-to-b from-slate-900 to-gray-900 py-24">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <!-- Heading -->
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-4xl font-bold text-white">
                        Open Trip
                    </h2>
                </div>

                <!-- Blog Cards -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

                    @php
                        $openTrips = $landingPage->openTrips;
                        $totalTrip = $openTrips->count();
                        $maxCard = 3;
                    @endphp

                    {{-- DATA ASLI --}}
                    @foreach ($openTrips->take($maxCard) as $trip)
                        <article class="group relative overflow-hidden rounded-3xl shadow-lg aspect-[3/4]">

                            <img
                                src="{{ asset('storage/' . $trip->image) }}"
                                class="absolute inset-0 h-full w-full object-cover
                                       group-hover:scale-105 transition duration-500"
                                alt="{{ $trip->title }}"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

                            <div class="relative z-10 flex flex-col justify-end h-full p-6 text-white">

                                <h3 class="text-2xl font-semibold leading-snug mb-2">
                                    {{ $trip->title }}
                                </h3>

                                <div class="flex flex-wrap gap-4 text-sm text-white/80 mb-4">
                                    <span>👥 Max {{ $trip->pax_capacity }} Pax</span>
                                    <span>📍 {{ $trip->destination_capacity }} Destinations</span>
                                </div>

                                <div class="flex items-center justify-between mt-2">
                                    <div>
                                        <p class="text-xs text-white/70">Start from</p>
                                        <p class="text-2xl font-bold">
                                            Rp {{ number_format($trip->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('open-trip.show', $trip->id) }}"
                                       class="px-5 py-2.5 bg-white text-black rounded-full
                                              text-sm font-semibold hover:bg-white/90 transition">
                                        Detail →
                                    </a>
                                </div>

                            </div>
                        </article>
                    @endforeach

                    {{-- PLACEHOLDER JIKA DATA < 3 --}}
                    @for ($i = $totalTrip; $i < $maxCard; $i++)
                        <article class="relative overflow-hidden rounded-3xl shadow-lg aspect-[3/4] bg-gray-800">

                            <img
                                src="{{ asset('img/hero.jpg') }}"
                                class="absolute inset-0 h-full w-full object-cover opacity-70"
                                alt="Coming Soon"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>

                            <div class="relative z-10 flex flex-col justify-end h-full p-6 text-white">

                                <span class="inline-block mb-3 px-3 py-1 text-xs
                                             bg-white/20 rounded-full">
                                    Coming Soon
                                </span>

                                <h3 class="text-2xl font-semibold mb-2">
                                    New Open Trip
                                </h3>

                                <p class="text-sm text-white/70 mb-4">
                                    Our next destination will be announced soon
                                </p>

                                <button
                                    disabled
                                    class="px-5 py-2.5 bg-white/30 text-white rounded-full
                                           text-sm cursor-not-allowed">
                                    Coming Soon
                                </button>
                            </div>
                        </article>
                    @endfor

                </div>

                <div class="mt-16 flex justify-center">
                    <a href="{{ url('/open-trip') }}"
                       class="inline-flex items-center gap-2 px-8 py-3
                              rounded-full border border-white/20
                              text-white font-semibold
                              bg-white/5 backdrop-blur-md
                              hover:bg-white/10 hover:border-white/40
                              transition-all duration-300">
                        See More
                        <span class="text-lg">→</span>
                    </a>
                </div>
            </div>
        </section>


        <section id="private-charter" class="bg-gradient-to-b from-gray-900 to-gray-800 py-24">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <!-- Heading -->
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-4xl font-bold text-white">
                        Private Charter
                    </h2>
                </div>

                <!-- Blog Cards -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

                    @php
                        $privateCharters = $landingPage->privateCharters;
                        $totalCharter = $privateCharters->count();
                        $maxCard = 3;
                    @endphp

                    {{-- DATA ASLI --}}
                    @foreach ($privateCharters->take($maxCard) as $trip)
                        <article class="group relative overflow-hidden rounded-3xl shadow-lg aspect-[3/4]">

                            <img
                                src="{{ asset('storage/' . $trip->image) }}"
                                class="absolute inset-0 h-full w-full object-cover
                                       group-hover:scale-105 transition duration-500"
                                alt="{{ $trip->title }}"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

                            <div class="relative z-10 flex flex-col justify-end h-full p-6 text-white">

                                <h3 class="text-2xl font-semibold leading-snug mb-2">
                                    {{ $trip->title }}
                                </h3>

                                <div class="flex flex-wrap gap-4 text-sm text-white/80 mb-4">
                                    <span>👥 Max {{ $trip->pax_capacity }} Pax</span>
                                    <span>📍 {{ $trip->destination_capacity }} Destinations</span>
                                </div>

                                <div class="flex items-center justify-between mt-2">
                                    <div>
                                        <p class="text-xs text-white/70">Start from</p>
                                        <p class="text-2xl font-bold">
                                            Rp {{ number_format($trip->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('private-charter.show', $trip->id) }}"
                                        class="px-5 py-2.5 bg-white text-black rounded-full
                                               text-sm font-semibold hover:bg-white/90 transition">
                                         Detail →
                                    </a>
                                </div>

                            </div>
                        </article>
                    @endforeach

                    {{-- PLACEHOLDER JIKA DATA < 3 --}}
                    @for ($i = $totalCharter; $i < $maxCard; $i++)
                        <article class="relative overflow-hidden rounded-3xl shadow-lg aspect-[3/4] bg-gray-800">

                            <img
                                src="{{ asset('img/hero.jpg') }}"
                                class="absolute inset-0 h-full w-full object-cover opacity-70"
                                alt="Coming Soon"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>

                            <div class="relative z-10 flex flex-col justify-end h-full p-6 text-white">

                                <span class="inline-block mb-3 px-3 py-1 text-xs
                                             bg-white/20 rounded-full">
                                    Coming Soon
                                </span>

                                <h3 class="text-2xl font-semibold mb-2">
                                    New Private Charter
                                </h3>

                                <p class="text-sm text-white/70 mb-4">
                                    Our next destination will be announced soon
                                </p>

                                <button
                                    disabled
                                    class="px-5 py-2.5 bg-white/30 text-white rounded-full
                                           text-sm cursor-not-allowed">
                                    Coming Soon
                                </button>
                            </div>
                        </article>
                    @endfor

                </div>

                <div class="mt-16 flex justify-center">
                    <a href="{{ url('/private-charter') }}"
                       class="inline-flex items-center gap-2 px-8 py-3
                              rounded-full border border-white/20
                              text-white font-semibold
                              bg-white/5 backdrop-blur-md
                              hover:bg-white/10 hover:border-white/40
                              transition-all duration-300">
                        See More
                        <span class="text-lg">→</span>
                    </a>
                </div>
            </div>
        </section>



        <!-- Itinerary Section -->
        {{-- <section id="itinerary" class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-gray-900 to-gray-800">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-4xl sm:text-5xl font-bold text-center mb-16 bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                    Daily Itinerary
                </h2>

                <div class="space-y-6">
                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">06:00 - 06:30</div>
                        <div class="flex-1">Pickup at your hotel and transfer to harbor</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">06:30 - 07:00</div>
                        <div class="flex-1">Start sailing - Begin your adventure!</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">08:30 - 09:30</div>
                        <div class="flex-1">Visit Padar Island - Trekking to stunning viewpoint</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">10:00 - 11:00</div>
                        <div class="flex-1">Swimming at Pink Beach - Unique pink sand paradise</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">11:30 - 12:30</div>
                        <div class="flex-1">Hunting Komodo at Komodo Island - Meet the dragons!</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">12:30 - 13:00</div>
                        <div class="flex-1">Lunch on boat - Enjoy delicious lunch box</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">13:30 - 14:00</div>
                        <div class="flex-1">Visit Taka Makassar - Pristine sandbar island</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">14:00 - 14:30</div>
                        <div class="flex-1">Hunting Manta Ray at Manta Point - Swim with giants</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">15:30 - 16:00</div>
                        <div class="flex-1">Snorkeling at Kanawa/Sebayur/Siaba/Kelor Island</div>
                    </div>

                    <div class="flex gap-6 p-6 bg-gray-800/50 rounded-xl border-l-4 border-primary hover:bg-primary/10 hover:translate-x-2 transition-all duration-300">
                        <div class="font-bold text-primary min-w-[150px]">16:30 - 17:30</div>
                        <div class="flex-1">Drop off at your hotel - Trip complete!</div>
                    </div>
                </div>
            </div>
        </section> --}}

        <!-- Contact Section -->
        <section id="contact" class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-900">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-4xl sm:text-5xl font-bold text-center mb-16 bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                    Get In Touch
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl border border-gray-700 hover:border-primary transition-all duration-300">
                        <div class="text-4xl mb-4">📍</div>
                        <h3 class="text-xl font-bold text-primary mb-4">Location</h3>
                        <p class="opacity-80 leading-relaxed">
                            Jl. Soekarno Hatta No.02<br>
                            Kampung Ujung, Labuan Bajo<br>
                            Kab. Manggarai Barat<br>
                            Nusa Tenggara Timur
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl border border-gray-700 hover:border-primary transition-all duration-300">
                        <div class="text-4xl mb-4">📞</div>
                        <h3 class="text-xl font-bold text-primary mb-4">Contact</h3>
                        <p class="opacity-80 leading-relaxed">
                            +62 811 xxxxx xx<br>
                            +62 811 xxxxx xx
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl border border-gray-700 hover:border-primary transition-all duration-300">
                        <div class="text-4xl mb-4">✉️</div>
                        <h3 class="text-xl font-bold text-primary mb-4">Email</h3>
                        <p class="opacity-80 leading-relaxed">
                            websales@1daytripkomodo.com
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        @include('layouts.footer')

        <!-- Alpine.js for interactivity -->
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

        <script>
            // Smooth scroll
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
        </script>

        <style>
            @keyframes fade-in-up {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in-up {
                animation: fade-in-up 1s ease-out;
            }

            .animation-delay-200 {
                animation-delay: 0.2s;
                animation-fill-mode: backwards;
            }

            .animation-delay-400 {
                animation-delay: 0.4s;
                animation-fill-mode: backwards;
            }
        </style>
    </body>
</html>
