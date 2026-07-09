@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">Edit opportunity</h2>
                <form method="POST" action="{{ route('jobs.update', $job) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Job title</label>
                            <input type="text" name="title" class="form-control" value="{{ $job->title }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ $job->location }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Job type</label>
                            <input type="text" name="type" class="form-control" value="{{ $job->type }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salary</label>
                            <input type="text" name="salary" class="form-control" value="{{ $job->salary }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="5" class="form-control" required>{{ $job->description }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Requirements</label>
                            <textarea name="requirements" rows="4" class="form-control">{{ $job->requirements }}</textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4">Update job</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
