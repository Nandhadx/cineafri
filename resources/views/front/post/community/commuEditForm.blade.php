@extends('layouts.front.variantColor')
@section('title', 'Edit Community')
@section('pageName', 'edit a community topic')
@section('bgColor', '#ffdcd1')
@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.css') }}">
    <style>
        .ck.ck-editor {
            width: 100% !important;
            font-family: 'Antonio Regular'
        }
        .ck-editor__editable_inline {
            min-height: 200px;
        }
    </style>
@endsection
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2">
        @isset($filledData)
            @if (!empty($filledData))
                <div class="col-sm-6">
                    <div class="d-flex flex-column p-4 mb-4" style="background: #ffffea">
                        <div class="px-3 pb-1 pt-2 post-container">
                            <div>
                                <h3 style="font-family: 'Futura Medium'; color: #ff8181;">Preview</h3>
                                <h4 class="post-title fw-bold">{{ $filledData['topic'] }}</h4>
                                <span class="post-desc">{!! $filledData['description'] !!}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endisset
        <div class="col-xl-5 col-lg-7 col-sm-7">
            <div class="card form-contianer w-100 mb-5" style="background: #777;">
                <div class="card-body p-2">
                    <form class="form-bg p-sm-5 p-4" method="post" action="{{ route('edit.post', request()->route()->parameters()) }}" style="background: #fff;">
                        <x-front.post-form-warning />
                        @csrf
                        <div class="mb-3 row g-0">
                            <label for="topic" class="form-label text-uppercase text-dark">Topic *</label>
                            <input type="text" class="form-control @error('topic') is-invalid @enderror" id="topic" name="topic" value="{{ old('topic', optional($filledData)['topic'] ?? $post->topic) }}">
                            <div class="invalid-feedback">@error('topic') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="subCategory" class="form-label text-uppercase text-dark">Sub Category *</label>
                            <select class="form-select @error('subCategory') is-invalid @enderror" name="subCategory" id="subCategory">
                                <option value="">Select Category</option>
                                <option value="1" {{ (old('subCategory', optional($filledData)['subCategory'] ?? $post->category) == 1) ? 'selected' : null }}>Advice Lounge</option>
                                <option value="2" {{ (old('subCategory', optional($filledData)['subCategory'] ?? $post->category) == 2) ? 'selected' : null }}>Discourse</option>
                            </select>
                            <div class="invalid-feedback">@error('subCategory') {{ $message }} @enderror</div>
                        </div>
    
                        <script src="{{ asset('vendor/ckeditor5/build/ckeditor.js') }}"></script>
                        <div class="mb-3 row g-0">
                            <label for="description" class="form-label text-uppercase text-dark">Description *</label>
                            <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', optional($filledData)['description'] ?? $post->description) }}</textarea>
                            <div class="invalid-feedback">@error('description') {{ $message }} @enderror</div>
                        </div>
                        <x-front.post-editor-script target="description" />
    
                        <div class="mb-3 row g-0 justify-content-start">
                            <div class="form-check">
                                @if(old('confirmation', optional($filledData)['confirmation'])) @php $check = "checked" @endphp @else @php $check = null @endphp @endif
                                <input class="form-check-input @error('confirmation') is-invalid @enderror" type="checkbox" name="confirmation" value="yes" id="confirmation" {{ $check }}>
                                <label class="form-check-label text-uppercase text-dark" for="confirmation">
                                    I am not knowingly libelling or slandering any party. *
                                </label>
                                <div class="invalid-feedback">@error('confirmation'){{ $message }}@enderror</div>
                            </div>
                        </div>
    
                        <div class="mb-3 d-flex">
                            <input class="btn form-btn text-white text-uppercase border border-light d-block me-1 px-4 rounded-3" type="submit" name="submit" value="save">
                            <input class="btn btn-secondary text-white text-uppercase border border-light d-block px-4 rounded-3" type="submit" name="submit" value="preview">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection