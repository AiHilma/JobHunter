<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'JobHunter') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="antialiased bg-sky-50 text-slate-600">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation Bar (Dark Navy) -->
            <nav x-data="{ open: false, userMenu: false }" class="bg-slate-900 sticky top-0 z-50 shadow-md">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <!-- Left Side: Logo -->
                        <div class="flex items-center">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto rounded-lg">
                                <img src="{{ asset('images/logo-text.png') }}" alt="JobHunter" class="h-8 w-auto mt-1">
                            </a>
                        </div>

                        <!-- Right Side: Navigation Links -->
                        <div class="hidden sm:flex sm:items-center sm:gap-4">
                            <!-- My Dashboard Link -->
                            <a href="{{ route('dashboard') }}" 
                               class="px-4 py-2 rounded-lg text-sm font-medium transition duration-200 border {{ request()->routeIs('dashboard') ? 'border-white text-white' : 'border-transparent text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                📋 My Dashboard
                            </a>

                            <!-- Find Jobs Link -->
                            <a href="{{ route('jobs.search') }}" 
                               class="px-4 py-2 rounded-lg text-sm font-medium transition duration-200 border {{ request()->routeIs('jobs.*') ? 'border-white text-white' : 'border-transparent text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                🔍 Find Jobs
                            </a>

                            <!-- User Dropdown -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition duration-200">
                                    <div class="h-8 w-8 bg-slate-700 rounded-full flex items-center justify-center border border-slate-600">
                                        <span class="text-white text-sm font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    </div>
                                    <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="open" @click.away="open = false" x-transition
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 border border-slate-200">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-sky-600">
                                        ⚙️ Profile Settings
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            🚪 Log Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Menu Button -->
                        <div class="flex items-center sm:hidden">
                            <button @click="open = !open" class="text-slate-300 hover:text-white p-2">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden bg-slate-800 border-t border-slate-700">
                    <div class="px-4 py-3 space-y-2">
                        <a href="{{ route('dashboard') }}" 
                           class="block px-4 py-2 rounded-lg transition duration-200 border {{ request()->routeIs('dashboard') ? 'border-white text-white bg-slate-800' : 'border-transparent text-slate-300 hover:text-white hover:bg-slate-700' }}">
                            📋 My Dashboard
                        </a>
                        <a href="{{ route('jobs.search') }}" 
                           class="block px-4 py-2 rounded-lg text-center transition duration-200 border {{ request()->routeIs('jobs.*') ? 'border-white text-white bg-slate-800' : 'border-transparent text-slate-300 hover:text-white hover:bg-slate-700' }}">
                            🔍 Find Jobs
                        </a>
                    </div>
                    <div class="border-t border-slate-700 px-4 py-3">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="h-10 w-10 bg-slate-700 rounded-full flex items-center justify-center border border-slate-600">
                                <span class="text-white font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <div class="text-white font-medium">{{ Auth::user()->name }}</div>
                                <div class="text-slate-400 text-sm">{{ Auth::user()->email }}</div>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-slate-300 hover:text-white hover:bg-slate-700">
                            ⚙️ Profile Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-red-400 hover:bg-slate-700 hover:text-red-300">
                                🚪 Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    {{ $slot }}
                </div>
            </main>

            <!-- Footer (Light Grey #EDF2F7) -->
            <footer class="bg-[#EDF2F7] py-8 border-t border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <p class="text-slate-500 text-sm font-medium">
                        © {{ date('Y') }} JobHunter. All rights reserved. | Data powered by Remotive & Jobicy
                    </p>
                    <div class="mt-3 flex justify-center space-x-6 text-sm">
                        <a href="#" class="text-slate-400 hover:text-slate-600 transition duration-200">Privacy Policy</a>
                        <span class="text-slate-300">•</span>
                        <a href="#" class="text-slate-400 hover:text-slate-600 transition duration-200">Terms of Service</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
