@extends('layouts.front.app')
@section('title', $audition->title)
@section('pageName', 'casting calls & auditions')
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
                    <div class="d-flex flex-column p-4" style="background: #fff3ef;">
                        <div class="px-3 pb-1 pt-4 post-container">
                            <div>
                                <h4 class="post-title fw-bold">{{ $audition->title }}</h4>
                                <p class="post-info">
                                    <strong><span class="text-uppercase">Where:</span></strong> {{ $audition->city }}, {{ Helper::country($audition->country) }}
                                    / <strong><span class="text-uppercase">Dates:</span></strong> {{ date('j M, Y', strtotime($audition->date)) }}
                                    @if (!empty($audition->company))
                                        / <strong><span class="text-uppercase">Company:</span></strong> {{ $audition->company }}
                                    @endif
                                    @if(!empty($audition->director))
                                        / <strong><span class="text-uppercase">Director:</span></strong> {{ $audition->director }}
                                    @endif
                                </p>
                                <hr class="border border-3 border-orange" style="opacity: 1;">
                                @if (!empty($audition->description))
                                    <p class="post-info text-uppercase mb-0"><strong>Description:</strong></p>
                                    <span class="post-desc">{!! $audition->description !!}</span>
                                @endif
                                @if (!empty($audition->synopsis))
                                    <p class="post-info text-uppercase mb-0"><strong>Synopsis:</strong></p>
                                    <span class="post-desc">{!! $audition->synopsis !!}</span>
                                @endif
                                @if (!empty($audition->details))
                                    <p class="post-info text-uppercase mb-0"><strong>Character(s):</strong></p>
                                    <span class="post-desc">{!! $audition->details !!}</span>
                                @endif
                                <p class="post-info">
                                    <strong><span class="text-uppercase">Contact:</span></strong> {{ $audition->contact_name }}
                                    / <strong><span class="text-uppercase">Email:</span></strong> {{ $audition->contact_email }}
                                    / <strong><span class="text-uppercase">Telephone:</span></strong> {{ $audition->contact_telephone }} 
                                </p>
                            </div>
                            <x-front.post-buttons user-id="{{ $audition->user_id }}" />
                        </div>
                    </div>
                    @auth
                        <x-front.post-application-form form-action="{{ route('auditions.audition', ['slug' => $audition->slug]) }}" bg-color="#eee" />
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