<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Company;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'jobs' => Job::latest()->take(6)->get(),
            'companies' => Company::latest()->take(6)->get(),
        ]);
    }

    public function jobsJson(Request $request)
    {
        $q = $request->query('q');

        $query = Job::with('company')->latest();

        if ($q) {
            $query->where('title', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%");
        }

        return response()->json($query->take(10)->get());
    }
}
