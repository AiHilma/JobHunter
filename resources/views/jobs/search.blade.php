<x-app-layout>
    {{-- Back Link --}}
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-sky-600 transition duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span class="font-medium">Back to Dashboard</span>
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Hero Section (Gradient Sky) --}}
    <div class="bg-gradient-to-r from-sky-100 to-white rounded-xl shadow-sm border border-sky-100 p-8 mb-8">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">Find Your Next Remote Job</h1>
        <p class="text-slate-600 mb-8 max-w-2xl">Browse thousands of remote opportunities from top companies worldwide and track your applications in one place.</p>
        
        {{-- Search Bar --}}
        <form action="{{ route('jobs.search') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400">
                    🔍
                </span>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $keyword ?? '' }}"
                    placeholder="Search jobs (e.g., Laravel, React, Marketing...)" 
                    class="w-full pl-12 pr-4 py-3 bg-white border border-sky-200 rounded-lg text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition duration-200 shadow-sm"
                >
            </div>
            <button type="submit" class="bg-sky-500 hover:bg-sky-600 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 shadow-sm">
                Search Jobs
            </button>
        </form>
    </div>

    {{-- Search Results Info --}}
    @if(isset($keyword))
        <div class="mb-6 flex items-center justify-between">
            <p class="text-slate-600">
                Showing results for: <span class="font-semibold text-slate-900">"{{ $keyword }}"</span>
            </p>
            <p class="text-slate-500 text-sm">{{ count($apiJobs ?? []) }} jobs found</p>
        </div>
    @endif

    {{-- Job Grid Layout --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($apiJobs ?? [] as $job)
            <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-6 hover:shadow-md hover:border-sky-200 transition duration-300 flex flex-col h-full group">
                {{-- Company Logo & Title --}}
                <div class="flex items-start gap-4 mb-4">
                    {{-- Company Logo --}}
                    @if($job['company_logo'] ?? null)
                        <div class="h-14 w-14 rounded-full overflow-hidden bg-white p-1 flex-shrink-0 border border-sky-100">
                            <img src="{{ $job['company_logo'] }}" alt="{{ $job['company_name'] }}" class="h-full w-full object-contain" onerror="this.parentElement.innerHTML='<div class=\'h-full w-full bg-sky-100 rounded-full flex items-center justify-center\'><span class=\'text-sky-600 font-bold text-lg\'>{{ substr($job['company_name'] ?? 'J', 0, 1) }}</span></div>'">
                        </div>
                    @else
                        <div class="h-14 w-14 bg-sky-100 rounded-full flex items-center justify-center flex-shrink-0 border border-sky-200">
                            <span class="text-sky-600 font-bold text-xl">{{ substr($job['company_name'] ?? 'J', 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <div class="min-w-0 flex-1">
                        {{-- Job Title --}}
                        <h3 class="font-bold text-slate-800 line-clamp-2 leading-tight group-hover:text-sky-600 transition duration-200">
                            {{ $job['title'] ?? 'Untitled Job' }}
                        </h3>
                        {{-- Company Name --}}
                        <p class="text-slate-500 text-sm mt-1 truncate">
                            {{ $job['company_name'] ?? 'Unknown Company' }}
                        </p>
                    </div>
                </div>

                {{-- Job Details (Pills) --}}
                <div class="flex flex-wrap gap-2 mb-4">
                    {{-- Source Badge --}}
                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full {{ $job['badge_class'] ?? 'bg-gray-100' }}">
                        {{ $job['source'] ?? 'API' }}
                    </span>
                    <span class="inline-flex items-center gap-1 bg-sky-50 text-sky-700 text-xs font-medium px-2.5 py-1 rounded-full border border-sky-100">
                        📍 {{ $job['candidate_required_location'] ?? 'Remote' }}
                    </span>
                    @if($job['job_type'] ?? null)
                        <span class="inline-block bg-slate-100 text-slate-600 text-xs font-medium px-2.5 py-1 rounded-full border border-slate-200">
                            {{ ucfirst(str_replace('_', ' ', $job['job_type'])) }}
                        </span>
                    @endif
                    @if($job['category'] ?? null)
                        <span class="inline-block bg-slate-100 text-slate-600 text-xs font-medium px-2.5 py-1 rounded-full border border-slate-200">
                            {{ $job['category'] }}
                        </span>
                    @endif
                </div>

                {{-- Salary (if available) --}}
                @if($job['salary'] ?? null)
                    <p class="text-green-600 text-sm font-medium mb-4">
                        💰 {{ $job['salary'] }}
                    </p>
                @endif

                {{-- Spacer --}}
                <div class="flex-1"></div>

                {{-- Publication Date --}}
                @if($job['publication_date'] ?? null)
                    <p class="text-xs text-slate-400 mb-4 text-right">
                        Posted {{ \Carbon\Carbon::parse($job['publication_date'])->diffForHumans() }}
                    </p>
                @endif

                {{-- Action Buttons --}}
                <div class="flex gap-3">
                    <a href="{{ $job['url'] ?? '#' }}" target="_blank" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 hover:text-sky-600 hover:border-sky-300 rounded-lg font-medium text-sm transition duration-200">
                        Details
                    </a>

                    @php
                        // Check if job is already tracked
                        $isTracked = in_array($job['id'] ?? '', $trackedJobIds ?? []);
                    @endphp

                    @if($isTracked)
                        <button disabled class="flex-1 bg-slate-100 text-slate-400 font-medium py-2.5 px-4 rounded-lg cursor-not-allowed border border-slate-200">
                            Already Saved ✓
                        </button>
                    @else
                        <form action="{{ route('jobs.store') }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="remote_id" value="{{ $job['id'] ?? '' }}">
                            <input type="hidden" name="title" value="{{ $job['title'] ?? '' }}">
                            <input type="hidden" name="company_name" value="{{ $job['company_name'] ?? '' }}">
                            <input type="hidden" name="location" value="{{ $job['candidate_required_location'] ?? 'Remote' }}">
                            <input type="hidden" name="job_url" value="{{ $job['url'] ?? '' }}">
                            <input type="hidden" name="source" value="{{ $job['source'] ?? 'Remotive' }}">
                            
                            <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-medium py-2.5 px-4 rounded-lg transition duration-200 shadow-sm">
                                ⭐ Track Job
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-sky-50 rounded-full flex items-center justify-center">
                    <span class="text-4xl">🔍</span>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">No jobs found</h3>
                <p class="text-slate-500">Try adjusting your search terms</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
