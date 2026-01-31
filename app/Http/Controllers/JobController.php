<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class JobController extends Controller
{
    // 1. SEARCH JOBS (API Consumption)
    // 1. SEARCH JOBS (Multi-API)
    public function search(Request $request)
    {
        $keyword = $request->input('search', 'developer');
        
        // 1. Fetch Remotive API (Blue Source)
        $remotiveResponse = Http::get("https://remotive.com/api/remote-jobs?search={$keyword}");
        $remotiveJobs = collect($remotiveResponse->json()['jobs'] ?? [])->take(15)->map(function ($job) {
            return [
                'id' => (string)$job['id'],
                'title' => $job['title'],
                'company_name' => $job['company_name'],
                'company_logo' => $job['company_logo'] ?? null,
                'location' => $job['candidate_required_location'],
                'url' => $job['url'],
                'source' => 'Remotive',
                'badge_class' => 'bg-blue-100 text-blue-700 border border-blue-200'
            ];
        });

        // 2. Fetch Jobicy API (Green Source)
        // Try searching by tag first, otherwise fallback to recent
        $jobicyResponse = Http::get("https://jobicy.com/api/v2/remote-jobs?count=15&tag={$keyword}");
        if (empty($jobicyResponse->json()['jobs'])) {
             $jobicyResponse = Http::get("https://jobicy.com/api/v2/remote-jobs?count=15");
        }
        
        $jobicyJobs = collect($jobicyResponse->json()['jobs'] ?? [])->map(function ($job) {
            return [
                'id' => (string)$job['id'],
                'title' => $job['jobTitle'],
                'company_name' => $job['companyName'],
                'company_logo' => $job['companyLogo'] ?? null,
                'location' => $job['jobGeo'] ?? 'Remote',
                'url' => $job['url'],
                'source' => 'Jobicy',
                'badge_class' => 'bg-green-100 text-green-700 border border-green-200'
            ];
        });

        // 3. Merge Results
        $apiJobs = $remotiveJobs->merge($jobicyJobs);

        // Get IDs of jobs already tracked by this user
        $trackedJobIds = JobApplication::where('user_id', Auth::id())
                        ->pluck('remote_id')
                        ->toArray();

        return view('jobs.search', compact('apiJobs', 'keyword', 'trackedJobIds'));
    }

    // 2. MY DASHBOARD (Read Local)
    public function index()
    {
        // CRITICAL: Data Isolation (Only fetch current user's data)
        $myJobs = JobApplication::where('user_id', Auth::id())
                    ->latest()
                    ->get();
                    
        return view('jobs.index', compact('myJobs'));
    }

    // 3. SAVE JOB (Create)
    public function store(Request $request)
    {
        JobApplication::create([
            'user_id' => Auth::id(),
            'remote_id' => $request->remote_id,
            'title' => $request->title,
            'company_name' => $request->company_name,
            'location' => $request->location,
            'location' => $request->location,
            'job_url' => $request->job_url, // Save the external URL
            'source' => $request->source ?? 'Remotive', // Save Source (default to Remotive)
            'status' => 'saved' // Default status is now 'saved'
        ]);

        return redirect()->route('dashboard')->with('success', 'Job saved successfully!');
    }

    // 4. UPDATE STATUS & NOTES (Update)
    public function update(Request $request, $id)
    {
        $job = JobApplication::where('user_id', Auth::id())->findOrFail($id);
        
        $job->update([
            'status' => $request->status,
            'personal_notes' => $request->personal_notes
        ]);

        return back()->with('success', 'Progress updated!');
    }

    // 5. DELETE JOB (Delete)
    public function destroy($id)
    {
        $job = JobApplication::where('user_id', Auth::id())->findOrFail($id);
        $job->delete();

        return back()->with('success', 'Job removed from list.');
    }
}
