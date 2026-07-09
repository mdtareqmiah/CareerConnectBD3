<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index()
    {
        $query = Job::with('company')->latest();

        if (request('search')) {
            $query->where('title', 'like', '%'.request('search').'%')
                ->orWhere('description', 'like', '%'.request('search').'%');
        }

        return view('jobs.index', ['jobs' => $query->paginate(8)]);
    }

    public function show(Job $job)
    {
        return view('jobs.show', ['job' => $job->load('company')]);
    }

    public function create()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $company = $user->company()->first();
        abort_if(! $company, 403, 'Create a company profile before posting jobs.');

        return view('jobs.create', compact('company'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $company = $user->company()->firstOrFail();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
        ]);

        $company->jobs()->create($validated);

        return redirect()->route('dashboard.employer')->with('success', 'Job posted successfully.');
    }

    public function edit(Job $job)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        abort_unless($user->id === $job->company->user_id, 403);

        return view('jobs.edit', ['job' => $job]);
    }

    public function update(Request $request, Job $job)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        abort_unless($user->id === $job->company->user_id, 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
        ]);

        $job->update($validated);

        return redirect()->route('dashboard.employer')->with('success', 'Job updated successfully.');
    }

    public function destroy(Job $job)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        abort_unless($user->id === $job->company->user_id, 403);

        $job->delete();

        return back()->with('success', 'Job removed.');
    }

    public function bookmark(Job $job)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $existing = Bookmark::where('job_id', $job->id)->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Bookmark removed.');
        }

        Bookmark::create([
            'job_id' => $job->id,
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Job bookmarked.');
    }
}
