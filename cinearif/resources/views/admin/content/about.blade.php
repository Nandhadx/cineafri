@extends('layouts.admin.dashboard')
@section('title', 'Content Management - About Page')
@section('stylesheets')
    <link rel="stylesheet" href="{{ asset('vendor/summernote/summernote-lite.min.css') }}">
@endsection
@section('breadcrum')
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">CineAfri</a></li>
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Manage Content</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>About Page Content</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    @error('critical')
                        <div class="alert alert-danger alert-dismissible fade show text-white mx-4" role="alert">
                            <span class="alert-icon"><i class="ni ni-bell-55"></i></span>
                            <span class="alert-text"><strong>Oops!</strong> {{ $message }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @enderror

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade text-white show mx-4" role="alert">
                            <span class="alert-icon"><i class="ni ni-like-2"></i></span>
                            <span class="alert-text"><strong>Success!</strong> {{session('success')}}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    <form class="px-4" method="post" action="{{ route('admin.cm.about') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="title">Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', optional($content)->page_title) }}">
                                <div class="invalid-feedback">@error('title') {{ $message }} @enderror</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="metaDescription">Meta Description</label>
                                    <textarea class="form-control @error('metaDescription') is-invalid @enderror" id="metaDescription" name="metaDescription" row="3">{{ old('metaDescription', optional($content)->meta_description) }}</textarea>
                                    <div class="invalid-feedback">@error('metaDescription') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="keywords">Keywords</label>
                                    <textarea class="form-control @error('keywords') is-invalid @enderror" id="keywords" name="keywords" row="3">{{ old('keywords', optional($content)->keywords) }}</textarea>
                                    <div class="invalid-feedback">@error('keywords') {{ $message }} @enderror</div>
                                    <div class="form-text">Use comma (,) to seperate the keywords.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <label for="intro">Intro</label>
                                <textarea id="intro" class="form-control" name="intro">{{ old('intro', optional($content)->body_intro) }}</textarea>
                                <div class="invalid-feedback">@error('intro') {{ $message }} @enderror</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <label for="body">Body *</label>
                                <textarea id="body" class="form-control @error('body') is-invalid @enderror" name="body">{{ old('body', optional($content)->body_main) }}</textarea>
                                <div class="invalid-feedback">@error('body') {{ $message }} @enderror</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col pt-2">
                                <button class="btn btn-primary" type="submit">Save</button>
                            <div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/summernote/summernote-lite.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#intro, #body').summernote({
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    /* ['color', ['color']], */
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link']], // 'picture', 'video'
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
@endsection
