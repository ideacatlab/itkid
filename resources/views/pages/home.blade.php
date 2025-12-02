@extends('layouts.app')

@section('title', 'TurboCat Starter Kit - Home')
@section('meta_description', 'A modern Laravel starter kit powered by Filament, Livewire, and Tailwind CSS.')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-gray-50 to-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">
                    Welcome to TurboCat
                </h1>
                <p class="mt-6 text-lg leading-8 text-gray-600 max-w-2xl mx-auto">
                    A powerful Laravel starter kit with Filament admin panel, Livewire, and Tailwind CSS.
                    Start building your next project with confidence.
                </p>
                <div class="mt-10 flex items-center justify-center gap-6">
                    @auth
                        <a href="{{ route('filament.admin.pages.dashboard') }}"
                           class="rounded-md bg-[#2B97AA] px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#237a8a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2B97AA] transition-colors">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('filament.admin.auth.login') }}"
                           class="rounded-md bg-[#2B97AA] px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#237a8a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2B97AA] transition-colors">
                            Get Started
                        </a>
                    @endauth
                    <a href="#features"
                       class="text-sm font-semibold leading-6 text-gray-900 hover:text-gray-700 transition-colors">
                        Learn more <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-24 sm:py-32 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                    Everything you need to start
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    Built with modern tools and best practices
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Feature 1 --}}
                <div class="relative p-8 bg-gray-50 rounded-2xl">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-lg bg-[#2B97AA]/10">
                        <svg class="w-6 h-6 text-[#2B97AA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                        Filament Admin Panel
                    </h3>
                    <p class="text-gray-600">
                        Powerful admin panel with role-based permissions, multi-factor authentication, and beautiful UI components.
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="relative p-8 bg-gray-50 rounded-2xl">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-lg bg-[#2B97AA]/10">
                        <svg class="w-6 h-6 text-[#2B97AA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                        Modern Stack
                    </h3>
                    <p class="text-gray-600">
                        Laravel 12, Livewire 3, Alpine.js, and Tailwind CSS v4 - the latest and greatest tools for rapid development.
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="relative p-8 bg-gray-50 rounded-2xl">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-lg bg-[#2B97AA]/10">
                        <svg class="w-6 h-6 text-[#2B97AA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                        Security First
                    </h3>
                    <p class="text-gray-600">
                        Built-in authentication, authorization with Hexa Lite, MFA support, and security best practices out of the box.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="bg-[#2B97AA]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Ready to get started?
                </h2>
                <p class="mt-4 text-lg text-white/90 max-w-2xl mx-auto">
                    Start building your next project with TurboCat Starter Kit
                </p>
                <div class="mt-10">
                    @auth
                        <a href="{{ route('filament.admin.pages.dashboard') }}"
                           class="rounded-md bg-white px-6 py-3 text-sm font-semibold text-[#2B97AA] shadow-sm hover:bg-gray-100 transition-colors">
                            Open Dashboard
                        </a>
                    @else
                        <a href="{{ route('filament.admin.auth.login') }}"
                           class="rounded-md bg-white px-6 py-3 text-sm font-semibold text-[#2B97AA] shadow-sm hover:bg-gray-100 transition-colors">
                            Login to Admin Panel
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
