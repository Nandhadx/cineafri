@extends('layouts.front.variantColor')
@section('title', 'Post on CineAfri')
@section('pageName', 'post on cineafri')
@section('bgColor', '#ff7a4d')
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-column th-container px-2">
        <div class="w-100 text-center text-uppercase"><span style="font-family: 'Futura Medium'; letter-spacing: 2px;" class="text-uppercase fw-bold text-white small">Posting is free of charge in every category</span></div>
        <div class="w-100 text-center text-uppercase mt-5" style="font-family: Antonio Regular; letter-spacing: 3px;">
            <p class="fs-2 fw-bold"><a class="text-white text-decoration-none" href="{{ route('post.film.tv') }}">film &amp; tv jobs</a></p>
            <p class="fs-2 fw-bold"><a class="text-white text-decoration-none" href="{{ route('post.casting.audition') }}">casting calls &amp; auditions</a></p>
            <p class="fs-2 fw-bold"><a class="text-white text-decoration-none" href="{{ route('post.notice') }}">notices</a></p>
            <p class="fs-2 fw-bold"><a class="text-white text-decoration-none" href="{{ route('post.video') }}">videos</a></p>
            <p class="fs-2 fw-bold"><a class="text-white text-decoration-none" href="{{ route('post.community') }}">community</a></p>
        </div>
    </div>
</div>
@endsection