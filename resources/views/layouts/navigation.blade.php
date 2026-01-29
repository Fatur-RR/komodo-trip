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
                    <li><a href="{{ url('/dashboard') }}" class="hover:text-white transition">DASHBOARD</a></li>
                    <li><a href="{{ url('/dashboard/open-trip') }}" class="hover:text-white transition">OPEN TRIP</a></li>
                    <li><a href="{{ url('/dashboard/private-charter') }}" class="hover:text-white transition">PRIVATE CHARTER</a></li>
                    <li><a href="{{ url('/trip-booking/list') }}" class="hover:text-white transition">BOOKING LIST</a></li>
                    {{-- <li><a href="#itinerary" class="hover:text-white transition">ITINERARY</a></li> --}}
                    <li><a href="#contact" class="hover:text-white transition">CONTACT</a></li>
                </ul>

                @if (Route::has('login'))
                <div class="hidden md:flex items-center">
                    @auth
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="flex items-center gap-2 px-4 py-1.5 text-sm bg-white text-black rounded-full hover:bg-white/90 transition">
                                {{ Auth::user()->name }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open"
                                @click.outside="open = false"
                                x-transition
                                class="absolute right-0 mt-3 w-48 bg-black/80 backdrop-blur-xl border border-white/10 rounded-xl overflow-hidden text-sm text-white z-50">

                                {{-- <a href="{{ route('dashboard') }}"
                                    class="block px-4 py-3 hover:bg-white/10 transition">
                                    Dashboard
                                </a> --}}

                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-3 hover:bg-white/10 transition">
                                    Profile
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-3 hover:bg-red-500/20 transition">
                                        Logout
                                    </button>
                                </form>

                                {{-- <div class="border-t border-white/10"></div> --}}


                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-1.5 text-sm text-white/80 hover:text-white transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="px-4 py-1.5 text-sm bg-white text-black rounded-full hover:bg-white/90 transition">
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
            <a href="{{ url('/dashboard') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">DASHBOARD</a>
            <a href="{{ url('/dashboard/open-trip') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">OPEN TRIP</a>
            <a href="{{ url('/dashboard/private-charter') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">PRIVATE CHARTER</a>
            <a href="{{ url('/trip-booking/list') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">BOOKING LIST</a>
            {{-- <a href="#itinerary" class="block px-4 py-3 text-white/80 hover:bg-white/10">ITINERARY</a> --}}
            <a href="#contact" class="block px-4 py-3 text-white/80 hover:bg-white/10">CONTACT</a>
            <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-white/80 hover:bg-white/10">PROFILE</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-3 text-white/80 hover:bg-white/10">
                    LOGOUT
                </button>
            </form>
        </div>
    </div>
</nav>
