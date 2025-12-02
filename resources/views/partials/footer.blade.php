{{-- Footer Component --}}
<footer class="bg-gray-50 border-t border-gray-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            {{-- Brand Column --}}
            <div class="col-span-1 md:col-span-2">
                <img src="{{ asset('images/TurboCat-white.svg') }}" alt="TurboCat" class="h-8 w-auto mb-4">
                <p class="text-sm text-gray-600 max-w-md">
                    A modern Laravel starter kit powered by Filament, Livewire, and Tailwind CSS. Built for rapid application development.
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Quick Links</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                            Home
                        </a>
                    </li>
                    {{-- Add more footer links here as needed --}}
                </ul>
            </div>

            {{-- Admin --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Admin</h3>
                <ul class="space-y-3">
                    @auth
                        <li>
                            <a href="{{ route('filament.admin.pages.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                Dashboard
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('filament.admin.auth.login') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="mt-12 pt-8 border-t border-gray-200">
            <p class="text-center text-sm text-gray-600">
                &copy; {{ date('Y') }} TurboCat. All rights reserved.
            </p>
        </div>
    </div>
</footer>
