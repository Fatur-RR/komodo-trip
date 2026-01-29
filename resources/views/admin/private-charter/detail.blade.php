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

@include('layouts.navigation')

<div class="max-w-6xl mx-auto px-6 py-24">

    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold">
            Detail Private Charter
        </h1>
        <p class="text-gray-400 mt-2">
            {{ $privateCharter->title }}
        </p>
    </div>

    <!-- Upload -->
    <div class="bg-gray-800/60 border border-white/10 rounded-2xl p-6 mb-10">
        <form
            action="{{ route('dashboard.private-charter.detail.store', $privateCharter->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="flex flex-col md:flex-row gap-4 items-start md:items-end"
        >
            @csrf

            <div class="w-full">
                <label class="block text-sm text-gray-400 mb-2">
                    Upload Detail Image
                </label>
                <input
                    type="file"
                    name="image"
                    required
                    class="w-full text-sm text-gray-400
                        file:bg-white/10 file:border-0
                        file:px-4 file:py-2
                        file:rounded-lg
                        file:text-white"
                >
            </div>

            <button
                class="px-6 py-2 rounded-xl bg-white text-black hover:bg-white/90 transition"
            >
                Upload
            </button>
        </form>
    </div>

    <!-- Gallery -->
    <div>
        <h2 class="text-xl font-semibold mb-5">
            Gallery Images
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            @php
                $max = 3;
                $count = $details->count();
            @endphp

            {{-- Existing images --}}
            @foreach ($details as $detail)
                <div class="relative group">
                    <img
                        src="{{ asset('storage/'.$detail->image) }}"
                        class="w-full h-48 object-cover rounded-2xl border border-white/10"
                    >

                    <!-- Delete (optional) -->
                    <form
                        action="{{ route('dashboard.private-charter.detail.delete', $detail->id) }}"
                        method="POST"
                        class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition"
                        onsubmit="return confirm('Delete this image?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            class="bg-red-500/80 text-white text-xs px-3 py-1 rounded-lg"
                        >
                            Delete
                        </button>
                    </form>
                </div>
            @endforeach

            {{-- Placeholder --}}
            @for ($i = $count; $i < $max; $i++)
                <div
                    class="h-48 rounded-2xl border border-dashed border-white/20
                        flex items-center justify-center text-gray-500"
                >
                    No Image
                </div>
            @endfor
        </div>
    </div>

    <!-- Itinerary Section -->
    <div
        x-data="{
            openAdd: false,
            openEdit: false,
            editId: null,
            editText: ''
        }"
        class="mt-16"
        >
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold">Itinerary</h2>

            <button
                @click="openAdd = true"
                class="px-4 py-2 bg-white text-black rounded-xl text-sm hover:bg-white/90"
            >
                + Add Itinerary
            </button>
        </div>

        <!-- List -->
        <div class="space-y-4">
            @forelse ($privateCharter->itineraryCharters as $itinerary)
                <div
                    class="bg-gray-800/70 border border-white/10 rounded-xl p-4
                           flex flex-col md:flex-row md:items-start md:justify-between gap-4"
                >
                    {{-- Text --}}
                    <div class="flex-1">
                        <p class="text-gray-300 whitespace-pre-line leading-relaxed text-sm">
                            {{ $itinerary->text }}
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2 shrink-0">
                        <button
                            @click="
                                openEdit = true;
                                editId = {{ $itinerary->id }};
                                editText = @js($itinerary->text);
                            "
                            class="px-3 py-1.5 text-xs rounded-lg
                                   bg-indigo-500/20 text-indigo-400
                                   hover:bg-indigo-500/30 transition"
                        >
                            Edit
                        </button>

                        <form
                            action="{{ route('dashboard.private-charter.itinerary.delete', $itinerary->id) }}"
                            method="POST"
                            onsubmit="return confirm('Delete itinerary?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="px-3 py-1.5 text-xs rounded-lg
                                       bg-red-500/20 text-red-400
                                       hover:bg-red-500/30 transition"
                            >
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-gray-500 italic text-sm">
                    No itinerary added yet
                </div>
            @endforelse
        </div>


        <!-- ================= ADD MODAL ================= -->
        <div
            x-show="openAdd"
            x-transition
            class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center"
        >
            <div
                @click.away="openAdd = false"
                class="bg-gray-900 w-full max-w-lg rounded-2xl p-6"
            >
                <h3 class="text-lg font-semibold mb-4">Add Itinerary</h3>

                <form
                    action="{{ route('dashboard.private-charter.itinerary.store', $privateCharter->id) }}"
                    method="POST"
                >
                    @csrf

                    <textarea
                        name="text"
                        required
                        rows="4"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl p-3 text-white"
                        placeholder="Itinerary description..."
                    ></textarea>

                    <div class="flex justify-end gap-3 mt-6">
                        <button
                            type="button"
                            @click="openAdd = false"
                            class="text-sm text-gray-400"
                        >
                            Cancel
                        </button>

                        <button
                            class="px-5 py-2 bg-white text-black rounded-xl text-sm"
                        >
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= EDIT MODAL ================= -->
        <div
            x-show="openEdit"
            x-transition
            class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center"
        >
            <div
                @click.away="openEdit = false"
                class="bg-gray-900 w-full max-w-lg rounded-2xl p-6"
            >
                <h3 class="text-lg font-semibold mb-4">Edit Itinerary</h3>

                <form
                    :action="`/dashboard/private-charter/itinerary/${editId}`"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <textarea
                        name="text"
                        x-model="editText"
                        required
                        rows="4"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl p-3 text-white"
                    ></textarea>

                    <div class="flex justify-end gap-3 mt-6">
                        <button
                            type="button"
                            @click="openEdit = false"
                            class="text-sm text-gray-400"
                        >
                            Cancel
                        </button>

                        <button
                            class="px-5 py-2 bg-white text-black rounded-xl text-sm"
                        >
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div
        x-data="{
            openAdd: false,
            openEdit: false,
            editId: null,
            editText: ''
        }"
        class="mt-16"
        >
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold">Include & Exclude</h2>

            <button
                @click="openAdd = true"
                class="px-4 py-2 bg-white text-black rounded-xl text-sm hover:bg-white/90"
            >
                + Add Include & Exclude
            </button>
        </div>

        <!-- List -->
        <div class="space-y-4">
            @forelse ($privateCharter->includeCharters as $include)
                <div
                    class="bg-gray-800/70 border border-white/10 rounded-xl p-4
                           flex flex-col md:flex-row md:items-start md:justify-between gap-4"
                >
                    {{-- Text --}}
                    <div class="flex-1">
                        <p class="text-gray-300 whitespace-pre-line leading-relaxed text-sm">
                            {{ $include->text }}
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2 shrink-0">
                        <button
                            @click="
                                openEdit = true;
                                editId = {{ $include->id }};
                                editText = @js($include->text);
                            "
                            class="px-3 py-1.5 text-xs rounded-lg
                                   bg-indigo-500/20 text-indigo-400
                                   hover:bg-indigo-500/30 transition"
                        >
                            Edit
                        </button>

                        <form
                            action="{{ route('dashboard.private-charter.include.delete', $include->id) }}"
                            method="POST"
                            onsubmit="return confirm('Delete include?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="px-3 py-1.5 text-xs rounded-lg
                                       bg-red-500/20 text-red-400
                                       hover:bg-red-500/30 transition"
                            >
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-gray-500 italic text-sm">
                    No include & exclude added yet
                </div>
            @endforelse
        </div>


        <!-- ================= ADD MODAL ================= -->
        <div
            x-show="openAdd"
            x-transition
            class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center"
        >
            <div
                @click.away="openAdd = false"
                class="bg-gray-900 w-full max-w-lg rounded-2xl p-6"
            >
                <h3 class="text-lg font-semibold mb-4">Add Include & exclude</h3>

                <form
                    action="{{ route('dashboard.private-charter.include.store', $privateCharter->id) }}"
                    method="POST"
                >
                    @csrf

                    <textarea
                        name="text"
                        required
                        rows="4"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl p-3 text-white"
                        placeholder="Include description..."
                    ></textarea>

                    <div class="flex justify-end gap-3 mt-6">
                        <button
                            type="button"
                            @click="openAdd = false"
                            class="text-sm text-gray-400"
                        >
                            Cancel
                        </button>

                        <button
                            class="px-5 py-2 bg-white text-black rounded-xl text-sm"
                        >
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= EDIT MODAL ================= -->
        <div
            x-show="openEdit"
            x-transition
            class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center"
        >
            <div
                @click.away="openEdit = false"
                class="bg-gray-900 w-full max-w-lg rounded-2xl p-6"
            >
                <h3 class="text-lg font-semibold mb-4">Edit Include & Exclude</h3>

                <form
                    :action="`/dashboard/private-charter/include/${editId}`"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <textarea
                        name="text"
                        x-model="editText"
                        required
                        rows="4"
                        class="w-full bg-gray-800 border border-white/10 rounded-xl p-3 text-white"
                    ></textarea>

                    <div class="flex justify-end gap-3 mt-6">
                        <button
                            type="button"
                            @click="openEdit = false"
                            class="text-sm text-gray-400"
                        >
                            Cancel
                        </button>

                        <button
                            class="px-5 py-2 bg-white text-black rounded-xl text-sm"
                        >
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


</div>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
