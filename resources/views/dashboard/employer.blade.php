@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <h2 class="h4">Employer dashboard</h2>
                <p class="text-muted">Manage your company profile and recruit better.</p>
                @if($company)
                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-outline-primary">Edit company profile</a>
                @else
                    <a href="{{ route('companies.create') }}" class="btn btn-primary">Create company profile</a>
                @endif
                <a href="{{ route('jobs.create') }}" class="btn btn-outline-secondary ms-2">Post a job</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="h5">Your jobs</h3>
                <ul class="list-group list-group-flush">
                    @forelse($jobs as $job)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $job->title }}</strong>
                                <div class="small text-muted">{{ $job->location }} · {{ $job->type }}</div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('jobs.edit', $job) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('jobs.destroy', $job) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item px-0">You have not posted any jobs yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
