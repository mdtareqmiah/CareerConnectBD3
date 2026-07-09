@extends('layouts.app')

@section('content')

{{-- ===========================
    HERO SECTION
============================ --}}

<section class="hero-section position-relative overflow-hidden">

    <div class="hero-overlay"></div>

    <div class="container position-relative">

        <div class="row align-items-center min-vh-100">

            {{-- LEFT CONTENT --}}

            <div class="col-lg-7 text-white">

                <span class="badge bg-warning text-dark px-3 py-2 mb-4 rounded-pill shadow">

                    #1 AI Powered Recruitment Platform in Bangladesh

                </span>

                <h1 class="display-2 fw-bold mb-4">

                    Find Your Dream Job

                    <span class="text-warning">

                        Faster

                    </span>

                </h1>

                <p class="lead opacity-90 mb-5">

                    CareerConnect BD connects talented job seekers with

                    trusted companies using AI-powered recommendations,

                    smart resume building and modern recruitment technology.

                </p>

                <div class="d-flex flex-wrap gap-3 mb-5">

                    <a href="{{ route('jobs.index') }}"
                       class="btn btn-warning btn-lg px-5 py-3 rounded-pill shadow">

                        <i class="bi bi-search me-2"></i>

                        Explore Jobs

                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">

                        Join Free

                    </a>

                    @auth
                        <a href="{{ route('resume.edit') }}"
                           class="btn btn-success btn-lg px-5 py-3 rounded-pill">
                            Create / Edit Resume
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn btn-success btn-lg px-5 py-3 rounded-pill">
                            Create / Edit Resume
                        </a>
                    @endauth

                </div>

                {{-- QUICK STATS --}}

                <div class="row g-4 mt-3">

                    <div class="col-4">

                        <div class="glass-card p-3 rounded-4 text-center">

                            <h2 class="fw-bold counter"

                                data-count="15000">

                                0

                            </h2>

                            <small>

                                Jobs

                            </small>

                        </div>

                    </div>

                    <div class="col-4">

                        <div class="glass-card p-3 rounded-4 text-center">

                            <h2 class="fw-bold counter"

                                data-count="2500">

                                0

                            </h2>

                            <small>

                                Companies

                            </small>

                        </div>

                    </div>

                    <div class="col-4">

                        <div class="glass-card p-3 rounded-4 text-center">

                            <h2 class="fw-bold counter"

                                data-count="50000">

                                0

                            </h2>

                            <small>

                                Candidates

                            </small>

                        </div>

                    </div>

                </div>

            </div>

            {{-- RIGHT CONTENT --}}

            <div class="col-lg-5 d-none d-lg-block">

                <div class="position-relative">

                    <img

                        src="{{ asset('images/hero-job.png') }}"

                        class="img-fluid hero-image"

                        alt="Career"

                    >

                    {{-- FLOATING CARD 1 --}}

                    <div class="floating-card card border-0 shadow-lg">

                        <div class="card-body">

                            <div class="d-flex align-items-center">

                                <div class="bg-success rounded-circle p-3 me-3">

                                    <i class="bi bi-check-lg text-white"></i>

                                </div>

                                <div>

                                    <strong>

                                        Resume Approved

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        AI Score : 98%

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- FLOATING CARD 2 --}}

                    <div class="floating-card-2 card border-0 shadow-lg">

                        <div class="card-body">

                            <div class="d-flex align-items-center">

                                <div class="bg-primary rounded-circle p-3 me-3">

                                    <i class="bi bi-briefcase text-white"></i>

                                </div>

                                <div>

                                    <strong>

                                        New Jobs

                                    </strong>

                                    <br>

                                    <small>

                                        350+ Today

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- ===========================
    SEARCH SECTION
============================ --}}

<section class="search-section">

    <div class="container">

        <div class="search-box shadow-lg">

            <div class="row g-3">

                <div class="col-lg-4">

                    <input

                        id="home-search"

                        type="text"

                        class="form-control form-control-lg"

                        placeholder="Job title, keyword..."

                    >

                </div>

                <div class="col-lg-3">

                    <select class="form-select form-select-lg">

                        <option>

                            Select Category

                        </option>

                        <option>

                            IT & Software

                        </option>

                        <option>

                            Marketing

                        </option>

                        <option>

                            Accounting

                        </option>

                        <option>

                            Healthcare

                        </option>

                    </select>

                </div>

                <div class="col-lg-3">

                    <input

                        class="form-control form-control-lg"

                        placeholder="Location"

                    >

                </div>

                <div class="col-lg-2 d-grid">

                    <button

                        id="home-search-btn"

                        class="btn btn-primary btn-lg"

                    >

                        Search

                    </button>

                </div>

            </div>

            <div

                id="home-search-results"

                class="list-group mt-3">

            </div>

        </div>

    </div>

