@extends('layouts.front.app')
@section('title', 'Film & Television jobs')
@section('pageName', 'film & television jobs')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('styles')
    <style>
        .x-small {
            font-size: .775em;
        }
    </style>
@endsection
@section('content')
    <div class="row w-100 g-0">
        <div class="w-100 d-flex flex-row justify-content-center px-2">
            <div class="col-xl-8 col-lg-10 col-sm-12">
                <div class="row justify-content-center g-0">
                    <div class="col-lg-5 col-sm-7">
                        <div class="row g-0 mb-3">
                            <div class="col-sm-3 col-3 px-1 text-center">
                                <label for="skillSelect" class="filter-label text-uppercase x-small">Skill</label>
                                <select id="skillSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Skills" onchange="filterList(this, 's')">
                                    <option value="">Skill</option>
                                    @if ($skills->isNotEmpty())
                                        @php
                                            $containOther = false;
                                            $otherId= null;
                                        @endphp
                                        @foreach ($skills as $skill)
                                            @if ($skill->skills === "Other" || $skill->skills === "other")
                                                @php 
                                                    $containOther = true;
                                                    $otherId = $skill->id;
                                                @endphp
                                                @php continue @endphp
                                            @endif
                                            @if(!empty(request('skill')) && request('skill') == $skill->id) @php $select = 'selected' @endphp @else @php $select = null @endphp @endif
                                            <option value="{{ $skill->id }}" {{ $select }}>{{ $skill->skills }}</option>
                                        @endforeach
                                        @if ($containOther === true)
                                            <option value="{{$otherId}}" @if(!empty(request('skill')) && request('skill') == $otherId) selected @endif>Other</option>
                                        @endif
                                    @endif
                                </select>
                            </div>
                            <div class="col-sm-3 col-3 px-1 text-center">
                                <label for="countrySelect" class="filter-label text-uppercase x-small">Country</label>
                                <select id="countrySelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Country" onchange="filterList(this, 'c')">
                                    <option value="">Country</option>
                                    @if ($countries->isNotEmpty())
                                        @foreach ($countries as $country)
                                            @if(!empty(request('country')) && request('country') == $country->id) @php $select = 'selected' @endphp @else @php $select = null @endphp @endif
                                            <option value="{{ $country->id }}" {{ $select }}>{{ $country->country }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-sm-3 col-3 px-1 text-center">
                                <label for="durationSelect" class="filter-label text-uppercase x-small">Duration</label>
                                <select id="durationSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Fee Type" onchange="filterList(this, 'd')">
                                    <option value="">Duration</option>
                                    <option value="1" {{ (!empty(request('duration')) && request('duration') == '1') ? 'selected' : null }}>One-Off</option>
                                    <option value="2" {{ (!empty(request('duration')) && request('duration') == '2') ? 'selected' : null }}>Ongoing</option>
                                    <option value="3" {{ (!empty(request('duration')) && request('duration') == '3') ? 'selected' : null }}>Permanent</option>
                                    <option value="4" {{ (!empty(request('duration')) && request('duration') == '4') ? 'selected' : null }}>Part-Time</option>
                                </select>
                            </div>
                            <div class="col-sm-3 col-3 px-1 text-center">
                                <label for="feeSelect" class="filter-label text-uppercase x-small">Fee Type</label>
                                <select id="feeSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Fee Type" onchange="filterList(this, 'f')">
                                    <option value="">Fee Type</option>
                                    <option value="1" {{ (!empty(request('fee_type')) && request('fee_type') == '1') ? 'selected' : null }}>Paid</option>
                                    <option value="2" {{ (!empty(request('fee_type')) && request('fee_type') == '2') ? 'selected' : null }}>Deferred</option>
                                    <option value="3" {{ (!empty(request('fee_type')) && request('fee_type') == '3') ? 'selected' : null }}>Profit Share</option>
                                    <option value="4" {{ (!empty(request('fee_type')) && request('fee_type') == '4') ? 'selected' : null }}>Low-Pay</option>
                                    <option value="5" {{ (!empty(request('fee_type')) && request('fee_type') == '5') ? 'selected' : null }}>Expenses Only</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-100 d-flex flex-row justify-content-center th-container">
            <div class="col-xl-7 col-lg-8 col-sm-7 mt-2 mb-5">
                <div class="row g-0">
                    <div class="col-sm-12 px-2">
                        @if ($jobs->isNotEmpty())
                            <div class="d-flex flex-column p-4" style="background: #f5f5f5;">
                                @foreach ($jobs as $index => $job)
                                    @if ($index > 0) @php $border = "border-top border-orange" @endphp @else @php $border = null @endphp @endif
                                    <div class="px-3 pb-1 pt-2 post-container {{ $border }}">
                                        <h4 class="post-title text-uppercase"><a href="{{ route('jobs.job', ['slug' => $job->slug]) }}">{{ $job->title }}</a></h4>
                                        <p class="post-info">
                                            <strong>Location:</strong> {{ $job->location }}, {{ Helper::country($job->country) }}
                                            / <strong>Duration:</strong> {{ Helper::duration($job->duration) }} 
                                            / <strong>Start Date:</strong> {{ date('j M, Y', strtotime($job->start_date)) }}
                                            / <strong>Fee Type:</strong>
                                            @foreach (json_decode($job->fee_type) as $key => $fee)
                                                @if ($key > 0)
                                                    , {{ Helper::projectType($fee) }}
                                                @else
                                                    {{ Helper::projectType($fee) }}
                                                @endif
                                            @endforeach
                                            @if(!empty($job->director))
                                                / <strong>Director:</strong> <em><span class="text-orange">{{ $job->director }}</span></em>
                                            @endif
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="d-flex flex-column p-4 text-center">
                                <p class="cine-text">No jobs available.</p>
                            </div>
                        @endif
                        @auth
                            <div class="w-100 d-flex flex-row justify-content-end mt-4">
                                <a class="btn btn-orange text-uppercase" href="{{ route('post.film.tv') }}">Post a free job add</a>
                            </div>
                        @endauth
                        <div class="w-100 d-flex flex-row justify-content-center mt-4">
                            {{ $jobs->links('vendor.pagination.simple-cine-afri') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        "use strict"
        const filterList = (elem, option) => {
            const url = "{{ route('jobs.list') }}";
            const inputVal = elem.value;

            let skill = document.getElementById('skillSelect').value;
            let country = document.getElementById('countrySelect').value;
            let duration = document.getElementById('durationSelect').value;
            let fee = document.getElementById('feeSelect').value;

            switch (option) {
                case 'c':
                    country = inputVal
                    break;
                case 's':
                    skill = inputVal
                    break;
                case 'd':
                    duration = inputVal
                    break;
                case 'f':
                    fee = inputVal
                    break;
                default:
                    console.error('Invalid option type: ' + option + ' is used. Please use a valid option like \'c\', \'s\', \'d\' or \'f\'.')
                    break;
            }

            let url_str = url + "?skill=" + skill + "&country="  + country + "&duration=" + duration +"&fee_type=" + fee;
            window.location.href = url_str;
        }
    </script>
@endsection