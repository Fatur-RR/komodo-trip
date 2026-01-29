<nav x-data="{ scrolled: false, mobileMenuOpen: false }"
    @scroll.window="scrolled = window.pageYOffset > 50"
    :class="scrolled
    ? 'bg-black/60 backdrop-blur-xl shadow-lg border-white/10'
    : 'bg-black/30 backdrop-blur-md border-white/5'"
    class="fixed top-4 left-1/2 -translate-x-1/2
        w-[95%] max-w-7xl
        rounded-2xl
        z-50
        transition-all duration-300
        border">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="px-6">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <div class="text-xl font-semibold text-white tracking-wide">
                    1DAYTRIPKOMODO
                </div>

                <!-- Desktop Menu -->
                <ul class="hidden md:flex items-center space-x-8 text-sm text-white/80">
                    <li><a href="{{ url('/') }}" class="hover:text-white transition">HOME</a></li>
                    <li><a href="{{ url('/open-trip') }}" class="hover:text-white transition">OPEN TRIP</a></li>
                    <li><a href="{{ url('/private-charter') }}" class="hover:text-white transition">PRIVATE CHARTER</a></li>
                    {{-- <li><a href="#itinerary" class="hover:text-white transition">ITINERARY</a></li> --}}
                    <li><a href="#contact" class="hover:text-white transition">CONTACT</a></li>
                </ul>

                @if (Route::has('login'))
                <!-- Right Button -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-1.5 text-sm bg-white text-black rounded-full hover:bg-white/90 transition">
                        dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="px-4 py-1.5 text-sm text-white/80 hover:text-white transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-1.5 text-sm bg-white text-black rounded-full hover:bg-white/90 transition">
                        Sign up
                    </a>
                    @endauth

                </div>
                @endif

                <!-- Mobile Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

            </div>


        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen"
            x-transition
            class="md:hidden mt-4 mb-4 bg-black/70 backdrop-blur-xl border border-white/10 rounded-xl overflow-hidden">
            <a href="{{ url('/') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">HOME</a>
            <a href="{{ url('/open-trip') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">OPEN TRIP</a>
            <a href="{{ url('/private-charter') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">PRIVATE CHARTER</a>
            {{-- <a href="#itinerary" class="block px-4 py-3 text-white/80 hover:bg-white/10">ITINERARY</a> --}}
            <a href="#contact" class="block px-4 py-3 text-white/80 hover:bg-white/10">CONTACT</a>
        </div>
    </div>
</nav>