</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How it works</h2>
            <p class="text-muted">Three simple steps to grow your career or hire the right talent.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="feature-card">
                    <i class="bi bi-person-plus feature-icon"></i>
                    <h4>Create your profile</h4>
                    <p>Register as a job seeker or employer and unlock your dashboard instantly.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="feature-card">
                    <i class="bi bi-file-earmark-text feature-icon"></i>
                    <h4>Build your resume</h4>
                    <p>Add your experience, skills, and education to stand out to employers.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="feature-card">
                    <i class="bi bi-briefcase feature-icon"></i>
                    <h4>Apply or hire</h4>
                    <p>Browse opportunities, manage applications, and connect faster.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===========================
    POPULAR CATEGORIES
============================ --}}

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                Popular Categories

            </h2>

            <p class="text-muted">

                Explore jobs from different industries.

            </p>

        </div>

        <div class="row g-4">

                        {{-- CATEGORY 1 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-primary">

                        <i class="bi bi-laptop"></i>

                    </div>

                    <h4 class="mt-4">

                        IT & Software

                    </h4>

                    <p class="text-muted">

                        Web, Mobile, AI & Software Jobs

                    </p>

                    <span class="badge bg-light text-dark">

                        325 Jobs

                    </span>

                </div>

            </div>

            {{-- CATEGORY 2 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-success">

                        <i class="bi bi-graph-up-arrow"></i>

                    </div>

                    <h4 class="mt-4">

                        Marketing

                    </h4>

                    <p class="text-muted">

                        Sales & Digital Marketing

                    </p>

                    <span class="badge bg-light text-dark">

                        210 Jobs

                    </span>

                </div>

            </div>

            {{-- CATEGORY 3 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-warning">

                        <i class="bi bi-cash-stack"></i>

                    </div>

                    <h4 class="mt-4">

                        Finance

                    </h4>

                    <p class="text-muted">

                        Banking & Accounting

                    </p>

                    <span class="badge bg-light text-dark">

                        180 Jobs

                    </span>

                </div>

            </div>

            {{-- CATEGORY 4 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-danger">

                        <i class="bi bi-heart-pulse"></i>

                    </div>

                    <h4 class="mt-4">

                        Healthcare

                    </h4>

                    <p class="text-muted">

                        Medical & Hospital Jobs

                    </p>

                    <span class="badge bg-light text-dark">

                        145 Jobs

                    </span>

                </div>

            </div>

            {{-- CATEGORY 5 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-info">

                        <i class="bi bi-brush"></i>

                    </div>

                    <h4 class="mt-4">

                        Design

                    </h4>

                    <p class="text-muted">

                        UI/UX & Graphic Design

                    </p>

                    <span class="badge bg-light text-dark">

                        120 Jobs

                    </span>

                </div>

            </div>

            {{-- CATEGORY 6 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-secondary">

                        <i class="bi bi-building"></i>

                    </div>

                    <h4 class="mt-4">

                        Engineering

                    </h4>

                    <p class="text-muted">

                        Civil & Mechanical

                    </p>

                    <span class="badge bg-light text-dark">

                        250 Jobs

                    </span>

                </div>

            </div>

            {{-- CATEGORY 7 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-dark">

                        <i class="bi bi-house"></i>

                    </div>

                    <h4 class="mt-4">

                        Remote Jobs

                    </h4>

                    <p class="text-muted">

                        Work From Home

                    </p>

                    <span class="badge bg-light text-dark">

                        410 Jobs

                    </span>

                </div>

            </div>

            {{-- CATEGORY 8 --}}

            <div class="col-lg-3 col-md-6">

                <div class="category-card text-center p-4">

                    <div class="category-icon bg-primary">

                        <i class="bi bi-bank"></i>

                    </div>

                    <h4 class="mt-4">

                        Government

                    </h4>

                    <p class="text-muted">

                        Public Sector Jobs

                    </p>

                    <span class="badge bg-light text-dark">

                        95 Jobs

                    </span>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- ==========================
     WHY CHOOSE US
=========================== --}}

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                Why Choose CareerConnect BD?

            </h2>

            <p class="text-muted">

                Everything you need to build your career.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="feature-card">

                    <i class="bi bi-stars feature-icon"></i>

                    <h4>

                        AI Job Matching

                    </h4>

                    <p>

                        Get personalized job recommendations based on your profile.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="feature-card">

                    <i class="bi bi-file-earmark-person feature-icon"></i>

                    <h4>

                        Smart Resume Builder

                    </h4>

                    <p>

                        Create an ATS-friendly professional resume in minutes.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="feature-card">

                    <i class="bi bi-lightning-charge feature-icon"></i>

                    <h4>

                        One Click Apply

                    </h4>

                    <p>

                        Apply to jobs instantly with your profile.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- ==========================
      FEATURED JOBS
=========================== --}}

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Featured Jobs

</h2>

<p class="text-muted">

Latest opportunities from trusted employers

</p>

</div>

<div class="row g-4">

@forelse($jobs as $job)

<div class="col-lg-4">

<div class="job-card">

<div class="d-flex justify-content-between">

<span class="badge bg-primary">

{{ $job->type }}

</span>

<span>

<i class="bi bi-bookmark"></i>

</span>

</div>

<h4 class="mt-4">

{{ $job->title }}

</h4>

<p class="text-muted">

{{ $job->company->name ?? 'CareerConnect BD' }}

</p>

<div class="mb-3">

<i class="bi bi-geo-alt"></i>

{{ $job->location }}

</div>

<a

href="{{ route('jobs.show',$job) }}"

class="btn btn-primary w-100">

View Details

</a>

</div>

</div>

@empty

<div class="col-12">

    <div class="text-center py-5">

        <img src="{{ asset('images/no-job.svg') }}"
             width="180"
             class="mb-4">

        <h4 class="fw-bold">

            No Jobs Available

        </h4>

        <p class="text-muted">

            New opportunities will be posted soon.

        </p>

    </div>

</div>

@endforelse

</div>

<div class="text-center mt-5">

<a href="{{ route('jobs.index') }}"
   class="btn btn-outline-primary btn-lg px-5">

View All Jobs

</a>

</div>

</div>

</section>

{{-- =====================================
        TOP COMPANIES
====================================== --}}

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Top Companies Hiring

</h2>

<p class="text-muted">

Trusted employers across Bangladesh

</p>

</div>

<div class="row g-4">

@forelse($companies as $company)

<div class="col-lg-3 col-md-6">

<div class="company-card">

<div class="company-logo">

<i class="bi bi-building"></i>

</div>

<h5 class="mt-3">

{{ $company->name }}

</h5>

<p class="text-muted">

Hiring Now

</p>

<a href="#"

class="btn btn-sm btn-primary">

View Company

</a>

</div>

</div>

@empty

<div class="col-12">

<div class="alert alert-info text-center">

No companies found.

</div>

</div>

@endforelse

</div>

</div>

</section>

{{-- =====================================
        AI CAREER ASSISTANT
====================================== --}}

<section class="ai-section">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<span class="badge bg-warning text-dark mb-3">

NEW

</span>

<h2 class="display-5 fw-bold text-white">

AI Career Assistant

</h2>

<p class="lead text-light">

Get personalized career advice,
resume analysis,
interview preparation
and job recommendations
using Artificial Intelligence.

</p>

<ul class="list-unstyled text-light">

<li>

<i class="bi bi-check-circle-fill me-2"></i>

Resume Analysis

</li>

<li>

<i class="bi bi-check-circle-fill me-2"></i>

AI Career Suggestion

</li>

<li>

<i class="bi bi-check-circle-fill me-2"></i>

Interview Preparation

</li>

<li>

<i class="bi bi-check-circle-fill me-2"></i>

Skill Recommendation

</li>

</ul>

<a href="#"

class="btn btn-warning btn-lg mt-4">

Try AI Assistant

</a>

</div>

<div class="col-lg-6 text-center">

<img

src="{{ asset('images/ai-assistant.png') }}"

class="img-fluid"

style="max-height:450px;">

</div>

</div>

</div>

</section>

{{-- =====================================
      SUCCESS STORIES
====================================== --}}

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Success Stories

</h2>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="testimonial-card">

<div class="stars">

★★★★★

</div>

<p>

CareerConnect BD helped me
find my dream Software Engineer
job within two weeks.

</p>

<h5>

Ahmed Hasan

</h5>

<small>

Software Engineer

</small>

</div>

</div>

<div class="col-lg-4">

<div class="testimonial-card">

<div class="stars">

★★★★★

</div>

<p>

Amazing platform.
Easy to use and
very professional.

</p>

<h5>

Nusrat Jahan

</h5>

<small>

UI Designer

</small>

</div>

</div>

<div class="col-lg-4">

<div class="testimonial-card">

<div class="stars">

★★★★★

</div>

<p>

Our company hired
multiple talented employees
using CareerConnect BD.

</p>

<h5>

ABC Company

</h5>

<small>

Employer

</small>

</div>

</div>

</div>

</div>

</section>

@endsection
