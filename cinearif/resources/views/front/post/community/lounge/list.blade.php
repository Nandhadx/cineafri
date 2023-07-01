@extends('layouts.front.app')
@section('title', 'Community | Advice Lounge')
@section('pageName', 'community | advice lounge')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('content')
    <div class="row w-100 g-0">
        <div class="w-100 d-flex flex-row justify-content-center th-container">
            <div class="col-xl-7 col-lg-8 col-sm-7 mt-2 mb-5">
                <div class="row g-0">
                    <div class="col-sm-12 px-2">
                        @if ($posts->isNotEmpty())
                            <div class="d-flex flex-column p-4" style="background: #e4f8ff;">
                                @foreach ($posts as $index => $post)
                                    @if ($index > 0) @php $border = "border-top border-gray" @endphp @else @php $border = null @endphp @endif
                                    <div class="px-3 pb-1 pt-2 post-container {{ $border }}">
                                        <h4 class="post-title text-uppercase"><a href="{{ route('com.lounge.post', ['slug' => $post->slug]) }}">{{ $post->topic }}</a></h4>
                                        <p class="post-info">
                                            <strong>Posted By:</strong> {{ $post->user->username }}
                                            / <strong>When:</strong> {{ $post->created_at->longRelativeDiffForHumans() }}
                                            / <strong>Number of Answers:</strong> 0
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="d-flex flex-column p-4 text-center">
                                <p class="cine-text">No posts are available.</p>
                            </div>
                        @endif
                        @auth
                            <div class="w-100 d-flex flex-row justify-content-end mt-4">
                                <a class="btn btn-orange text-uppercase" href="{{ route('post.community') }}">Post a topic</a>
                            </div>
                        @endauth
                        <div class="w-100 d-flex flex-row justify-content-center mt-4">
                            {{ $posts->links('vendor.pagination.simple-cine-afri') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection