@extends('layouts.front.app')
@section('title', 'Casting Call & Auditions')
@section('pageName', 'casting call & auditions')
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
            <div class="col-sm-6">
                <div class="row justify-content-center g-0">
                    <div class="col-xl-5 col-lg-6 col-sm-10 col-12">
                        <div class="row g-0 mb-3">
                            <div class="col-sm-4 col-4 px-sm-1 text-center">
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
                            <div class="col-sm-4 col-4 px-sm-1 text-center">
                                <label for="monthSelect" class="filter-label text-uppercase x-small">Month</label>
                                <select id="monthSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Month" onchange="filterList(this, 'm')">
                                    <option value="">Month</option>
                                    @for ($i = 1; $i < 13; $i++)
                                        @if(!empty(request('month')) && request('month') == $i) @php $select = 'selected' @endphp @else @php $select = null @endphp @endif
                                        <option value="{{ $i }}" {{ $select }}>{{ date('M', strtotime('01.' . $i . '.' . date('Y'))) }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-sm-4 col-4 px-sm-1 text-center">
                                <label for="yearSelect" class="filter-label text-uppercase x-small">Year</label>
                                <select id="yearSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Year" onchange="filterList(this, 'y')">
                                    <option value="">Year</option>
                                    @for ($i = date('Y'); $i < (date('Y') + 11); $i++)
                                        @if(!empty(request('year')) && request('year') == $i) @php $select = 'selected' @endphp @else @php $select = null @endphp @endif
                                        <option value="{{ $i }}" {{ $select }}>{{ $i }}</option>
                                    @endfor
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
                        @if ($auditions->isNotEmpty())
                            <div class="d-flex flex-column p-4" style="background: #fff3ef;">
                                @foreach ($auditions as $index => $audition)
                                    @if ($index > 0) @php $border = "border-top border-orange" @endphp @else @php $border = null @endphp @endif
                                    <div class="px-3 pb-1 pt-2 post-container {{ $border }}">
                                        <h4 class="post-title text-uppercase"><a href="{{ route('auditions.audition', ['slug' => $audition->slug]) }}">{{ $audition->title }}</a></h4>
                                        <p class="post-info">
                                            <strong>Location:</strong> {{ $audition->city }}, {{ Helper::country($audition->country) }}
                                            / <strong>Date:</strong> {{ date('j M, Y', strtotime($audition->date)) }}
                                            @if(!empty($audition->director))
                                                / <strong>Director:</strong> <em><span class="text-orange">{{ $audition->director }}</span></em>
                                            @endif
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="d-flex flex-column p-4 text-center">
                                <p class="cine-text">No casting calls & auditions are available.</p>
                            </div>
                        @endif
                        @auth
                            <div class="w-100 d-flex flex-row justify-content-end mt-4">
                                <a class="btn btn-orange text-uppercase" href="{{ route('post.casting.audition') }}">Post a casting/audition</a>
                            </div>
                        @endauth
                        <div class="w-100 d-flex flex-row justify-content-center mt-4">
                            {{ $auditions->links('vendor.pagination.simple-cine-afri') }}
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
            const url = "{{ route('auditions.list') }}";
            const inputVal = elem.value;

            let country = document.getElementById('countrySelect').value;
            let month = document.getElementById('monthSelect').value;
            let year = document.getElementById('yearSelect').value;

            switch (option) {
                case 'c':
                    country = inputVal
                    break;
                case 'm':
                    month = inputVal
                    break;
                case 'y':
                    year = inputVal
                    break;
                default:
                    console.error('Invalid option type: ' + option + ' is used. Please use a valid option like \'c\', \'m\' or \'y\'.')
                    break;
            }

            let url_str = url + "?country="  + country + "&month" + month +"&year=" + year;
            window.location.href = url_str;
        }
    </script>
@endsection