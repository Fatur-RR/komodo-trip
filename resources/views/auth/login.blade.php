<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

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
            <h1 class="text-2xl font-semibold">Welcome Back</h1>
            <p class="text-sm text-gray-400">Login to your account</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 text-sm rounded-lg px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="text-sm text-gray-400">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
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

            <!-- Remember -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-400">
                    <input
                        type="checkbox"
                        name="remember"
                        class="rounded border-gray-600 bg-gray-900 text-indigo-600
                               focus:ring-indigo-500"
                    >
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-indigo-400 hover:text-indigo-300">
                        Forgot password?
                    </a>
                @endif
                <a href="{{ route('register') }}"  class="text-indigo-400 hover:text-indigo-300">
                    Sign up
                </a>
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-500
                       transition rounded-xl py-3 font-semibold"
            >
                Log In
            </button>
        </form>

        <!-- Footer -->
        <div class="text-center text-xs text-gray-500">
            © 2025 PT Indo Cruise Holiday
        </div>
    </div>
</div>

</body>
</html>
