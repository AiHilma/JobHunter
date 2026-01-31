<x-app-layout>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">My Applications</h1>
            <p class="text-slate-500 mt-1">Track and manage your job hunt progress</p>
        </div>
        <a href="{{ route('jobs.search') }}" class="inline-flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 shadow-sm">
            <span>➕</span>
            <span>Find New Jobs</span>
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Stats Overview --}}
    @php
        $stats = [
            ['label' => 'Saved Jobs', 'count' => $myJobs->count(), 'icon' => '📁', 'color' => 'bg-slate-100 border-slate-200 text-slate-600'],
            ['label' => 'Pending Apply', 'count' => $myJobs->where('status', 'saved')->count(), 'icon' => '⏳', 'color' => 'bg-yellow-50 border-yellow-200 text-yellow-700'],
            ['label' => 'Applied', 'count' => $myJobs->where('status', 'applied')->count(), 'icon' => '✈️', 'color' => 'bg-sky-50 border-sky-200 text-sky-700'],
            ['label' => 'Interview', 'count' => $myJobs->where('status', 'interview')->count(), 'icon' => '🎤', 'color' => 'bg-purple-50 border-purple-200 text-purple-700'],
            ['label' => 'Rejected', 'count' => $myJobs->where('status', 'rejected')->count(), 'icon' => '❌', 'color' => 'bg-rose-50 border-rose-200 text-rose-700'],
        ];
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        @foreach($stats as $stat)
            <div class="p-4 rounded-lg shadow-sm border {{ $stat['color'] }} {{ $stat['count'] == 0 ? 'opacity-50 grayscale' : '' }} transition duration-300">
                <div class="text-2xl font-bold">{{ $stat['count'] }}</div>
                <div class="text-sm font-medium flex items-center gap-1 mt-1">
                    <span>{{ $stat['icon'] }}</span> {{ $stat['label'] }}
                </div>
            </div>
        @endforeach
    </div>

    {{-- Job List --}}
    <div class="space-y-4">
        @forelse($myJobs as $job)
            <div x-data="{ openModal: false }" class="bg-white rounded-lg shadow-sm border border-sky-100 p-6 hover:shadow-md transition duration-300">
                <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                    {{-- Left: Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-2">
                            {{-- Company Initial --}}
                            <div class="h-10 w-10 rounded-full bg-sky-100 flex items-center justify-center flex-shrink-0 border border-sky-200">
                                <span class="text-sky-600 font-bold">{{ substr($job->company_name, 0, 1) }}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-semibold text-slate-800 truncate">{{ $job->title }}</h3>
                                    {{-- Source Badge --}}
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $job->source == 'Jobicy' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $job->source ?? 'Remotive' }}
                                    </span>
                                    {{-- External Link --}}
                                    @if($job->job_url)
                                        <a href="{{ $job->job_url }}" target="_blank" class="text-slate-400 hover:text-sky-600 transition" title="Apply on Company Website">
                                            ↗️
                                        </a>
                                    @endif
                                </div>
                                <p class="text-slate-500 text-sm">{{ $job->company_name }} • {{ $job->location ?? 'Remote' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Middle: Notes --}}
                    <div class="flex-1 min-w-0">
                        @if($job->personal_notes)
                            <p class="text-slate-600 text-sm line-clamp-2 bg-sky-50 rounded-lg p-3 border border-sky-100">
                                📝 {{ $job->personal_notes }}
                            </p>
                        @endif
                    </div>

                    {{-- Right: Status & Actions --}}
                    <div class="flex items-center gap-3 flex-shrink-0">
                        {{-- Status Badge --}}
                        @switch($job->status)
                            @case('saved')
                                <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 text-sm font-medium px-3 py-1 rounded-full border border-slate-200">
                                    💾 New
                                </span>
                                @break
                            @case('applied')
                                <span class="inline-flex items-center gap-1 bg-sky-100 text-sky-700 text-sm font-medium px-3 py-1 rounded-full border border-sky-200">
                                    🚀 Applied
                                </span>
                                @break
                            @case('interview')
                                <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-sm font-medium px-3 py-1 rounded-full border border-amber-200">
                                    🎯 Interview
                                </span>
                                @break
                            @case('offer')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-sm font-medium px-3 py-1 rounded-full border border-green-200">
                                    🎉 Offer
                                </span>
                                @break
                            @case('rejected')
                                <span class="inline-flex items-center gap-1 bg-rose-100 text-rose-700 text-sm font-medium px-3 py-1 rounded-full border border-rose-200">
                                    ❌ Rejected
                                </span>
                                @break
                        @endswitch

                        {{-- Edit Button --}}
                        <button @click="openModal = true" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-medium py-2 px-4 rounded-lg transition duration-200">
                            Edit
                        </button>

                        {{-- Delete Button --}}
                        <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Remove from list?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-rose-500 p-2 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Edit Modal --}}
                <div x-show="openModal" class="fixed inset-0 bg-slate-900/50 flex justify-center items-center z-50 p-4"
                     x-transition.opacity @click.self="openModal = false" style="display: none;">
                    
                    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden"
                         x-transition.scale>
                        
                        <div class="bg-sky-50 px-6 py-4 border-b border-sky-100 flex justify-between items-center">
                            <h3 class="font-semibold text-slate-800">Update Progress</h3>
                            <button @click="openModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                        </div>
                        
                        <form action="{{ route('jobs.update', $job->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="p-6 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                                    <select name="status" class="w-full border-slate-300 rounded-lg focus:ring-sky-500 focus:border-sky-500">
                                        <option value="saved" {{ $job->status == 'saved' ? 'selected' : '' }}>💾 New</option>
                                        <option value="applied" {{ $job->status == 'applied' ? 'selected' : '' }}>🚀 Applied</option>
                                        <option value="interview" {{ $job->status == 'interview' ? 'selected' : '' }}>🎯 Interview</option>
                                        <option value="offer" {{ $job->status == 'offer' ? 'selected' : '' }}>🎉 Offer</option>
                                        <option value="rejected" {{ $job->status == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Notes</label>
                                    <textarea name="personal_notes" rows="3" class="w-full border-slate-300 rounded-lg focus:ring-sky-500 focus:border-sky-500">{{ $job->personal_notes }}</textarea>
                                </div>
                            </div>
                            <div class="px-6 py-4 bg-slate-50 flex gap-3 justify-end border-t border-sky-100">
                                <button type="button" @click="openModal = false" class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 font-medium">Cancel</button>
                                <button type="submit" class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-medium">Save Updates</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-lg border border-sky-100">
                <div class="w-16 h-16 mx-auto mb-4 bg-sky-50 rounded-full flex items-center justify-center">
                    <span class="text-3xl">📂</span>
                </div>
                <h3 class="font-semibold text-slate-800">No jobs tracked yet</h3>
                <p class="text-slate-500 mb-6">Find jobs to start your tracking journey</p>
                <a href="{{ route('jobs.search') }}" class="inline-block px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-medium">Find Jobs</a>
            </div>
        @endforelse
    </div>
</x-app-layout>
