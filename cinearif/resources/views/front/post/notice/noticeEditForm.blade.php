@extends('layouts.front.variantColor')
@section('title', 'Edit Notices')
@section('pageName', 'edit a notice')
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
            <div class="col-sm-6">
                <div class="d-flex flex-column p-4 mb-4" style="background: #ffffea">
                    <div class="px-3 pb-1 pt-2 post-container">
                        <div>
                            <h3 style="font-family: 'Futura Medium'; color: #ff8181;">Preview</h3>
                            <h4 class="post-title fw-bold">{{ $filledData['topic'] }}</h4>
                            <p class="post-info">
                                <strong><span class="text-uppercase">Category:</span></strong> {{ Helper::noticeCategory($filledData['category']) }}
                                / <strong><span class="text-uppercase">Country:</span></strong> {{ Helper::country($filledData['country']) }}
                                / <strong><span class="text-uppercase">Posted by:</span></strong> {{ Auth::user()->username }}
                                / <strong><span class="text-uppercase">Date Posted:</span></strong> {{ date('d F Y')}}
                            </p>
                            <hr class="border border-3 border-orange" style="opacity: 1;">
                            @if (!empty($filledData['description']))
                                <span class="post-desc">{!! $filledData['description'] !!}</span>
                            @endif
                        </div>
                        <div class="d-flex">
                            <div class="px-2" style="width: auto;">
                                <a href="javascript:void(0)" class="btn btn-sm mt-3 btn-primary rounded-circle">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn btn-sm mt-3 btn-info text-white rounded-circle">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn btn-sm mt-3 btn-danger rounded-circle">
                                    <i class="fab fa-pinterest-p"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endisset
        <div class="col-xl-5 col-lg-7 col-sm-7">
            <div class="card form-contianer w-100 mb-5" style="background: #777;">
                <div class="card-body p-2">
                    <form class="form-bg p-sm-5 p-4" method="post" action="{{ route('edit.notice', request()->route()->parameters()) }}" style="background: #fff;">
                        <x-front.post-form-warning />
                        @csrf
                        <div class="mb-3 row g-0">
                            <label for="topic" class="form-label text-uppercase text-dark">Topic *</label>
                            <input type="text" class="form-control @error('topic') is-invalid @enderror" id="topic" name="topic" value="{{ old('topic', optional($filledData)['topic'] ?? $notice->topic) }}">
                            <div class="invalid-feedback">@error('topic') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="category" class="form-label text-uppercase text-dark">Category *</label>
                            <select class="form-select @error('category') is-invalid @enderror" name="category" id="category">
                                <option value="">Select Category</option>
                                @if ($noticeCategories->isNotEmpty())
                                    @foreach ($noticeCategories as $category)
                                        <option value="{{ $category->id }}" {{ (old('category', optional($filledData)['category'] ?? $notice->category) == $category->id) ? 'selected' : null }}>{{ $category->categoryName }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="invalid-feedback">@error('category') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="country" class="form-label text-uppercase text-dark">Country *</label>
                            <select class="form-select @error('country') is-invalid @enderror" name="country" id="country">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    @if(old('country', optional($filledData)['country'] ?? $notice->country) == $country->id) @php $select = 'selected' @endphp @else @php $select = null @endphp  @endif
                                    <option value="{{ $country->id }}" {{ $select }}>{{ $country->country }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">@error('country') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="city" class="form-label text-uppercase text-dark">City / Province *</label>
                            <input type="text" class="form-control @error('cityOrProvince') is-invalid @enderror" id="city" name="cityOrProvince" value="{{ old('cityOrProvince', optional($filledData)["cityOrProvince"] ?? $notice->city_or_province) }}">
                            <div class="invalid-feedback">@error('cityOrProvince') {{ $message }} @enderror</div>
                        </div>

                        <script src="{{ asset('vendor/ckeditor5/build/ckeditor.js') }}"></script>
                        <div class="mb-3 row g-0">
                            <label for="description" class="form-label text-uppercase text-dark">Description *</label>
                            <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', optional($filledData)['description'] ?? $notice->description) }}</textarea>
                            <div class="invalid-feedback">@error('description') {{ $message }} @enderror</div>
                        </div>
                        <x-front.post-editor-script target="description" />

                        <div class="mb-3 row g-0">
                            <label for="contactEmail" class="form-label text-uppercase text-dark">Contact Email *</label>
                            <input type="email" class="form-control @error('contactEmail') is-invalid @enderror" id="contactEmail" name="contactEmail" value="{{ old('contactEmail', optional($filledData)["contactEmail"] ?? $notice->contact_email) }}">
                            <div class="invalid-feedback">@error('contactEmail') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0 justify-content-start">
                            <div class="form-check">
                                @if(old('confirmation', optional($filledData)['confirmation'])) @php $check = "checked" @endphp @else @php $check = null @endphp @endif
                                <input class="form-check-input @error('confirmation') is-invalid @enderror" type="checkbox" name="confirmation" value="yes" id="confirmation" {{ $check }}>
                                <label class="form-check-label text-uppercase text-dark" for="confirmation">
                                    I am not knowingly libelling or slandering any party.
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