{{-- Navigation Component --}}
<nav class="bg-white border-b border-gray-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between items-center">
            {{-- Logo --}}
            <div class="flex shrink-0 items-center">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/TurboCat-white.svg') }}" alt="TurboCat" class="h-8 w-auto">
                </a>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex md:items-center md:gap-8">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                    Home
                </a>
                {{-- Add more navigation links here as needed --}}
            </div>

            {{-- Right side buttons --}}
            <div class="hidden md:flex md:items-center md:gap-4">
                @auth
                    <a href="{{ route('filament.admin.pages.dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('filament.admin.auth.login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                        Login
                    </a>
                @endauth
            </div>

            {{-- Mobile menu button --}}
            <div class="flex md:hidden">
                <button type="button"
                        class="inline-flex items-center justify-center rounded-md p-2 text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#2B97AA]"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        x-data="{ mobileMenuOpen: false }">
                    <span class="sr-only">Open main menu</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="md:hidden" x-data="{ open: false }" x-show="open" @click.away="open = false" style="display: none;">
        <div class="space-y-1 px-4 pb-3 pt-2">
            <a href="{{ route('home') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                Home
            </a>
            {{-- Add more mobile navigation links here as needed --}}

            @auth
                <a href="{{ route('filament.admin.pages.dashboard') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    Dashboard
                </a>
            @else
                <a href="{{ route('filament.admin.auth.login') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    Login
                </a>
            @endauth
        </div>
    </div>
</nav>
