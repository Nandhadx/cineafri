@extends('layouts.front.app')
@section('title', 'Members')
@section('meta')
    <meta name="description"
        content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('pageName', 'members')
@section('content')
    <style type="text/css">
        .position-relative {

            display: none !important;
        }

    </style>
    <div class="row w-100 g-0">
        <div class="w-100 d-flex flex-row justify-content-center px-2">
            <div class="col-sm-6">
            </div>
        </div>
        <div class="w-100 d-flex flex-row justify-content-center px-2">
            <div class="col-sm-6">
                <div class="row justify-content-center g-0">
                    <div class="col-lg-7 col-sm-9 col-12">
                        <div class="row g-0 mb-3">
                            <div class="row border-menu"
                                style="
                            border: 1px solid #ff7a4d;
                            border-radius: 10px;
                            padding: 0px;
                        ">
                                <div class="col-sm-3 col-3 px-1 text-center"
                                    style="background-color: #ff7a4d;
                         border-radius: 10px 0px 0px 10px;">
                                    <p style="padding: 0;margin:0;color:#fff;
                         line-height: 27px;">
                                        Filter</p>
                                </div>
                                <div id="cSelect" class="col-sm-3 col-3 px-1 text-center ">
                                    <label for="countrySelect" class="filter-label text-uppercase small">Country</label>
                                    <select id="countrySelect"
                                        class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0"
                                        aria-label="Country" onchange="filterList(this, 'c')">
                                        <option value="">Country</option>
                                        @if ($countries->isNotEmpty())
                                            @foreach ($countries as $country)
                                                @if (!empty(request('country')) && request('country') == $country->id)
                                                    @php $select = 'selected' @endphp
                                                @else
                                                    @php $select = null @endphp
                                                @endif
                                                <option value="{{ $country->id }}" {{ $select }}>
                                                    {{ $country->country }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-3 col-3 px-1 text-center">
                                    <label for="skillSelect" class="filter-label text-uppercase small">Skill</label>
                                    <select id="skillSelect"
                                        class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0"
                                        aria-label="Skills" onchange="filterList(this, 's')">
                                        <option value="">Skill</option>
                                        @if ($skills->isNotEmpty())
                                            @php
                                                $containOther = false;
                                                $otherId = null;
                                            @endphp
                                            @foreach ($skills as $skill)
                                                @if (!empty(request('skill')) && request('skill') == $skill->id)
                                                    @php $select = 'selected' @endphp
                                                @else
                                                    @php $select = null @endphp
                                                @endif
                                                @if ($skill->skills === 'Other' || $skill->skills === 'other')
                                                    @php
                                                        $containOther = true;
                                                        $otherId = $skill->id;
                                                    @endphp
                                                    @php continue @endphp
                                                @endif
                                                <option value="{{ $skill->id }}" {{ $select }}>{{ $skill->skills }}
                                                </option>
                                            @endforeach
                                            @if ($containOther === true)
                                                <option value="{{ $otherId }}">Other</option>
                                            @endif
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-3 col-3 px-1 text-center">
                                    <label for="feeSelect" class="filter-label text-uppercase small">Fee Type</label>
                                    <select id="feeSelect"
                                        class="form-select form-select-sm filter-select d-inline border-0 shadow-none ps-0"
                                        aria-label="Fee Type" onchange="filterList(this, 'f')">
                                        <option value="">Fee Type</option>
                                        <option value="1"
                                            {{ !empty(request('fee_type')) && request('fee_type') == '1' ? 'selected' : null }}>
                                            Paid</option>
                                        <option value="2"
                                            {{ !empty(request('fee_type')) && request('fee_type') == '2' ? 'selected' : null }}>
                                            Deferred</option>
                                        <option value="3"
                                            {{ !empty(request('fee_type')) && request('fee_type') == '3' ? 'selected' : null }}>
                                            Profit Share</option>
                                        <option value="4"
                                            {{ !empty(request('fee_type')) && request('fee_type') == '4' ? 'selected' : null }}>
                                            Low-Pay</option>
                                        <option value="5"
                                            {{ !empty(request('fee_type')) && request('fee_type') == '5' ? 'selected' : null }}>
                                            Expenses Only</option>
                                    </select>
                                </div>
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
                                @if ($index % 5 == 0)
                                    <div class="row g-0">
                                        @if (!empty($users[$index]))
                                            <div class="col-sm-2 col-12 user-card px-2 py-2">
                                                <div class="border border-2 border-header-gray">
                                                    <div
                                                        class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                        @if (!empty($users[$index]->image))
                                                            <img src="{{ asset('membersFile/' . base64_encode($users[$index]->id) . '/' . $users[$index]->image) }}"
                                                                alt="Profile Photo" class="img-fluid">
                                                        @else
                                                            <img class="img-fluid"
                                                                src="{{ asset('front_assets/images/' . $placeholderImage) }}"
                                                                alt="Profile Photo">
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

                                                        <a class="text-white text-decoration-none"
                                                            href="{{ $user_url }}">
                                                            <span
                                                                class="d-block text-uppercase user-name">{{ $users[$index]->name }}</span>
                                                            <span
                                                                class="d-block text-capitalize user-skill">{{ Helper::skill(optional(json_decode($users[$index]->skills))[0]) }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!empty($users[$index + 1]))
                                            <div class="col-sm-2 col-12 user-card px-2 py-2">
                                                <div class="border border-2 border-header-gray">
                                                    <div
                                                        class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                        @if (!empty($users[$index + 1]->image))
                                                            <img src="{{ asset('membersFile/' . base64_encode($users[$index + 1]->id) . '/' . $users[$index + 1]->image) }}"
                                                                alt="Profile Photo" class="img-fluid">
                                                        @else
                                                            <img class="img-fluid"
                                                                src="{{ asset('front_assets/images/' . $placeholderImage) }}"
                                                                alt="Profile Photo">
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

                                                        <a class="text-white text-decoration-none"
                                                            href="{{ $user_url }}">
                                                            <span
                                                                class="d-block text-uppercase user-name">{{ $users[$index + 1]->name }}</span>
                                                            <span
                                                                class="d-block text-capitalize user-skill">{{ Helper::skill(optional(json_decode($users[$index + 1]->skills))[0]) }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!empty($users[$index + 2]))
                                            <div class="col-sm-2 col-12 user-card px-2 py-2">
                                                <div class="border border-2 border-header-gray">
                                                    <div
                                                        class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                        @if (!empty($users[$index + 2]->image))
                                                            <img src="{{ asset('membersFile/' . base64_encode($users[$index + 2]->id) . '/' . $users[$index + 2]->image) }}"
                                                                alt="Profile Photo" class="img-fluid">
                                                        @else
                                                            <img class="img-fluid"
                                                                src="{{ asset('front_assets/images/' . $placeholderImage) }}"
                                                                alt="Profile Photo">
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

                                                        <a class="text-white text-decoration-none"
                                                            href="{{ $user_url }}">
                                                            <span
                                                                class="d-block text-uppercase user-name">{{ $users[$index + 2]->name }}</span>
                                                            <span
                                                                class="d-block text-capitalize user-skill">{{ Helper::skill(optional(json_decode($users[$index + 2]->skills))[0]) }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!empty($users[$index + 3]))
                                            <div class="col-sm-2 col-12 user-card px-2 py-2">
                                                <div class="border border-2 border-header-gray">
                                                    <div
                                                        class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                        @if (!empty($users[$index + 3]->image))
                                                            <img src="{{ asset('membersFile/' . base64_encode($users[$index + 3]->id) . '/' . $users[$index + 3]->image) }}"
                                                                alt="Profile Photo" class="img-fluid">
                                                        @else
                                                            <img class="img-fluid"
                                                                src="{{ asset('front_assets/images/' . $placeholderImage) }}"
                                                                alt="Profile Photo">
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

                                                        <a class="text-white text-decoration-none"
                                                            href="{{ $user_url }}">
                                                            <span
                                                                class="d-block text-uppercase user-name">{{ $users[$index + 3]->name }}</span>
                                                            <span
                                                                class="d-block text-capitalize user-skill">{{ Helper::skill(optional(json_decode($users[$index + 3]->skills))[0]) }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!empty($users[$index]))
                                            <div class="col-sm-2 col-12 user-card px-2 py-2">
                                                <div class="border border-2 border-header-gray">
                                                    <div
                                                        class="row g-0 align-items-start border border-5 border-bottom-0 border-white">
                                                        @if (!empty($users[$index]->image))
                                                            <img src="{{ asset('membersFile/' . base64_encode($users[$index]->id) . '/' . $users[$index]->image) }}"
                                                                alt="Profile Photo" class="img-fluid">
                                                        @else
                                                            <img class="img-fluid"
                                                                src="{{ asset('front_assets/images/' . $placeholderImage) }}"
                                                                alt="Profile Photo">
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

                                                        <a class="text-white text-decoration-none"
                                                            href="{{ $user_url }}">
                                                            <span
                                                                class="d-block text-uppercase user-name">{{ $users[$index]->name }}</span>
                                                            <span
                                                                class="d-block text-capitalize user-skill">{{ Helper::skill(optional(json_decode($users[$index]->skills))[0]) }}</span>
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
            const url = "{{ route('member.list') }}";
            const inputVal = elem.value;

            let country = document.getElementById('countrySelect').value;
            let skill = document.getElementById('skillSelect').value;
            let fee = document.getElementById('feeSelect').value;

            switch (option) {
                case 'c':
                    country = inputVal
                    break;
                case 's':
                    skill = inputVal
                    break;
                case 'f':
                    fee = inputVal
                    break;
                default:
                    console.error('Invalid option type: ' + option +
                        ' is used. Please use a valid option like \'c\', \'s\' or \'f\'.')
                    break;
            }

            let url_str = url + "?country=" + country + "&skill=" + skill + "&fee_type=" + fee;
            window.location.href = url_str;
        }
        var cSelect = document.getElementById("cSelect");
var countrySelect = document.getElementById("countrySelect");

cSelect.addEventListener("mouseover", function() {
    // Add a CSS class to countrySelect on hover
    countrySelect.classList.add("hovered");
});

cSelect.addEventListener("mouseout", function() {
    // Remove the CSS class from countrySelect when hover ends
    countrySelect.classList.remove("hovered");
});
    </script>
@endsection
