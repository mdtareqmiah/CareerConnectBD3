<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $company = $user->company()->first();

        if ($company) {
            return redirect()->route('jobs.create');
        }

        return view('companies.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $user->company()->create($validated);

        return redirect()->route('dashboard.employer')->with('success', 'Company profile created successfully.');
    }

    public function edit(Company $company)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        abort_unless($user->id === $company->user_id, 403);

        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        abort_unless($user->id === $company->user_id, 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $company->update($validated);

        return redirect()->route('dashboard.employer')->with('success', 'Company profile updated.');
    }
}
