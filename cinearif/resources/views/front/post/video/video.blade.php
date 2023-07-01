@extends('layouts.front.variantColor')
@section('title', $video->title)
@section('pageName', 'videos')
@section('bgColor', '#000000')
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
        .video-title {
            font-family: 'Antonio Regular';
            color: #ff7a4d;
        }
        .text-dark-orange {
            color: #ff7a4d;
        }
        .video-container {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding-top: 56.25%; /* 16:9 Aspect Ratio (divide 9 by 16 = 0.5625) */
        }

        .video-container > .video-iframe {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            width: 100%;
            height: 100%;
        }

    </style>
@endsection
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-row justify-content-center th-container pb-5">
        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12 mt-2 mb-5">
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
                    <div class="d-flex flex-column p-4" style="background: #000000;">
                        <div class="px-3 pb-1 pt-4 post-container">
                            <div class="video-container">
                                @if (Helper::isVideoFromYT($video->url))
                                    @php
                                        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $video->url, $match);
                                        $videoId = optional($match)[1];
                                    @endphp
                                    <iframe class="video-iframe" src="https://www.youtube.com/embed/{{ $videoId }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                @endif

                                @if (Helper:: isVideoFromVimeo($video->url))
                                    @php
                                        $urlParts = explode("/", parse_url($video->url, PHP_URL_PATH));
                                        $videoId = (int)$urlParts[count($urlParts) - 1];
                                    @endphp
                                    <iframe class="video-iframe" src="https://player.vimeo.com/video/{{ $videoId }}" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                                @endif
                            </div>
                            
                            <hr>
                            <div class="row justify-content-center">
                                <div class="col-lg-8 col-md-12">
                                    <h3 class="video-title text-center">
                                        {{ $video->title }} @if (auth()->check() && ($video->user_id == auth()->user()->id || auth()->user()->is_admin ==1))<sup><a class="unique" href="{{ route('edit.video', ['slug' => $video->slug]) }}"><i class="bi bi-pencil-square"></i> Edit</a></sub>@endif
                                    </h3>
                                    <span class="post-desc text-white">{!! $video->description !!}</span>
                                    <p class="post-desc text-center small text-white">
                                        @if (!empty($video->writer))
                                            <strong><span class="text-dark-orange">Writer:</span></strong> {{ $video->writer }} |
                                        @endif
                                        @if (!empty($video->producer))
                                            <strong><span class="text-dark-orange">Producer:</span></strong> {{ $video->producer }} |
                                        @endif
                                        @if (!empty($video->director))
                                            <strong><span class="text-dark-orange">Director:</span></strong> {{ $video->director }} |
                                        @endif
                                        @if (!empty($video->company))
                                            <strong><span class="text-dark-orange">Film Company:</span></strong> {{ $video->company }} |
                                        @endif
                                        @if (!empty($video->editor))
                                            <strong><span class="text-dark-orange">Editor:</span></strong> {{ $video->editor }} |
                                        @endif
                                        @if (!empty($video->soundman))
                                            <strong><span class="text-dark-orange">Soundman:</span></strong> {{ $video->soundman }} |
                                        @endif
                                        @if (!empty($video->sound_post_or_design))
                                            <strong><span class="text-dark-orange">Sound-Post / Design:</span></strong> {{ $video->sound_post_or_design }} |
                                        @endif
                                        @if (!empty($video->composer))
                                            <strong><span class="text-dark-orange">Composer:</span></strong> {{ $video->composer }} |
                                        @endif
                                        @if (!empty($video->executive_producer))
                                            <strong><span class="text-dark-orange">Executive Producer:</span></strong> {{ $video->executive_producer }} |
                                        @endif
                                        @if (!empty($video->running_time))
                                        <strong><span class="text-dark-orange">Running Time:</span></strong> {{ $video->running_time }} |
                                         @endif
                                         @if (!empty($video->film_format))
                                         <strong><span class="text-dark-orange">Film Format:</span></strong> {{ $video->film_format }} |
                                         @endif
                                        @if (!empty($video->dop))
                                            <strong><span class="text-dark-orange">Date of Production:</span></strong> {{ date('d/m/Y', strtotime($video->dop)) }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex">
                                <!-- AddToAny BEGIN -->
                                <div class="a2a_kit a2a_kit_size_32 a2a_default_style mx-auto">
                                    <a class="a2a_dd" href="https://www.addtoany.com/share"></a>
                                    <a class="a2a_button_facebook"></a>
                                    <a class="a2a_button_twitter"></a>
                                    <a class="a2a_button_pinterest"></a>
                                </div>
                                <script async src="https://static.addtoany.com/menu/page.js"></script>
                                <!-- AddToAny END -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
