@extends('layouts.front.app')
@section('title', 'Members')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('pageName', 'companies')
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-row justify-content-center px-2">
        <div class="col-sm-6">
            <div class="row justify-content-center g-0">
                <div class="col-sm-3">
                    <div class="row g-0 mb-3">
                        <div class="col-sm-6 col-6 px-1 text-center">
                            <label for="countrySelect" class="filter-label text-uppercase small">Country</label>
                            <select id="countrySelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0" aria-label="Country" onchange="filterList(this, 'c')">
                                <option value="">Country</option>
                                @if ($countries->isNotEmpty())
                                    @foreach ($countries as $country)
                                        @if(!empty(request('country')) && request('country') == $country->id) @php $select = 'selected' @endphp @else @php $select = null @endphp @endif
                                        <option value="{{ $country->id }}" {{ $select }}>{{ $country->country }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-sm-6 col-6 px-1 text-center">
                            <label for="serviceSelect" class="filter-label text-uppercase small">Field</label>
                            <select id="serviceSelect" class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0" aria-label="Skills" onchange="filterList(this, 's')">
                                <option value="">Field</option>
                                @if ($services->isNotEmpty())
                                    @php
                                        $containOther = false;
                                        $otherId= null;
                                    @endphp
                                    @foreach ($services as $service)
                                        @if(!empty(request('field_sector')) && request('field_sector') == $service->id) @php $select = 'selected' @endphp @else @php $select = null @endphp @endif
                                        @if ($service->services === "Other" || $service->services === "other")
                                            @php 
                                                $containOther = true;
                                                $otherId = $service->id;
                                            @endphp
                                            @php continue @endphp
                                        @endif
                                        <option value="{{ $service->id }}" {{ $select }}>{{ $service->services }}</option>
                                    @endforeach
                                    @if ($containOther === true)
                                        <option value="{{$otherId}}">Other</option>
                                    @endif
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
            <div class="row g-0">
                <div class="col-sm-12 px-2">
                    @if ($users->isNotEmpty())
                        @foreach ($users as $index => $user)
                            @if ($index % 4 == 0)
                                <div class="row g-0">
                                    @if (!empty($users[$index]))
                                        <div class="col-sm-3 col-12 user-card px-2 py-2">
                                            <div class="border border-2 border-header-gray">
                                                <div class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                    @if (!empty($users[$index]->image))
                                                        <img src="{{ asset('membersFile/' . base64_encode($users[$index]->id) . '/' . $users[$index]->image) }}" alt="Profile Photo" class="img-fluid">
                                                    @else
                                                        <img class="img-fluid" src="{{ asset('front_assets/images/'.$placeholderImage) }}"  alt="Profile Photo">
                                                    @endif
                                                </div>
                                                <div class="row g-0 px-3 py-2 info-panel">
                                                    @auth
                                                        @if (Auth::user()->id == $users[$index]->id)
                                                            @php $user_url = route('login') @endphp
                                                        @else
                                                            @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index]->id))]) @endphp
                                                        @endif
                                                    @endauth
    
                                                    @guest
                                                        @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index]->id))]) @endphp
                                                    @endguest
    
                                                    <a class="text-white text-decoration-none" href="{{ $user_url }}">
                                                        <span class="d-block text-uppercase user-name">{{ $users[$index]->name }}</span>
                                                        <span class="d-block text-capitalize user-skill">{{ Helper::service(json_decode($users[$index]->services)[0]) }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($users[$index + 1]))
                                        <div class="col-sm-3 col-12 user-card px-2 py-2">
                                            <div class="border border-2 border-header-gray">
                                                <div class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                    @if (!empty($users[$index + 1]->image))
                                                        <img src="{{ asset('membersFile/' . base64_encode($users[$index + 1]->id) . '/' . $users[$index + 1]->image) }}" alt="Profile Photo" class="img-fluid">
                                                    @else
                                                        <img class="img-fluid" src="{{ asset('front_assets/images/'.$placeholderImage) }}"  alt="Profile Photo">
                                                    @endif
                                                </div>
                                                <div class="row g-0 px-3 py-2 info-panel">
                                                    @auth
                                                        @if (Auth::user()->id == $users[$index + 1]->id)
                                                            @php $user_url = route('login') @endphp
                                                        @else
                                                            @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index + 1]->id))]) @endphp
                                                        @endif
                                                    @endauth
    
                                                    @guest
                                                        @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index + 1]->id))]) @endphp
                                                    @endguest
    
                                                    <a class="text-white text-decoration-none" href="{{ $user_url }}">
                                                        <span class="d-block text-uppercase user-name">{{ $users[$index + 1]->name }}</span>
                                                        <span class="d-block text-capitalize user-skill">{{ Helper::service(json_decode($users[$index + 1]->services)[0]) }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($users[$index + 2]))
                                        <div class="col-sm-3 col-12 user-card px-2 py-2">
                                            <div class="border border-2 border-header-gray">
                                                <div class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                    @if (!empty($users[$index + 2]->image))
                                                        <img src="{{ asset('membersFile/' . base64_encode($users[$index + 2]->id) . '/' . $users[$index + 2]->image) }}" alt="Profile Photo" class="img-fluid">
                                                    @else
                                                        <img class="img-fluid" src="{{ asset('front_assets/images/'.$placeholderImage) }}"  alt="Profile Photo">
                                                    @endif
                                                </div>
                                                <div class="row g-0 px-3 py-2 info-panel">
                                                    @auth
                                                        @if (Auth::user()->id == $users[$index + 2]->id)
                                                            @php $user_url = route('login') @endphp
                                                        @else
                                                            @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index + 2]->id))]) @endphp
                                                        @endif
                                                    @endauth
    
                                                    @guest
                                                        @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index + 2]->id))]) @endphp
                                                    @endguest
    
                                                    <a class="text-white text-decoration-none" href="{{ $user_url }}">
                                                        <span class="d-block text-uppercase user-name">{{ $users[$index + 2]->name }}</span>
                                                        <span class="d-block text-capitalize user-skill">{{ Helper::service(json_decode($users[$index + 2]->services)[0]) }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($users[$index + 3]))
                                        <div class="col-sm-3 col-12 user-card px-2 py-2">
                                            <div class="border border-2 border-header-gray">
                                                <div class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                    @if (!empty($users[$index + 3]->image))
                                                        <img src="{{ asset('membersFile/' . base64_encode($users[$index + 3]->id) . '/' . $users[$index + 3]->image) }}" alt="Profile Photo" class="img-fluid">
                                                    @else
                                                        <img class="img-fluid" src="{{ asset('front_assets/images/'.$placeholderImage) }}"  alt="Profile Photo">
                                                    @endif
                                                </div>
                                                <div class="row g-0 px-3 py-2 info-panel">
                                                    @auth
                                                        @if (Auth::user()->id == $users[$index + 3]->id)
                                                            @php $user_url = route('login') @endphp
                                                        @else
                                                            @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index + 3]->id))]) @endphp
                                                        @endif
                                                    @endauth
    
                                                    @guest
                                                        @php $user_url = route('login', ['id' => urlencode(base64_encode($users[$index + 3]->id))]) @endphp
                                                    @endguest
    
                                                    <a class="text-white text-decoration-none" href="{{ $user_url }}">
                                                        <span class="d-block text-uppercase user-name">{{ $users[$index + 3]->name }}</span>
                                                        <span class="d-block text-capitalize user-skill">{{ Helper::service(json_decode($users[$index + 3]->services)[0]) }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    @else
                        <p class="text-center mt-3 cine-text">No eligible member found.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>
    <div class="w-100 d-flex flex-row justify-content-center">
        {{ $users->links('vendor.pagination.simple-cine-afri') }}
    </div>
</div>
@endsection
@section('scripts')
    <script>
        const filterList = (elem, option) => {
            const url = "{{ route('service.list') }}";
            const inputVal = elem.value;

            let country = document.getElementById('countrySelect').value;
            let service = document.getElementById('serviceSelect').value;

            switch (option) {
                case 'c':
                    country = inputVal
                    break;
                case 's':
                    service = inputVal
                    break;
                default:
                    console.error('Invalid option type: ' + option + ' is used. Please use a valid option like \'c\' or \'s\'.')
                    break;
            }

            let url_str = url + "?country=" + country + "&field_sector=" + service;
            window.location.href = url_str;
        }
    </script>
@endsection
