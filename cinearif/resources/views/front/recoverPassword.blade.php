@extends('layouts.front.variantBg')
@section('title', 'User Account')
@section('pageName', 'password recovery')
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

        @if(Auth::check())
            <div class="form-contianer w-100 text-center">
                <form class="form-bg" method="post" action="{{ route('recover.password') }}" style="background: unset;">
                    @csrf
                    <p>Password reset instructions will be mailed to {{ Auth::user()->email }}. You must log out to use the password reset link in the e-mail.</p>
                    <input type="hidden" name="username" value="{{ Auth::user()->email }}">
                    <input class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" name="submit" value="send">
                </form>
            </div>
        @else
            <div class="card form-contianer">
                <div class="card-body p-2">
                    <form class="form-bg p-5" method="post" action="{{ route('recover.password') }}">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" placeholder="name@example.com" name="username" value="{{ old('username') }}">
                            <label class="text-uppercase" for="username">Username or E-mail Address</label>
                            <div class="invalid-feedback">@error('username') {{ $message }} @enderror</div>
                        </div>

                        <input class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" name="submit" value="send">
                    </form>
                </div>
            </div>

            <a href="{{ route('login') }}" class="btn mt-5 btn-orange border border-light text-uppercase">login</a>
        @endif

    </div>
</div>
@endsection
@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", (event) => {
        document.getElementById("main").style.background = "unset";
    })
</script>
@endsection