@extends('layouts.admin.dashboard')
@section('title', 'Content Management - Footer')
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
                    <h6>Footer Content</h6>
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
                    <form class="px-4" method="post" action="{{ route('admin.cm.footer') }}">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <label for="intro">Upper body</label>
                                <textarea id="intro" class="form-control" name="upperBody">{{ old('upperBody', optional($content)->upper_body) }}</textarea>
                                <div class="text-danger small">@error('upperBody') {{ $message }} @enderror</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <label for="body">Lower body</label>
                                <textarea id="body" class="form-control @error('body') is-invalid @enderror" name="lowerBody">{{ old('lowerBody', optional($content)->lower_body) }}</textarea>
                                <div class="text-danger small">@error('lowerBody') {{ $message }} @enderror</div>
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