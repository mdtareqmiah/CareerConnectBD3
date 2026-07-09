@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3">Explore opportunities</h2>
        <p class="text-muted">Discover jobs tailored to your next career move.</p>
    </div>
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search jobs" value="{{ request('search') }}">
        <button class="btn btn-primary">Search</button>
    </form>
</div>

<div class="row g-4">
    @forelse($jobs as $job)
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title">{{ $job->title }}</h5>
                            <p class="text-muted mb-2">{{ $job->company->name }}</p>
                        </div>
                        @auth
                            <form method="POST" action="{{ route('jobs.bookmark', $job) }}">
                                @csrf
                                <button class="btn btn-outline-secondary btn-sm">Bookmark</button>
                            </form>
                        @endauth
                    </div>
                    <p class="small text-muted">{{ $job->location }} · {{ $job->type }}</p>
                    <p class="card-text">{{ Str::limit($job->description, 140) }}</p>
                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary btn-sm">View details</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">No jobs posted yet.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $jobs->links() }}
</div>
@endsection
