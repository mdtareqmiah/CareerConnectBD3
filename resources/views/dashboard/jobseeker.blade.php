@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <h2 class="h4">Job seeker dashboard</h2>
                <p class="text-muted">Track your progress and keep your profile relevant.</p>
                <a href="{{ route('resume.edit') }}" class="btn btn-primary">Edit resume</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="h5">Applications</h3>
                <ul class="list-group list-group-flush">
                    @forelse($applications as $application)
                        <li class="list-group-item px-0">
                            <strong>{{ $application->job->title }}</strong>
                            <span class="badge bg-info text-dark ms-2">{{ $application->status }}</span>
                        </li>
                    @empty
                        <li class="list-group-item px-0">You have not applied for any jobs yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="h5">Saved jobs</h3>
                <ul class="list-group list-group-flush">
                    @forelse($bookmarks as $bookmark)
                        <li class="list-group-item px-0">
                            <a href="{{ route('jobs.show', $bookmark->job) }}">{{ $bookmark->job->title }}</a>
                        </li>
                    @empty
                        <li class="list-group-item px-0">No saved jobs yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
