@extends('layouts.front.variantBg')
@section('title', 'Join CineAfri')
@section('pageName', 'join cineafri')
@section('content')
<div class="row w-100 g-0 ">
    <div class="w-100 d-flex justify-content-center align-items-center th-container">
        <ul class="nav justify-content-center" style="margin-bottom:10rem;">
            <li class="nav-item">
                <a class="text-uppercase btn btn-light m-3 rounded-3" aria-current="page" href="{{ route('join.individual') }}">individual membership</a>
            </li>
            <li class="nav-item">
                <a class="text-uppercase btn btn-light m-3 rounded-3" href="{{ route('join.corporate') }}">company membership</a>
            </li>
        </ul>
    </div>
</div>
@endsection