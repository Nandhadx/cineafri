@extends('layouts.front.app')
@section('title', $post->topic)
@section('pageName', 'community | advice lounge')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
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
                        <div class="d-flex flex-column p-4" style="background: #e4f8ff;">
                            <div class="px-3 pb-1 pt-4 post-container">
                                <div>
                                    <h4 class="post-title fw-bold text-center">
                                        {{ $post->topic }} @if (auth()->check() && ($post->user_id == auth()->user()->id || auth()->user()->is_admin ==1))<sup><a class="unique" href="{{ route('edit.post', ['slug' => $post->slug]) }}"><i class="bi bi-pencil-square"></i> Edit</a></sup>@endif
                                    </h4>
                                    <br>
                                    <span class="post-desc">{!! $post->description !!}</span>
                                </div>
                                @auth
                                    <div>
                                        <form method="post" action="{{ route('add.comment') }}">
                                            @csrf
                                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                                            <div class="row g-0">
                                                <div class="col-sm-10 col-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control @error('comment') is-invalid @enderror" aria-label="comment" name="comment" placeholder="CONTRIBUTE A COMMENT HERE *" style="font-family: 'Antonio Regular'"></textarea>
                                                        <div class="invalid-feedback">@error('comment') {{ $message }} @enderror</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 col-4 text-center">
                                                    <button class="btn btn-orange">Post</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endauth
                                @if ($comments->isNotEmpty())
                                    <br>
                                    @foreach ($comments as $comment)
                                        <div class="comment_box border-top border-gray">
                                            <div class="row g-0 py-3">
                                                <div class="col-sm-1 col-4">
                                                    <div class="d-flex flex-column">
                                                        <div>
                                                            @if (!empty($comment->user->detail->image))
                                                                <img class="img-fluid" src="{{ asset('membersFile/' . base64_encode($comment->user->id) . '/' . $comment->user->detail->image) }}" alt="{{ $comment->user->username }}">
                                                            @else
                                                                <img class="img-fluid" src="{{ asset('front_assets/images/member-default.jpg') }}" alt="{{ $comment->user->username }}">
                                                            @endif
                                                        </div>
                                                        <div class="text-center text-break">
                                                            <strong>{{ $comment->user->username }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-11 col-8">
                                                    <div class="px-2">
                                                        {{ $comment->comment }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="w-100 d-flex flex-row justify-content-center mt-4">
                                        {{ $comments->links('vendor.pagination.simple-cine-afri') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection