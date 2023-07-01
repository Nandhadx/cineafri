@extends('layouts.front.app')
@section('title', $job->title)
@section('pageName', 'film & television jobs')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.css') }}">
    <style>
        input[type="text"], input[type="file"], input[type="url"], textarea {
            font-family: 'Antonio Regular'
        }
        label {
            font-family: 'Antonio Regular';
            font-size: 12px;
            color: #555555;
        }
    </style>
@endsection
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-row justify-content-center th-container pb-5">
        <div class="col-xl-7 col-lg-8 col-sm-7 mt-2 mb-5">
            <div class="row g-0">
                <div class="col-sm-12 px-2">
                    @if(session('success'))
                        <div class="alert alert-success cine-alert d-flex align-items-center alert-dismissible fade show" role="alert">
                            <span class="d-block me-2"><i class="bi bi-check-circle-fill"></i></i></span>
                            <div>
                                {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="d-flex flex-column p-4" style="background: #f5f5f5;">
                        <div class="px-3 pb-1 pt-4 post-container">
                            <div>
                                <h4 class="post-title fw-bold">{{ $job->title }}</h4>
                                <p class="post-info">
                                    <strong><span class="text-uppercase">Location:</span></strong> {{ $job->location }}, {{ Helper::country($job->country) }}
                                    / <strong><span class="text-uppercase">Duration:</span></strong> {{ Helper::duration($job->duration) }}
                                    / <strong><span class="text-uppercase">Start Date:</span></strong> {{ date('j M, Y', strtotime($job->start_date)) }}
                                    / <strong><span class="text-uppercase">Fee Type:</span></strong>
                                    @foreach (json_decode($job->fee_type) as $key => $fee)
                                        @if ($key > 0)
                                            , {{ Helper::projectType($fee) }}
                                        @else
                                            {{ Helper::projectType($fee) }}
                                        @endif
                                    @endforeach
                                    @if(!empty($job->director))
                                        / <strong><span class="text-uppercase">Director:</span></strong> <em><span class="text-orange">{{ $job->director }}</span></em>
                                    @endif
                                </p>
                                <hr class="border border-3 border-orange" style="opacity: 1;">
                                <p class="post-info text-uppercase mb-0"><strong>Job description:</strong></p>
                                <span class="post-desc">{!! $job->description !!}</span>
                                <p class="post-info text-uppercase mb-0"><strong>Synopsis:</strong></p>
                                <span class="post-desc">{!! $job->synopsis !!}</span>
                                <p class="post-info">
                                    <strong><span class="text-uppercase">Contact:</span></strong> {{ $job->contact_name }}
                                    @if ($job->show_email == 1)
                                        / <strong><span class="text-uppercase">Email:</span></strong> {{ $job->contact_email }}
                                    @endif
                                    @if ($job->show_tel == 1)
                                        / <strong><span class="text-uppercase">Telephone:</span></strong> {{ $job->contact_telephone }}
                                    @endif
                                    @if (!empty($job->company))
                                        / <strong><span class="text-uppercase">Company:</span></strong> {{ $job->company }}
                                    @endif
                                </p>
                            </div>
                            <x-front.post-buttons user-id="{{ $job->user_id }}" />
                        </div>
                    </div>
                    @auth
                        <x-front.post-application-form form-action="{{ route('jobs.job', ['slug' => $job->slug]) }}" bg-color="#ffe7df" />
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script>
        "use strict"
        const showApplicationForm = () => {
            document.getElementById('applicationForm').classList.remove('d-none');
        }
    </script>
@endsection