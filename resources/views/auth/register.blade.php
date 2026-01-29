<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white font-[Instrument_Sans]">

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-gray-800/70 backdrop-blur
                border border-white/10 rounded-2xl p-8 space-y-6">

        <!-- Header -->
        <div class="text-center space-y-1">
            <h1 class="text-2xl font-semibold">Create Account</h1>
            <p class="text-sm text-gray-400">Register to get started</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label class="text-sm text-gray-400">Name</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    class="mt-1 w-full bg-gray-900 border border-gray-700 rounded-lg
                           px-4 py-2 text-white
                           focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                @error('name')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="text-sm text-gray-400">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="mt-1 w-full bg-gray-900 border border-gray-700 rounded-lg
                           px-4 py-2 text-white
                           focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                @error('email')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="text-sm text-gray-400">Password</label>
                <input
                    type="password"
                    name="password"
                    required
                    class="mt-1 w-full bg-gray-900 border border-gray-700 rounded-lg
                           px-4 py-2 text-white
                           focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                @error('password')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="text-sm text-gray-400">Confirm Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="mt-1 w-full bg-gray-900 border border-gray-700 rounded-lg
                           px-4 py-2 text-white
                           focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                @error('password_confirmation')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-500
                       transition rounded-xl py-3 font-semibold"
            >
                Register
            </button>
        </form>

        <!-- Footer -->
        <div class="text-center text-sm text-gray-400">
            Already have an account?
            <a href="{{ route('login') }}"
               class="text-indigo-400 hover:text-indigo-300">
                Login
            </a>
        </div>

        <div class="text-center text-xs text-gray-500 pt-2">
            © 2025 PT Indo Cruise Holiday
        </div>
    </div>
</div>

</body>
</html>
