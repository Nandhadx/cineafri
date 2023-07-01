@extends('layouts.front.app')
@section('title', 'Notices')
@section('pageName', 'notices')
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
                                <label for="catSelect" class="filter-label text-uppercase x-small">Category</label>
                                <select id="catSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Month" onchange="filterList(this, 'm')">
                                    <option value="">Select Category</option>
                                    @if ($noticeCategories->isNotEmpty())
                                        @foreach ($noticeCategories as $category)
                                            <option value="{{ $category->id }}" {{ (!empty(request('category')) && request('category') == $category->id) ? 'selected' : null }}>{{ $category->categoryName }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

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
                                <label for="dateSelect" class="filter-label text-uppercase x-small">Posted</label>
                                <select id="dateSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0 pe-4" aria-label="Year" onchange="filterList(this, 'y')">
                                    <option value="">--</option>
                                    <option value="{{ date('d-m-Y') }}" {{ (!empty(request('date')) && request('date') == date('d-m-Y')) ? 'selected' : null }}>Today</option>
                                    <option value="{{ date('d-m-Y', strtotime('-1 days')) }}" {{ (!empty(request('date')) && request('date') == date('d-m-Y', strtotime('-1 days'))) ? 'selected' : null }}>Yesterday</option>
                                    <option value="{{ date('d-m-Y', strtotime('-7 days')) }}" {{ (!empty(request('date')) && request('date') == date('d-m-Y', strtotime('-7 days'))) ? 'selected' : null }}>Last 7 days</option>
                                    <option value="{{ date('d-m-Y', strtotime('-14 days')) }}" {{ (!empty(request('date')) && request('date') == date('d-m-Y', strtotime('-14 days'))) ? 'selected' : null }}>Last 14 days</option>
                                    <option value="{{ date('d-m-Y', strtotime('-30 days')) }}" {{ (!empty(request('date')) && request('date') == date('d-m-Y', strtotime('-30 days'))) ? 'selected' : null }}>Last 30 days</option>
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
                        @if ($notices->isNotEmpty())
                            <div class="d-flex flex-column p-4" style="background: #e4f8ff;">
                                @foreach ($notices as $index => $notice)
                                    @if ($index > 0) @php $border = "border-top border-gray" @endphp @else @php $border = null @endphp @endif
                                    <div class="px-3 pb-1 pt-2 post-container {{ $border }}">
                                        <h4 class="post-title text-uppercase"><a href="{{ route('notice.notice', ['slug' => $notice->slug]) }}">{{ $notice->topic }}</a></h4>
                                        <p class="post-info">
                                            <strong>Location:</strong> {{ Helper::country($notice->country) }}
                                            / <strong>Date:</strong> {{ date('j M, Y', strtotime($notice->created_at)) }}
                                            / <strong>Posted By:</strong> <em><span class="text-orange">{{ $notice->user->username }}</span></em>
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="d-flex flex-column p-4 text-center">
                                <p class="cine-text">No notices are available.</p>
                            </div>
                        @endif
                        @auth
                            <div class="w-100 d-flex flex-row justify-content-end mt-4">
                                <a class="btn btn-orange text-uppercase" href="{{ route('post.notice') }}">Post a free notice</a>
                            </div>
                        @endauth
                        <div class="w-100 d-flex flex-row justify-content-center mt-4">
                            {{ $notices->links('vendor.pagination.simple-cine-afri') }}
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
            const url = "{{ route('notices.list') }}";
            const inputVal = elem.value;

            let category = document.getElementById('catSelect').value;
            let country = document.getElementById('countrySelect').value;
            let date = document.getElementById('dateSelect').value;

            switch (option) {
                case 't':
                    category = inputVal
                    break;
                case 'c':
                    country = inputVal
                    break;
                case 'd':
                    date = inputVal
                    break;
                default:
                    console.error('Invalid option type: ' + option + ' is used. Please use a valid option like \'t\', \'c\' or \'d\'.')
                    break;
            }

            let url_str = url + "?category="  + category + "&country=" + country +"&date=" + date;
            window.location.href = url_str;
        }
    </script>
@endsection