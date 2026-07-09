<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request, Job $job)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $request->validate([
            'cover_letter' => 'nullable|string',
        ]);

        if ($job->applications()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You have already applied for this job.');
        }

        Application::create([
            'job_id' => $job->id,
            'user_id' => $user->id,
            'cover_letter' => $request->input('cover_letter'),
        ]);

        return back()->with('success', 'Application submitted successfully.');
    }

    public function updateStatus(Application $application, string $status)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        abort_unless($user->isEmployer() || $user->isAdmin(), 403);
        $application->update(['status' => $status]);

        return back()->with('success', 'Application status updated.');
    }
}
