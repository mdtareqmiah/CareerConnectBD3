@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">Build your resume</h2>
                <form method="POST" action="{{ route('resume.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Headline</label>
                            <input type="text" name="headline" class="form-control" value="{{ $resume->headline }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ $resume->location }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $resume->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $resume->email }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Summary</label>
                            <textarea name="summary" rows="4" class="form-control">{{ $resume->summary }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Experience</label>
                            <textarea name="experience" rows="4" class="form-control">{{ $resume->experience }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Education</label>
                            <textarea name="education" rows="3" class="form-control">{{ $resume->education }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Certifications</label>
                            <textarea name="certifications" rows="3" class="form-control">{{ $resume->certifications }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Skills</label>
                            <textarea name="skills" rows="3" class="form-control">{{ $resume->skills }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Portfolio / LinkedIn</label>
                            <input type="url" name="portfolio_url" class="form-control" value="{{ $resume->portfolio_url }}">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3">Save resume</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
