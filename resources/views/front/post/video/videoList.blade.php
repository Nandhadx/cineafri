@extends('layouts.front.app')
@section('title', 'Videos')
@section('pageName', 'videos')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('styles')
    <style>
        .x-small {
            font-size: .899rem;
        }
        .thub-link {
            color: #212529;
        }
        .thub-link:hover {
            color: #828691;
        }
        .row-border-color {
            border-color: #9d9d9c !important;
        }
        .text-dark-orange {
            color: #f25c26;
        }
    </style>
@endsection
@section('content')
    <div class="row w-100 g-0">
        <div class="w-100 d-flex flex-row justify-content-center px-2">
            <div class="col-sm-6">
                <div class="row justify-content-center g-0">
                    <div class="col-xl-5 col-lg-6 col-sm-10 col-12">
                        <div class="row g-0 mb-3">
                            <div class="col-12 px-sm-1 text-center">
                                <label for="typeSelect" class="filter-label text-uppercase x-small">Type of video</label>
                                <select id="typeSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Month" onchange="filterList(this)">
                                    <option value="">Select Category</option>
                                    @if ($videoTypes->isNotEmpty())
                                        @foreach ($videoTypes as $type)
                                            <option value="{{ $type->id }}" {{ (!empty(request('type')) && request('type') == $type->id) ? 'selected' : null }}>{{ $type->typeName }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-100 d-flex flex-row justify-content-center th-container">
            <div class="col-sm-10 mt-2 mb-5">
                @if(session('success'))
                    <div class="alert alert-success cine-alert d-flex align-items-center alert-dismissible fade show" role="alert">
                        <span class="d-block me-2"><i class="bi bi-check-circle-fill"></i></i></span>
                        <div>
                            {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($videos->isNotEmpty())
                    @foreach ($videos as $index => $video)
                        @if ($index % 4 === 0)
                            <div class="row g-0 pt-4 pb-5">
                                <div class="col-xl-3 col-md-6 col-12 px-3">
                                    @if (!empty($videos[$index]))
                                        <x-front.post-video-thumbnail url="{{ $videos[$index]->url }}" slug="{{ $videos[$index]->slug }}" title="{{ $videos[$index]->title }}"  credit="{{ $videos[$index]->director }}" />
                                    @endif
                                </div>

                                <div class="col-xl-3 col-md-6 col-12 px-3">
                                    @if (!empty($videos[$index + 1]))
                                        <x-front.post-video-thumbnail url="{{ $videos[$index + 1]->url }}" slug="{{ $videos[$index + 1]->slug }}" title="{{ $videos[$index + 1]->title }}"  credit="{{ $videos[$index + 1]->director }}" />
                                    @endif
                                </div>

                                <div class="col-xl-3 col-md-6 col-12 px-3">
                                    @if (!empty($videos[$index + 2]))
                                        <x-front.post-video-thumbnail url="{{ $videos[$index + 2]->url }}" slug="{{ $videos[$index + 2]->slug }}" title="{{ $videos[$index + 2]->title }}"  credit="{{ $videos[$index + 2]->director }}" />
                                    @endif
                                </div>

                                <div class="col-xl-3 col-md-6 col-12 px-3">
                                    @if (!empty($videos[$index + 3]))
                                        <x-front.post-video-thumbnail url="{{ $videos[$index + 3]->url }}" slug="{{ $videos[$index + 3]->slug }}" title="{{ $videos[$index + 3]->title }}"  credit="{{ $videos[$index + 3]->director }}" />
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="row g-0">
                        <div class="col-sm-12 px-2">
                            <div class="d-flex flex-column p-4 text-center">
                                <p class="cine-text">No videos are available.</p>
                            </div>
                        </div>
                    </div>
                @endif
                @auth
                    <div class="w-100 d-flex flex-row justify-content-end mt-4">
                        <a class="btn btn-orange text-uppercase" href="{{ route('post.video') }}">Post a video</a>
                    </div>
                @endauth
                <div class="w-100 d-flex flex-row justify-content-center mt-4">
                    {{ $videos->links('vendor.pagination.simple-cine-afri') }}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        "use strict"
        const filterList = (elem) => {
            const url = "{{ route('video.list') }}";
            const inputVal = elem.value;

            let type = inputVal;
            let url_str = url + "?type="  + type;
            window.location.href = url_str;
        }
    </script>
@endsection