
@extends('layouts.front.variantColor')
@section('title', 'Edit Video')
@section('pageName', 'edit video')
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
                                @if (Helper::isVideoFromYT($filledData['videoUrl']))
                                    @php
                                        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $filledData['videoUrl'], $match);
                                        $videoId = optional($match)[1];
                                    @endphp
                                    <iframe width="100%" height="500" src="https://www.youtube.com/embed/{{ $videoId }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                @endif

                                @if (Helper:: isVideoFromVimeo($filledData['videoUrl']))
                                    @php
                                        $urlParts = explode("/", parse_url($filledData['videoUrl'], PHP_URL_PATH));
                                        $videoId = (int)$urlParts[count($urlParts) - 1];
                                    @endphp
                                    <iframe src="https://player.vimeo.com/video/{{ $videoId }}" width="100%" height="500" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                                @endif
                                <br>
                                <h4 style="font-family: 'Futura Medium'; color: #ff8181;" class="text-center">{{ $filledData['title'] }}</h4>
                                <span class="post-desc">{!! $filledData['description'] !!}</span>
                                <p class="post-info">
                                    <strong><span class="text-uppercase">Writer:</span></strong> {{ $filledData['writer'] }}<br>
                                    <strong><span class="text-uppercase">Producer:</span></strong> {{ $filledData['producer'] }}<br>
                                    <strong><span class="text-uppercase">Director:</span></strong> {{ $filledData['director'] }}<br>
                                    <strong><span class="text-uppercase">Film Company:</span></strong> {{ $filledData['company'] }}<br>
                                    <strong><span class="text-uppercase">Editor:</span></strong> {{ $filledData['editor'] }}<br>
                                    <strong><span class="text-uppercase">Soundman:</span></strong> {{ $filledData['soundman'] }}<br>
                                    <strong><span class="text-uppercase">Sound-Post / Design:</span></strong> {{ $filledData['sound_post_or_design'] }}<br>
                                    <strong><span class="text-uppercase">Composer:</span></strong> {{ $filledData['composer'] }}<br>
                                    <strong><span class="text-uppercase">Executive Producer:</span></strong> {{ $filledData['executive_producer'] }}<br>
                                    <strong><span class="text-uppercase">Date of Production:</span></strong> {{ date('d/m/Y', strtotime($filledData['dop'])) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endisset
        <div class="col-xl-5 col-lg-7 col-sm-7">
            <div class="card form-contianer w-100 mb-5" style="background: #777;">
                <div class="card-body p-2">
                    <form class="form-bg p-sm-5 p-4" method="post" action="{{ route('edit.video', request()->route()->parameters()) }}" style="background: #fff;">
                        <x-front.post-form-warning />
                        @csrf
                        <div class="mb-3 row g-0">
                            <label for="title" class="form-label text-uppercase text-dark">Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', optional($filledData)['title'] ?? $video->title) }}">
                            <div class="invalid-feedback">@error('title') {{ $message }} @enderror</div>
                        </div>
                        <div class="mb-3 row g-0">
                            <label for="typeOfFilm" class="form-label text-uppercase text-dark">Type of Film/Video *</label>
                            <select class="form-select @error('typeOfFilm') is-invalid @enderror" name="typeOfFilm" id="typeOfFilm">
                                <option value="">Select Category</option>
                                @if ($videoTypes->isNotEmpty())
                                    @foreach ($videoTypes as $type)
                                        <option value="{{ $type->id }}" {{ (old('typeOfFilm', optional($filledData)['typeOfFilm'] ?? $video->type) == $type->id) ? 'selected' : null }}>{{ $type->typeName }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="invalid-feedback">@error('typeOfFilm') {{ $message }} @enderror</div>
                        </div>

                        <script src="{{ asset('vendor/ckeditor5/build/ckeditor.js') }}"></script>
                        <div class="mb-3 row g-0">
                            <label for="description" class="form-label text-uppercase text-dark">Description *</label>
                            <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', optional($filledData)['description'] ?? $video->description) }}</textarea>
                            <div class="invalid-feedback">@error('description') {{ $message }} @enderror</div>
                        </div>
                        <x-front.post-editor-script target="description" />
                        <div class="mb-3 row g-0">
                            <label for="runningTime" class="form-label text-uppercase text-dark">RUNNING TIME</label>
                            <input type="type" class="form-control @error('runningTime') is-invalid @enderror" id="runningTime" name="runningTime" placeholder="hh:mm:ss"value="{{ old('runningTime', optional($filledData)['runningTime'] ?? $video->running_time) }}">
                            <div class="invalid-feedback">@error('runningTime') {{ $message }} @enderror</div>
                        </div>
                        <div class="mb-3 row g-0">
                            <label for="filmFormat" class="form-label text-uppercase text-dark">FILM FORMAT</label>
                            <input type="text" class="form-control @error('filmFormat') is-invalid @enderror" id="filmFormat" name="filmFormat" value="{{ old('filmFormat', optional($filledData)['filmFormat'] ?? $video->film_format) }}">
                            <div class="invalid-feedback">@error('filmFormat') {{ $message }} @enderror</div>
                        </div>
                        <div class="mb-3 row g-0">
                            <label for="videoURL" class="form-label text-uppercase text-dark">Youtube/Vimeo URL *</label>
                            <input type="url" class="form-control @error('videoUrl') is-invalid @enderror" id="videoURL" name="videoUrl" value="{{ old('videoUrl', optional($filledData)['videoUrl'] ?? $video->url) }}">
                            <div class="invalid-feedback">@error('videoUrl') {{ $message }} @enderror</div>
                        </div>
                        <div class="mb-3 row g-0">
                            <label for="writer" class="form-label text-uppercase text-dark">Writer</label>
                            <input type="text" class="form-control @error('writer') is-invalid @enderror" id="writer" name="writer" value="{{ old('writer', optional($filledData)['writer'] ?? $video->writer) }}">
                            <div class="invalid-feedback">@error('writer') {{ $message }} @enderror</div>
                        </div>
                        <div class="mb-3 row g-0">
                            <label for="producer" class="form-label text-uppercase text-dark">Producer</label>
                            <input type="text" class="form-control @error('producer') is-invalid @enderror" id="producer" name="producer" value="{{ old('producer', optional($filledData)['producer'] ?? $video->producer) }}">
                            <div class="invalid-feedback">@error('producer') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="producer" class="form-label text-uppercase text-dark">Director</label>
                            <input type="text" class="form-control @error('director') is-invalid @enderror" id="director" name="director" value="{{ old('director', optional($filledData)['director'] ?? $video->director) }}">
                            <div class="invalid-feedback">@error('director') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="company" class="form-label text-uppercase text-dark">Film Company</label>
                            <input type="text" class="form-control @error('company') is-invalid @enderror" id="company" name="company" value="{{ old('company', optional($filledData)['company'] ?? $video->company) }}">
                            <div class="invalid-feedback">@error('company') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="editor" class="form-label text-uppercase text-dark">Editor</label>
                            <input type="text" class="form-control @error('editor') is-invalid @enderror" id="editor" name="editor" value="{{ old('editor', optional($filledData)['editor'] ?? $video->editor) }}">
                            <div class="invalid-feedback">@error('editor') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="soundman" class="form-label text-uppercase text-dark">Soundman</label>
                            <input type="text" class="form-control @error('soundman') is-invalid @enderror" id="soundman" name="soundman" value="{{ old('soundman', optional($filledData)['soundman'] ?? $video->soundman) }}">
                            <div class="invalid-feedback">@error('soundman') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="sound_post_or_design" class="form-label text-uppercase text-dark">Sound-Post / Design</label>
                            <input type="text" class="form-control @error('sound_post_or_design') is-invalid @enderror" id="sound_post_or_design" name="sound_post_or_design" value="{{ old('sound_post_or_design', optional($filledData)['sound_post_or_design'] ?? $video->sound_post_or_design) }}">
                            <div class="invalid-feedback">@error('sound_post_or_design') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="composer" class="form-label text-uppercase text-dark">Composer</label>
                            <input type="text" class="form-control @error('composer') is-invalid @enderror" id="composer" name="composer" value="{{ old('composer', optional($filledData)['composer'] ?? $video->composer) }}">
                            <div class="invalid-feedback">@error('composer') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="executive_producer" class="form-label text-uppercase text-dark">Executive Producer</label>
                            <input type="text" class="form-control @error('executive_producer') is-invalid @enderror" id="executive_producer" name="executive_producer" value="{{ old('executive_producer', optional($filledData)['executive_producer'] ?? $video->executive_producer) }}">
                            <div class="invalid-feedback">@error('executive_producer') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0">
                            <label for="dop" class="form-label text-uppercase text-dark">Date of production</label>
                            @if(!empty(old('dop', optional($filledData)['dop'] ?? $video->dop))) 
                                @php $date = old('dop', optional($filledData)['dop'] ?? $video->dop) @endphp 
                            @else
                                @php $date = date('Y-m-d') @endphp 
                            @endif

                            <input type="date" class="form-control @error('dop') is-invalid @enderror" id="dop" name="dop" value="{{ $date }}">
                            <div class="invalid-feedback">@error('dop') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0 justify-content-start">
                            <div class="form-check">
                                @if(old('confirmation', optional($filledData)['confirmation'])) @php $check = "checked" @endphp @else @php $check = null @endphp @endif
                                <input class="form-check-input @error('confirmation') is-invalid @enderror" type="checkbox" name="confirmation" value="yes" id="confirmation" {{ $check }}>
                                <label class="form-check-label text-uppercase text-dark" for="confirmation">
                                    I have the right/authority to share this video on cineafric.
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