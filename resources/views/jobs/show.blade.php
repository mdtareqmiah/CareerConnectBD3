@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h3">{{ $job->title }}</h2>
                <p class="text-muted mb-3">{{ $job->company->name }} · {{ $job->location }}</p>
                <div class="mb-3">
                    <span class="badge bg-primary">{{ $job->type }}</span>
                    <span class="badge bg-secondary">{{ $job->salary ?? 'Salary negotiable' }}</span>
                </div>
                <h5>Job description</h5>
                <p>{{ $job->description }}</p>
                <h5>Requirements</h5>
                <p>{{ $job->requirements }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5>Apply now</h5>
                @auth
                    @if(Auth::user()->isJobSeeker())
                        <form method="POST" action="{{ route('applications.store', $job) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Cover letter</label>
                                <textarea name="cover_letter" class="form-control" rows="4"></textarea>
                            </div>
                            <button class="btn btn-primary w-100">Submit application</button>
                        </form>
                    @else
                        <p class="text-muted">Only job seekers can apply for roles.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Login to apply</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
