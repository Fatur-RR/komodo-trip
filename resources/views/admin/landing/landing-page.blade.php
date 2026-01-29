<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Landing Page Settings</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

    @include('layouts.navigation')

    <div
        x-data="{
            openModal: false,
            openOpenTripModal: false,
            openPrivateCharterModal: false,

            selectedOpenTrips: @js($landingPage->openTrips->pluck('id')),
            selectedPrivateCharters: @js($landingPage->privateCharters->pluck('id')),
            max: 3
        }"
        class="max-w-7xl mx-auto px-6 lg:px-8 py-24"
    >




        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-10">
            <div>
                <h1 class="text-3xl font-bold">Landing Page Settings</h1>
                <p class="text-gray-400 mt-2">
                    Manage hero section, open trip, and private charter visibility
                </p>
            </div>

            <!-- Add / Edit Button -->
            <button
                @click="openModal = true"
                class="mt-6 sm:mt-0 inline-flex items-center gap-2 px-5 py-2.5
                    bg-white text-black rounded-xl text-sm font-medium
                    hover:bg-white/90 transition">
                ✏️ Edit Landing Page
            </button>

        </div>

        <!-- Content -->
        @if($landingPage)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Hero Section -->
            <div class="lg:col-span-2 bg-gray-800/60 border border-white/10 rounded-2xl p-6">
                <h2 class="text-lg font-semibold mb-6">Hero Section</h2>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Title</p>
                        <p class="text-white font-medium">{{ $landingPage->title }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-400 mb-1">Sub Title</p>
                        <p class="text-gray-300">{{ $landingPage->sub_title }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-400 mb-2">Hero Image</p>
                        @if($landingPage->hero)
                            <img src="{{ asset('storage/'.$landingPage->hero) }}"
                                 class="rounded-xl w-full h-48 object-cover border border-white/10">
                        @else
                            <p class="text-gray-500 italic">No image uploaded</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status / Info -->
            <div class="bg-gray-800/60 border border-white/10 rounded-2xl p-6">
                <h2 class="text-lg font-semibold mb-6">Sections Status</h2>

                <div class="space-y-5">

                    <div class="flex items-center justify-between">
                        <span class="text-gray-300">Open Trip</span>
                        <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-xs">
                            {{ $landingPage->openTrips->count() }} items
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-gray-300">Private Charter</span>
                        <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-400 text-xs">
                            {{ $landingPage->privateCharters->count() }} items
                        </span>
                    </div>

                </div>
            </div>

        </div>

        <!-- Open Trip List -->
        <div class="mt-16">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold">Open Trip Section - Max : 3</h2>
                <button
                    @click="openOpenTripModal = true"
                    class="px-4 py-2 text-sm bg-white/10 rounded-lg hover:bg-white/20 transition">
                    Select Open Trip
                </button>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($landingPage->openTrips as $trip)
                    <div class="bg-gray-800/60 border border-white/10 rounded-xl overflow-hidden">

                        {{-- Image --}}
                        @if ($trip->image)
                            <img
                                src="{{ asset('storage/' . $trip->image) }}"
                                alt="{{ $trip->title }}"
                                class="w-full h-48 object-cover"
                            >
                        @else
                            <div class="w-full h-48 bg-gray-700 flex items-center justify-center text-gray-400">
                                No Image
                            </div>
                        @endif

                        {{-- Content --}}
                        <div class="p-5 space-y-2">
                            <h3 class="font-semibold text-white">
                                {{ $trip->title }}
                            </h3>

                            <div class="flex items-center justify-between text-sm text-gray-400">
                                <span>Pax: {{ $trip->pax_capacity }}</span>
                                <span>Dest: {{ $trip->destination_capacity }}</span>
                            </div>

                            <div class="text-lg font-bold text-white">
                                Rp {{ number_format($trip->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 italic">No open trip data</p>
                @endforelse


            </div>
        </div>

        <!-- Private Charter List -->
        <div class="mt-16">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold">Private Charter Section - Max : 3</h2>
                <button
                    @click="openPrivateCharterModal = true"
                    class="px-4 py-2 text-sm bg-white/10 rounded-lg hover:bg-white/20 transition">
                    Select Private Charter
                </button>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($landingPage->privateCharters as $charter)
                    <div class="bg-gray-800/60 border border-white/10 rounded-xl overflow-hidden">

                        {{-- Image --}}
                        @if ($charter->image)
                            <img
                                src="{{ asset('storage/' . $charter->image) }}"
                                alt="{{ $charter->title }}"
                                class="w-full h-48 object-cover"
                            >
                        @else
                            <div class="w-full h-48 bg-gray-700 flex items-center justify-center text-gray-400">
                                No Image
                            </div>
                        @endif

                        {{-- Content --}}
                        <div class="p-5 space-y-2">
                            <h3 class="font-semibold text-white">
                                {{ $charter->title }}
                            </h3>

                            <div class="flex items-center justify-between text-sm text-gray-400">
                                <span>Pax: {{ $charter->pax_capacity }}</span>
                                <span>Dest: {{ $charter->destination_capacity }}</span>
                            </div>

                            <div class="text-lg font-bold text-white">
                                Rp {{ number_format($charter->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 italic">No private charter data</p>
                @endforelse


            </div>
        </div>

        @else
            <!-- Empty State -->
            <div class="text-center py-32">
                <h2 class="text-2xl font-semibold mb-4">No Landing Page Data</h2>
                <p class="text-gray-400 mb-8">
                    Create your first landing page content
                </p>
                <a href="#"
                   class="inline-flex px-6 py-3 bg-white text-black rounded-xl font-medium hover:bg-white/90 transition">
                    + Create Landing Page
                </a>
            </div>
        @endif

        <div
            x-show="openModal"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm"
            >
            <!-- Modal Box -->
            <div
                @click.away="openModal = false"
                class="w-full max-w-2xl bg-gray-900 border border-white/10 rounded-2xl p-8"
            >
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold">
                        Landing Page Settings
                    </h2>
                    <button
                        @click="openModal = false"
                        class="text-gray-400 hover:text-white transition"
                    >
                        ✕
                    </button>
                </div>

                <!-- Form -->
                <form
                    action="{{ route('landing-page.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf

                    <!-- Title -->
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">
                            Hero Title
                        </label>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $landingPage->title ?? '') }}"
                            required
                            class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5
                                text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white/20"
                            placeholder="Explore Komodo Island With Us"
                        >
                    </div>

                    <!-- Sub Title -->
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">
                            Hero Sub Title
                        </label>
                        <textarea
                            name="sub_title"
                            rows="3"
                            class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5
                                text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white/20"
                            placeholder="One day trip & private charter experience"
                        >{{ old('sub_title', $landingPage->sub_title ?? '') }}</textarea>
                    </div>

                    <!-- Hero Image -->
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">
                            Hero Image
                        </label>

                        @if(!empty($landingPage?->hero))
                            <img
                                src="{{ asset('storage/'.$landingPage->hero) }}"
                                class="w-full h-40 object-cover rounded-xl border border-white/10 mb-3"
                            >
                        @endif

                        <input
                            type="file"
                            name="hero"
                            class="w-full text-sm text-gray-400
                                file:bg-white/10 file:border-0
                                file:px-4 file:py-2 file:rounded-lg
                                file:text-white file:cursor-pointer"
                        >
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-white/10">
                        <button
                            type="button"
                            @click="openModal = false"
                            class="px-5 py-2.5 rounded-xl text-sm text-gray-300
                                hover:bg-white/10 transition"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-medium
                                bg-white text-black hover:bg-white/90 transition"
                        >
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-show="openOpenTripModal"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70">


            <div
                @click.away="openOpenTripModal = false"
                class="w-full max-w-xl bg-gray-900 rounded-2xl p-6">

                <h2 class="text-lg font-semibold mb-4">Select Open Trips</h2>

                <form action="{{ route('landing-page.sync-open-trips') }}" method="POST">
                    @csrf

                    <div class="space-y-3 max-h-80 overflow-y-auto">

                        @foreach ($allOpenTrips as $trip)
                            <label class="flex items-center gap-3 bg-gray-800 p-3 rounded-lg">
                                <input
                                    type="checkbox"
                                    name="open_trips[]"
                                    value="{{ $trip->id }}"
                                    x-model="selectedOpenTrips"
                                    :class="selectedOpenTrips.length >= max && !selectedOpenTrips.includes({{ $trip->id }})
                                        ? 'opacity-50 pointer-events-none'
                                        : ''"
                                    class="rounded text-indigo-500"
                                />


                                <span>{{ $trip->title }}</span>
                            </label>
                        @endforeach


                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button
                            type="button"
                            @click="openOpenTripModal = false"
                            class="px-4 py-2 text-sm text-gray-400">
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="px-5 py-2 bg-white text-black rounded-lg text-sm">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-show="openPrivateCharterModal"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70">


            <div
                @click.away="openPrivateCharterModal = false"
                class="w-full max-w-xl bg-gray-900 rounded-2xl p-6">

                <h2 class="text-lg font-semibold mb-4">Select Private Charter</h2>

                <form action="{{ route('landing-page.sync-private-charters') }}" method="POST">
                    @csrf

                    <div class="space-y-3 max-h-80 overflow-y-auto">

                        @foreach ($allPrivateCharters as $charter)
                            <label class="flex items-center gap-3 bg-gray-800 p-3 rounded-lg">
                                <input
                                    type="checkbox"
                                    name="private_charters[]"
                                    value="{{ $charter->id }}"
                                    x-model="selectedPrivateCharters"
                                    :class="selectedPrivateCharters.length >= max && !selectedPrivateCharters.includes({{ $charter->id }})
                                        ? 'opacity-50 pointer-events-none'
                                        : ''"
                                    class="rounded text-indigo-500"
                                />



                                <span>{{ $charter->title }}</span>
                            </label>
                        @endforeach


                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button
                            type="button"
                            @click="openPrivateCharterModal = false"
                            class="px-4 py-2 text-sm text-gray-400">
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="px-5 py-2 bg-white text-black rounded-lg text-sm">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>



    </div>

    <!-- Modal -->



    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
