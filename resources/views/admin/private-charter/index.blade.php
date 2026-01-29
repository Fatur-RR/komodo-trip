<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Charter Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

@include('layouts.navigation')

<div x-data="{
        openModal: false,
        editModal: false,
        selectedCharter: {}
    }" class="max-w-7xl mx-auto px-6 lg:px-8 py-24">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-10">
        <div>
            <h1 class="text-3xl font-bold">Private Charter</h1>
            <p class="text-gray-400 mt-2">
                Manage Private Charter packages shown on landing page
            </p>
        </div>

        <button
            @click="openModal = true"
            class="mt-6 sm:mt-0 inline-flex items-center gap-2 px-5 py-2.5
                bg-white text-black rounded-xl text-sm font-medium
                hover:bg-white/90 transition">
            + Add Private Charter
        </button>
    </div>

    <!-- List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($privateCharters as $trip)
            <div class="bg-gray-800/60 border border-white/10 rounded-2xl overflow-hidden">
                <!-- Image -->
                <div class="h-40 bg-gray-700">
                    @if($trip->image)
                        <img src="{{ asset('storage/'.$trip->image) }}"
                             class="w-full h-full object-cover">
                    @endif
                </div>

                <!-- Content -->
                <div class="p-5 space-y-3">
                    <h3 class="text-lg font-semibold">
                        {{ $trip->title }}
                    </h3>

                    <div class="text-sm text-gray-400 space-y-1">
                        <p>👥 Pax: {{ $trip->pax_capacity }}</p>
                        <p>📍 Destination: {{ $trip->destination_capacity }}</p>
                        <p class="text-white font-medium">
                            💰 Rp {{ number_format($trip->price, 0, ',', '.') }}
                        </p>
                        <p class="text-white font-medium">
                            💰 Ticket : Rp {{ number_format($trip->ticket_price, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-white/10">
                        <button
                        @click="
                            editModal = true;
                            selectedCharter = @js([
                                'id' => $trip->id,
                                'title' => $trip->title,
                                'boat_name' => $trip->boat_name,
                                'boat_code' => $trip->boat_code,
                                'pax_capacity' => $trip->pax_capacity,
                                'destination_capacity' => $trip->destination_capacity,
                                'price' => $trip->price,
                                'ticket_price' => $trip->ticket_price,
                                'image' => $trip->image,
                            ])
                        "
                        class="px-4 py-1.5 text-sm rounded-lg
                            bg-blue-500/20 text-blue-400
                            hover:bg-blue-500/30 transition"
                    >
                        Edit
                    </button>


                        <form
                            action="{{ route('dashboard.private-charter.delete', $trip->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure want to delete this private charter?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="px-4 py-1.5 text-sm rounded-lg
                                    bg-red-500/20 text-red-400
                                    hover:bg-red-500/30 transition"
                            >
                                Delete
                            </button>
                        </form>

                        <a
                            href="{{ route('dashboard.private-charter.detail', $trip->id) }}"
                            class="px-4 py-1.5 text-sm rounded-lg
                                bg-emerald-500/20 text-emerald-400
                                hover:bg-emerald-500/30 transition"
                        >
                            Detail
                        </a>

                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 italic col-span-full text-center">
                No private charter data available
            </p>
        @endforelse
    </div>

    <!-- Modal Create -->
    <div
        x-show="openModal"
        x-transition
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm"
    >
        <div
            @click.away="openModal = false"
            class="w-full max-w-xl bg-gray-900 border border-white/10 rounded-2xl p-8"
        >
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold">Add Private Charter</h2>
                <button @click="openModal = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            <!-- Form -->
            <form
                action="{{ route('dashboard.private-charter.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-5"
            >
                @csrf


                <div>
                    <label class="text-sm text-gray-400">Title</label>
                    <input type="text" name="title"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5">
                </div>

                <div>
                    <label class="text-sm text-gray-400">Image</label>
                    <input type="file" name="image"
                        class="w-full text-sm text-gray-400
                        file:bg-white/10 file:border-0
                        file:px-4 file:py-2 file:rounded-lg
                        file:text-white">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-400">Pax Capacity</label>
                        <input type="number" name="pax_capacity"
                            class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5">
                    </div>

                    <div>
                        <label class="text-sm text-gray-400">Destination Capacity</label>
                        <input type="number" name="destination_capacity"
                            class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5">
                    </div>
                </div>

                <div>
                    <label class="text-sm text-gray-400">Price</label>
                    <input type="number" name="price"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5">
                </div>

                <div>
                    <label class="text-sm text-gray-400">Ticket Price</label>
                    <input type="number" name="ticket_price"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5">
                </div>

                <div>
                    <label class="text-sm text-gray-400">Boat Name</label>
                    <input type="text" name="boat_name"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5">
                </div>

                <div>
                    <label class="text-sm text-gray-400">Boat Code</label>
                    <input type="text" name="boat_code"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-2.5">
                </div>

                <!-- Action -->
                <div class="flex justify-end gap-3 pt-6 border-t border-white/10">
                    <button type="button"
                        @click="openModal = false"
                        class="px-5 py-2 text-sm rounded-xl hover:bg-white/10">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-6 py-2 text-sm rounded-xl bg-white text-black hover:bg-white/90">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Edit Modal -->
    <div
        x-show="editModal"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm"
    >
        <div
            @click.away="editModal = false"
            class="w-full max-w-md max-h-[90vh] bg-gray-900 border border-white/10 rounded-xl p-5 flex flex-col  overflow-y-auto pr-3"
        >
            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">Edit Private Charter</h2>
                <button
                    @click="editModal = false"
                    class="text-gray-400 hover:text-white"
                >
                    ✕
                </button>
            </div>

            <!-- Form -->
            <form
                :action="`/dashboard/private-charter/${selectedCharter.id}`"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-4"
            >
                @csrf
                @method('PUT')

                <!-- Input -->
                <div>
                    <label class="text-xs text-gray-400">Title</label>
                    <input
                        type="text"
                        name="title"
                        x-model="selectedCharter.title"
                        class="w-full bg-gray-800 border border-white/10 rounded-lg px-3 py-2 text-sm"
                    >
                </div>

                <div>
                    <label class="text-xs text-gray-400">Boat Name</label>
                    <input
                        type="text"
                        name="boat_name"
                        x-model="selectedCharter.boat_name"
                        class="w-full bg-gray-800 border border-white/10 rounded-lg px-3 py-2 text-sm"
                    >
                </div>

                <div>
                    <label class="text-xs text-gray-400">Boat Code</label>
                    <input
                        type="text"
                        name="boat_code"
                        x-model="selectedCharter.boat_code"
                        class="w-full bg-gray-800 border border-white/10 rounded-lg px-3 py-2 text-sm"
                    >
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs text-gray-400">Pax</label>
                        <input
                            type="number"
                            name="pax_capacity"
                            x-model="selectedCharter.pax_capacity"
                            class="w-full bg-gray-800 border border-white/10 rounded-lg px-3 py-2 text-sm"
                        >
                    </div>

                    <div>
                        <label class="text-xs text-gray-400">Dest</label>
                        <input
                            type="number"
                            name="destination_capacity"
                            x-model="selectedCharter.destination_capacity"
                            class="w-full bg-gray-800 border border-white/10 rounded-lg px-3 py-2 text-sm"
                        >
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-400">Price</label>
                    <input
                        type="number"
                        name="price"
                        x-model="selectedCharter.price"
                        class="w-full bg-gray-800 border border-white/10 rounded-lg px-3 py-2 text-sm"
                    >
                </div>

                <div>
                    <label class="text-xs text-gray-400">Ticket Price</label>
                    <input
                        type="number"
                        name="ticket_price"
                        x-model="selectedCharter.ticket_price"
                        class="w-full bg-gray-800 border border-white/10 rounded-lg px-3 py-2 text-sm"
                    >
                </div>

                <!-- Current Image -->
                <template x-if="selectedCharter.image">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Current Image</p>
                        <img
                            :src="`/storage/${selectedCharter.image}`"
                            class="w-full h-32 object-cover rounded-lg border border-white/10"
                        >
                    </div>
                </template>

                <!-- Change Image -->
                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Change Image</label>
                    <input
                        type="file"
                        name="image"
                        class="w-full text-xs text-gray-400
                            file:bg-white/10 file:border-0
                            file:px-3 file:py-1.5
                            file:rounded-md
                            file:text-white"
                    >
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4 border-t border-white/10">
                    <button
                        type="button"
                        @click="editModal = false"
                        class="px-4 py-2 text-xs rounded-lg text-gray-300 hover:bg-white/10"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="px-5 py-2 text-xs rounded-lg font-medium
                            bg-white text-black hover:bg-white/90"
                    >
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>



</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
