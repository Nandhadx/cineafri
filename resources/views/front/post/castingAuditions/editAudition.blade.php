@extends('layouts.front.variantColor')
@section('title', 'Edit Casting & Tv Auditions')
@section('pageName', 'edit a casting & tv audition')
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
            <div class="col-xl-7 col-lg-8 col-sm-7">
                <div class="d-flex flex-column p-4 mb-4" style="background: #ffffea">
                    <div class="px-3 pb-1 pt-2 post-container">
                        <div>
                            <h3 style="font-family: 'Futura Medium'; color: #ff8181;">Preview</h3>
                            <h4 class="post-title fw-bold">{{ $filledData['title'] }}</h4>
                            <p class="post-info">
                                <strong><span class="text-uppercase">Where:</span></strong> {{ $filledData['city'] }}, {{ Helper::country($filledData['country']) }}
                                / <strong><span class="text-uppercase">Dates:</span></strong> {{ date('j M, Y', strtotime($filledData['date'])) }}
                                @if (!empty($filledData['productionCompany']))
                                    / <strong><span class="text-uppercase">Company:</span></strong> {{ $filledData['productionCompany'] }}
                                @endif
                                / <strong><span class="text-uppercase">Director:</span></strong> {{ $filledData['director'] }}
                            </p>
                            <hr class="border border-3 border-orange" style="opacity: 1;">
                            @if (!empty($filledData['description']))
                                <p class="post-info text-uppercase mb-0"><strong>Description:</strong></p>
                                <span class="post-desc">{!! $filledData['description'] !!}</span>
                            @endif
                            @if ($filledData['synopsis'])
                                <p class="post-info text-uppercase mb-0"><strong>Synopsis:</strong></p>
                                <span class="post-desc">{!! $filledData['synopsis'] !!}</span>
                            @endif
                            @if ($filledData['details'])
                                <p class="post-info text-uppercase mb-0"><strong>Character[s]:</strong></p>
                                <span class="post-desc">{!! $filledData['details'] !!}</span>
                            @endif
                            <p class="post-info">
                                <strong><span class="text-uppercase">Contact:</span></strong> {{ $filledData['contactName'] }}
                                | <strong><span class="text-uppercase">Email:</span></strong> {{ $filledData['emailAddress'] }}
                                | <strong><span class="text-uppercase">Telephone:</span></strong> {{ $filledData['telephone'] }}
                            </p>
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
                    <form class="form-bg p-sm-5 p-4 bg-white" method="post" action="{{ route('edit.audition', request()->route()->parameters()) }}">
                        <x-front.post-form-warning />
                        @csrf
                        <div class="mb-3 row g-0">
                            <label for="title" class="form-label text-uppercase text-dark">Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', optional($filledData)['title'] ?? $audition->title) }}">
                            <div class="invalid-feedback">@error('title') {{ $message }} @enderror</div>
                        </div>

                        <script src="{{ asset('vendor/ckeditor5/build/ckeditor.js') }}"></script>
                        <div class="mb-3 row g-0">
                            <label for="description" class="form-label text-uppercase text-dark">Description</label>
                            <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', optional($filledData)['description'] ?? $audition->description) }}</textarea>
                            <div class="invalid-feedback">@error('description') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="synopsis" class="form-label text-uppercase text-dark">Synopsis</label>
                            <textarea type="text" class="form-control @error('synopsis') is-invalid @enderror" id="synopsis" name="synopsis">{{ old('synopsis', optional($filledData)['synopsis'] ?? $audition->synopsis) }}</textarea>
                            <div class="invalid-feedback">@error('synopsis') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="details" class="form-label text-uppercase text-dark">List of characters and details</label>
                            <textarea type="text" class="form-control @error('details') is-invalid @enderror" id="details" name="details">{{ old('details', optional($filledData)['details'] ?? $audition->details) }}</textarea>
                            <div class="invalid-feedback">@error('details') {{ $message }} @enderror</div>
                        </div>
                        <x-front.post-editor-script target="description" />
                        <x-front.post-editor-script target="synopsis" />
                        <x-front.post-editor-script target="details" />

                        <div class="mb-3 row g-0">
                            <label for="country" class="form-label text-uppercase text-dark">Country *</label>
                            <select class="form-select @error('country') is-invalid @enderror" name="country" id="country">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    @if(old('country', optional($filledData)['country'] ?? $audition->country) == $country->id) @php $select = 'selected' @endphp @else @php $select = null @endphp  @endif
                                    <option value="{{ $country->id }}" {{ $select }}>{{ $country->country }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">@error('country') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="city" class="form-label text-uppercase text-dark">City *</label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', optional($filledData)['city'] ?? $audition->city) }}">
                            <div class="invalid-feedback">@error('city') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="date" class="form-label text-uppercase text-dark">Date *</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', optional($filledData)['date'] ?? $audition->date) }}" min="{{ $audition->date ?? date('Y-m-d') }}" max={{ date('Y-m-d', strtotime('+10 year', strtotime(date('Y-m-d')))) }}>
                            <div class="invalid-feedback">@error('date') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="contactName" class="form-label text-uppercase text-dark">Contact *</label>
                            <input type="text" class="form-control @error('contactName') is-invalid @enderror" id="contactName" name="contactName" value="{{ old('contactName', optional($filledData)['contactName'] ?? $audition->contact_name) }}">
                            <div class="invalid-feedback">@error('contactName') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="emailAddress" class="form-label text-uppercase text-dark">Email address *</label>
                            <input type="email" class="form-control @error('emailAddress') is-invalid @enderror" id="emailAddress" name="emailAddress" value="{{ old('emailAddress', optional($filledData)['emailAddress'] ?? $audition->contact_email) }}">
                            <div class="invalid-feedback">@error('emailAddress') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="telephone" class="form-label text-uppercase text-dark">Telephone *</label>
                            <input type="tel" class="form-control @error('telephone') is-invalid @enderror" id="telephone" name="telephone" value="{{ old('telephone', optional($filledData)['telephone'] ?? $audition->contact_telephone) }}">
                            <div class="invalid-feedback">@error('telephone') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="director" class="form-label text-uppercase text-dark">Director *</label>
                            <input type="text" class="form-control @error('director') is-invalid @enderror" id="director" name="director" value="{{ old('director', optional($filledData)['director'] ?? $audition->director) }}">
                            <div class="invalid-feedback">@error('director') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="productionCompany" class="form-label text-uppercase text-dark">Production Company</label>
                            <input type="text" class="form-control @error('productionCompany') is-invalid @enderror" id="productionCompany" name="productionCompany" value="{{ old('productionCompany', optional($filledData)['productionCompany'] ?? $audition->company) }}">
                            <div class="invalid-feedback">@error('productionCompany') {{ $message }} @enderror</div>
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