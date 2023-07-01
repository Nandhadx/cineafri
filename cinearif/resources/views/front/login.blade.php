@extends('layouts.front.variantBg')
@section('title', 'User Account')
@section('pageName', 'login')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('content')
<div class="row w-100 g-0 ">
    <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2">
        @error('critical')
            <div class="alert alert-danger cine-alert d-flex align-items-center alert-dismissible fade show" role="alert">
                <span class="d-block me-2"><i class="bi bi-exclamation-diamond-fill"></i></span>
                <div>
                    {{ $message }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @enderror
        @if(session('success'))
            <div class="alert alert-success cine-alert d-flex align-items-center alert-dismissible fade show" role="alert">
                <span class="d-block me-2"><i class="bi bi-check-circle-fill"></i></i></span>
                <div>
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="col-12">
            <div class="row g-0 justify-content-center">
                <div class="col-lg-3 col-sm-5">
                    <div class="card form-contianer w-100">
                        <div class="card-body p-2">
                            <form class="form-bg p-5" method="post" action="{{ route('login') }}">
                                @csrf
                                @honeypot
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" placeholder="name@example.com" name="username" value="{{ old('username') }}">
                                    <label class="text-uppercase" for="username">Username</label>
                                    <div class="invalid-feedback">@error('username') {{ $message }} @enderror</div>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="floatingPassword" placeholder="Password" autocomplete="off" name="password">
                                    <label class="text-uppercase" for="floatingPassword">Password</label>
                                    <div class="invalid-feedback">@error('password') {{ $message }} @enderror</div>
                                </div>
                                <input class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" name="submit" value="go">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('recover.password') }}" class="btn mt-5 mb-3 btn-orange border border-light text-uppercase">request new password</a>
    </div>
</div>
@endsection