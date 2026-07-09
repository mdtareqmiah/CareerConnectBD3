@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h4">Administrator dashboard</h2>
                <p class="text-muted">Monitor users, companies and recruitment activity.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="h5">Users</h3>
                <ul class="list-group list-group-flush">
                    @foreach($users as $user)
                        <li class="list-group-item px-0">{{ $user->name }} · {{ $user->role }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="h5">Companies</h3>
                <ul class="list-group list-group-flush">
                    @foreach($companies as $company)
                        <li class="list-group-item px-0">{{ $company->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="h5">Applications</h3>
                <ul class="list-group list-group-flush">
                    @foreach($applications as $application)
                        <li class="list-group-item px-0">{{ $application->job->title ?? 'N/A' }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
