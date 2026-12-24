@extends('layouts.front.app')
@section('title', $notice->title)
@section('pageName', 'notices')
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
        <div class="col-sm-6 mt-2 mb-5">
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
                    <div class="d-flex flex-column p-4" style="background: #e4f8ff;">
                        <div class="px-3 pb-1 pt-4 post-container">
                            <div>
                                <h4 class="post-title fw-bold">{{ $notice->topic }}</h4>
                                <p class="post-info">
                                    <strong><span class="text-uppercase">Category:</span></strong> {{ Helper::noticeCategory($notice->category) }}
                                    / <strong><span class="text-uppercase">Country:</span></strong> {{ Helper::country($notice->country) }}
                                    / <strong><span class="text-uppercase">City/Province:</span></strong> {{ $notice->city_or_province }}
                                    / <strong><span class="text-uppercase">Posted By:</span></strong> {{ $notice->user->username }}
                                    / <strong><span class="text-uppercase">Date Posted:</span></strong> {{ date('j F Y', strtotime($notice->created_at)) }}
                                </p>
                                <hr class="border border-3 border-orange" style="opacity: 1;">
                                @if (!empty($notice->description))
                                    <span class="post-desc">{!! $notice->description !!}</span>
                                @endif

                            </div>
                            <x-front.post-buttons user-id="{{ $notice->user_id }}" />
                        </div>
                    </div>
                    @auth
                        <x-front.post-application-form form-action="{{ route('notice.notice', ['slug' => $notice->slug]) }}" bg-color="#afebff" for="notice" />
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