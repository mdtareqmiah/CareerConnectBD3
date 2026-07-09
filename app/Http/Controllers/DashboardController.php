<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Bookmark;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        if ($user->isAdmin()) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->isEmployer()) {
            return redirect()->route('dashboard.employer');
        }

        return redirect()->route('dashboard.jobseeker');
    }

    public function jobSeeker()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $resume = $user->resume()->firstOrCreate([], ['headline' => 'New resume']);

        return view('dashboard.jobseeker', [
            'resume' => $resume,
            'applications' => Application::where('user_id', $user->id)->with('job.company')->latest()->get(),
            'bookmarks' => Bookmark::where('user_id', $user->id)->with('job.company')->latest()->get(),
        ]);
    }

    public function employer()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $company = $user->company()->first();
        $jobs = Job::whereHas('company', fn ($query) => $query->where('user_id', $user->id))->with('company')->latest()->get();

        return view('dashboard.employer', [
            'company' => $company,
            'jobs' => $jobs,
        ]);
    }

    public function admin()
    {
        return view('dashboard.admin', [
            'users' => \App\Models\User::latest()->take(10)->get(),
            'companies' => Company::latest()->take(10)->get(),
            'jobs' => Job::latest()->take(10)->get(),
            'applications' => Application::latest()->take(10)->get(),
        ]);
    }
}
