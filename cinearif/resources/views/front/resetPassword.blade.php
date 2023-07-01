@extends('layouts.front.variantBg')
@section('title', 'Reset Password')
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
        <div class="card form-contianer">
            <div class="card-body p-2">
                <form class="form-bg p-5" method="post">
                    <p class="text-uppercase p-diff">Consider entering a password for easy logins in the future.</p>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    @if(!empty($email))
                        <input type="hidden" name="email" value="{{ $email }}">
                    @else
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="name@example.com" name="email">
                            <label class="text-uppercase" for="email">E-mail Address</label>
                            <div class="invalid-feedback">@error('email') {{ $message }} @enderror</div>
                        </div>
                    @endif
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="********" name="password" autocomplete="off">
                        <label class="text-uppercase" for="password">Password</label>
                        <div class="invalid-feedback">@error('password') {{ $message }} @enderror</div>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" placeholder="********" name="password_confirmation" autocomplete="off">
                        <label class="text-uppercase" for="password_confirmation">Confirm Password</label>
                        <div class="invalid-feedback">@error('password_confirmation') {{ $message }} @enderror</div>
                    </div>

                    <input class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" name="submit" value="log in">
                </form>
            </div>
        </div>
    </div>
</div>
@endsection