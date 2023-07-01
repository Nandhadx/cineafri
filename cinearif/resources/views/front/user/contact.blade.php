@extends('layouts.front.variantColor')
@section('title')
Contact {{ (!empty($user->name)) ? $user->name : $user->username }}
@endsection
@section('pageName', 'contact member')
@section('bgColor', '#ffdcd1')
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2">
        <div class="card form-contianer mb-5" style="background: #777;">
            <div class="card-body p-2">
                <form class="form-bg p-5" method="post" style="background: #fff;" action="{{ route('user.contact', ['id' => urlencode(base64_encode($user->id))]) }}">
                    @csrf
                    <div class="mb-4 row g-0 justify-content-center">
                        <div class="mb-3 row g-0">
                            <input class="form-control @error('name') is-invalid @enderror" type="text" placeholder="YOUR NAME *" name="name" aria-label="yourName" value="{{ (!empty(Auth::user()->name) ? Auth::user()->name : Auth::user()->username) }}">
                            <div class="invalid-feedback">@error('name'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <input class="form-control @error('email') is-invalid @enderror" type="email" placeholder="YOUR E-MAIL ADDRESS *" name="email" aria-label="yourEmailAddress" value="{{ Auth::user()->email }}">
                            <div class="invalid-feedback">@error('email'){{ $message }}@enderror</div>
                        </div>
                        @if (isset($user->detail->is_adult) && $user->detail->is_adult === 0)
                            @php $emailTo = $user->detail->guardian_email @endphp
                        @else
                             @php $emailTo = $user->email @endphp
                        @endif
                        <div class="mb-3 row g-0 d-inline">
                            <input type="hidden" id="to" name="sendTo" value="{{  $emailTo }}">
                            <label for="to" class="d-inline text-uppercase text-dark">To</label>&nbsp;<a class="unique small" href="{{ route('login', ['id' => urlencode(base64_encode($user->id))]) }}">{{ (!empty($user->name)) ? $user->name : $user->username }}</a>
                        </div>

                        <div class="mb-3 row g-0">
                            <input class="form-control @error('subject') is-invalid @enderror" type="text" placeholder="SUBJECT *" name="subject" aria-label="subject" value="{{ old('subject') }}">
                            <div class="invalid-feedback">@error('subject'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <textarea class="form-control @error('message') is-invalid @enderror" placeholder="MESSAGE *" name="message" aria-label="message" cols="60" rows="15">{{ old('message') }}</textarea>
                            <div class="invalid-feedback">@error('message'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-3 row g-0 justify-content-center">
                            <div class="form-check" style="width: auto;">
                                <input class="form-check-input" type="checkbox" name="sendCopy" value="yes" id="sendCopyToYourself">
                                <label class="form-check-label text-uppercase text-dark" for="sendCopyToYourself">
                                    Send yourself a copy.
                                </label>
                            </div>
                        </div>

                        <div class="mb-3 row g-0 justify-content-center">
                            <div class="form-check" style="width: auto;">
                                <input class="form-check-input @error('notBot') is-invalid @enderror" type="checkbox" name="notBot" value="yes" id="notBot">
                                <label class="form-check-label text-uppercase text-dark" for="notBot">
                                    I confirm that I'm human, not a bot.
                                </label>
                                <div class="invalid-feedback text-center">@error('notBot'){{ $message }}@enderror</div>
                            </div>
                        </div>

                        <div class="d-block">
                            <input class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" name="submit" value="send message">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection