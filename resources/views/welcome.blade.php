<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'JobHunter') }} - Track Your Remote Job Applications</title>
        <meta name="description" content="JobHunter - Your personal remote job tracker. Search and save remote jobs from Remotive.io, track application progress, and organize your job hunt.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="antialiased bg-sky-50 text-slate-600">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation Bar (Dark Navy - Premium) -->
            <nav class="bg-slate-900 border-b border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <!-- Logo -->
                        <div class="flex items-center">
                            <a href="/" class="flex items-center gap-3">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto rounded-lg">
                                <img src="{{ asset('images/logo-text.png') }}" alt="JobHunter" class="h-8 w-auto mt-1">
                            </a>
                        </div>

                        <!-- Right Side Links -->
                        @if (Route::has('login'))
                            <div class="flex items-center gap-4">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="text-slate-300 hover:text-white font-medium transition duration-200">
                                        Go to Dashboard
                                    </a>
                                    <a href="{{ route('jobs.search') }}" class="bg-transparent border border-white text-white font-medium py-2 px-4 rounded-lg hover:bg-white hover:text-slate-900 transition duration-200">
                                        Find Jobs
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="text-slate-300 hover:text-white font-medium transition duration-200">
                                        Log in
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="bg-sky-500 hover:bg-sky-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 border border-sky-500 hover:border-sky-600 shadow-sm">
                                            Get Started
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="flex-1 bg-gradient-to-br from-sky-50 via-white to-sky-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                    <div class="text-center">
                        <!-- Badge -->
                        <div class="inline-flex items-center gap-2 bg-sky-100 text-sky-700 px-4 py-2 rounded-full mb-8 shadow-sm border border-sky-200">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-sm font-medium">Powered by Multiple Remote Job APIs</span>
                        </div>

                        <!-- Headline -->
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-800 mb-6 leading-tight">
                            Track Your Remote Job
                            <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-500 to-indigo-600">Applications</span>
                        </h1>

                        <!-- Subheadline -->
                        <p class="text-xl text-slate-600 max-w-2xl mx-auto mb-12 leading-relaxed">
                            Search thousands of remote jobs, save your favorites, and track your application progress — all in one clean dashboard.
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
                            @auth
                                <a href="{{ route('jobs.search') }}" class="w-full sm:w-auto bg-sky-500 hover:bg-sky-600 text-white font-semibold py-4 px-8 rounded-lg transition duration-200 shadow-lg shadow-sky-200 text-lg">
                                    🔍 Search Jobs Now
                                </a>
                                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto bg-white hover:bg-sky-50 text-slate-700 font-semibold py-4 px-8 rounded-lg transition duration-200 border border-slate-200 hover:border-sky-300 text-lg">
                                    📋 View Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="w-full sm:w-auto bg-sky-500 hover:bg-sky-600 text-white font-semibold py-4 px-8 rounded-lg transition duration-200 shadow-lg shadow-sky-200 text-lg">
                                    🚀 Start Tracking Free
                                </a>
                                <a href="{{ route('login') }}" class="w-full sm:w-auto bg-white hover:bg-sky-50 text-slate-700 font-semibold py-4 px-8 rounded-lg transition duration-200 border border-slate-200 hover:border-sky-300 text-lg">
                                    Already have an account?
                                </a>
                            @endauth
                        </div>

                        <!-- Features Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                            <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-6 text-left hover:shadow-md hover:border-sky-200 transition duration-300 group">
                                <div class="w-12 h-12 bg-sky-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-sky-100 transition duration-300">
                                    <span class="text-2xl">🔍</span>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-800 mb-2">Search Remote Jobs</h3>
                                <p class="text-slate-600">Browse thousands of remote positions from top companies worldwide.</p>
                            </div>

                            <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-6 text-left hover:shadow-md hover:border-sky-200 transition duration-300 group">
                                <div class="w-12 h-12 bg-sky-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-amber-100 transition duration-300">
                                    <span class="text-2xl">📊</span>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-800 mb-2">Track Progress</h3>
                                <p class="text-slate-600">Monitor your applications from applied to offer with status tracking.</p>
                            </div>

                            <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-6 text-left hover:shadow-md hover:border-sky-200 transition duration-300 group">
                                <div class="w-12 h-12 bg-sky-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-green-100 transition duration-300">
                                    <span class="text-2xl">📝</span>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-800 mb-2">Personal Notes</h3>
                                <p class="text-slate-600">Add private notes for each application to stay organized.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer (Light Grey #EDF2F7) -->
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
