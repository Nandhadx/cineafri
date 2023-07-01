@extends('layouts.front.variantBg')
@section('title', 'Contact')
@section('pageName', 'contact')
@section('content')
    <div class="row w-100 g-0 ">
        <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2 pb-5">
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
            
            <div class="col-xl-5 col-lg-7 col-sm-7">
                <div class="card form-contianer mb-5 w-100">
                    <div class="card-body p-2">
                        <form class="form-bg p-5" method="post" action="{{ route('contact') }}">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Your Name" name="name" value="{{ old('name') }}">
                                <label class="text-uppercase" for="name">Name *</label>
                                <div class="invalid-feedback">@error('name') {{ $message }} @enderror</div>
                            </div>
    
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Your Email" name="email" value="{{ old('email') }}">
                                <label class="text-uppercase" for="email">Email Address *</label>
                                <div class="invalid-feedback">@error('email') {{ $message }} @enderror</div>
                            </div>
    
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" placeholder="Subject" name="subject" value="{{ old('subject') }}">
                                <label class="text-uppercase" for="subject">Subject *</label>
                                <div class="invalid-feedback">@error('subject') {{ $message }} @enderror</div>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select @error('department') is-invalid @enderror" aria-label="department" name="department">
                                    <option value="">Select Department</option>
                                    <option value="Advertising" >Advertising</option>
                                    <option value="Membership" >Membership</option>
                                    <option value="Film & Tv Jobs">Film & Tv Jobs</option>
                                    <option value="Casting Calls & Auditions">Casting Calls & Auditions</option>
                                    <option value="Notices">Notices</option>
                                    <option value="Videos">Videos</option>
                                    <option value="Community">Community</option>
                                </select>
                                <label class="text-uppercase" for="department">Department *</label>
                                <div class="invalid-feedback">@error('department') {{ $message }} @enderror</div>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <textarea class="form-control @error('message') is-invalid @enderror" name="message" placeholder="Leave a message here" id="message" style="height: 250px">{{ old('message') }}</textarea>
                                <label for="message">Message *</label>
                                <div class="invalid-feedback">@error('message') {{ $message }} @enderror</div>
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
    
                            <input class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" name="submit" value="send">
                        </form>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
@endsection