<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResumeController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $resume = $user->resume()->firstOrCreate([], ['headline' => 'CareerConnect BD Resume']);

        return view('resume.edit', compact('resume'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $resume = $user->resume()->firstOrCreate([], ['headline' => 'CareerConnect BD Resume']);

        $validated = $request->validate([
            'headline' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'experience' => 'nullable|string',
            'skills' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'education' => 'nullable|string',
            'certifications' => 'nullable|string',
            'portfolio_url' => 'nullable|url|max:255',
        ]);

        $resume->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Resume updated successfully.']);
        }

        return redirect()->route('dashboard.jobseeker')->with('success', 'Resume updated successfully.');
    }
}
