@extends('layouts.front.variantColor')
@section('title', $user->username ?? auth()->user()->username)
@section('meta')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('styles')
    <link rel="stylesheet" href="{{ asset('vendor/tag-picker-main/index.min.css') }}">
    <style>
        .tag-picker {
            border: 1px solid #ced4da;
            border-radius: .25rem !important;
        }

        .tag-picker__tag {
            background: #ff8181;
            font-family: 'Futura Light BT';
        }

        .tag-picker__text {
            background: unset;
        }

        .tag-picker__tag--mark {
            background: #dc3545;
            color: #fff;
        }
        .ck.ck-editor {
            width: 100% !important;
            font-family: 'Antonio Regular'
        }
        .ck-editor__editable_inline {
            min-height: 200px;
        }
    </style>
@endsection
@section('pageName')
    @if($user->is_company == 1)
        business details
    @else
        personal details
    @endif
@endsection
@section('bgColor', '#ffdcd1')
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2">
        @if(session('success'))
            <div class="alert alert-success cine-alert d-flex align-items-center alert-dismissible fade show" role="alert">
                <span class="d-block me-2"><i class="bi bi-check-circle-fill"></i></i></span>
                <div>
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (!empty($user) && $user->is_visible)
            <div class="alert alert-secondary cine-alert d-flex align-items-center mb-5" role="alert">
                <span class="d-block me-2"><i class="bi bi-award"></i></i></span>
                <div>
                    Congratulations! You are now fully visible on CineAfri.
                </div>
            </div>
        @else
            <div class="alert alert-info cine-alert d-flex align-items-center mb-5" role="alert">
                <span class="d-block me-2"><i class="bi bi-info-circle-fill"></i></i></span>
                <div>
                    Complete your profile to enhance your visibility.
                </div>
                <a href="{{ route('about') }}" class="btn btn-info ms-2 cine-alert-btn text-uppercase">Later</a>
            </div>
        @endif

        <div class="row justify-content-center w-100">
            <div class="col-xl-5 col-lg-7 col-sm-7">
                <div class="card form-contianer w-100 mb-5" style="background: #777;">
                    <div class="card-body p-2">
                        @if (!empty($userId))
                            @php $actionURL = route('admin.user.edit', ['user' => urlencode(base64_encode($userId))]) @endphp
                        @else
                            @php $actionURL = route('user.edit') @endphp
                        @endif
                        <form class="form-bg p-sm-5 p-4 bg-white" method="post" action="{{ $actionURL }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4 row g-0 justify-content-center">
                                @if (!empty($user) && !empty($user->detail->image))
                                    <div class="col-sm-12 p-2">
                                        <img src="{{ asset('membersFile/' . base64_encode($user->id) . '/' . $user->detail->image) }}" id="userImage" alt="Profile Photo" class="img-fluid mx-auto w-100">
                                        <img class="img-fluid w-100 mx-auto" id="avatar" src="">
                                    </div>
                                    <div>
                                        <input type="hidden" name="currentProfile" value="{{ optional($user->detail)->image }}">
                                        <input class="form-control @error('profilePhoto') is-invalid @enderror" type="file" id="profilePhoto" accept="image/*" name="profilePhoto" hidden>
                                        <div class="invalid-feedback text-center">@error('profilePhoto') {{ $message }} @enderror</div>
                                    </div>
                                @else
                                    <div class="p-2">
                                        <div class="row justify-content-center">
                                            <div class="col-sm-6 border border-dark" id="imageUploadText" style="cursor: pointer">
                                                <div class="w-100 help-text text-center" onclick="openFile()">
                                                    <span>{{ ($user->is_company == 0) ? 'Click here to upload/update your profile photo.' : 'Click here to upload/update your company logo.' }} Must be between 470x355px & 500x388px and up to 2MB max.</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <img class="img-fluid mx-auto" id="avatar" src="">
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="currentProfile" value="{{ optional($user->detail)->image }}">
                                    <input class="form-control @error('profilePhoto') is-invalid @enderror" type="file" id="profilePhoto" accept="image/*" name="profilePhoto" hidden>
                                    <div class="invalid-feedback text-center">@error('profilePhoto') {{ $message }} @enderror</div>
                                @endif
                            </div>

                            <div class="mb-5 row g-0 justify-content-center">
                                @if (!empty($user->detail->image))
                                    <!-- <button class="btn btn-danger text-uppercase upload-btn" type="button" onclick="removeMedia(this, 'image')"><i class="bi bi-trash"></i> remove</button> -->
                                    <button class="btn btn-primary text-uppercase upload-btn" type="button" onclick="openFile()"><i class="bi bi-arrow-up-circle"></i> update</button>
                                @else
                                    <button class="btn btn-primary text-uppercase upload-btn" type="button" onclick="openFile()"><i class="bi bi-upload"></i> upload</button>
                                @endif
                            </div>

                            @if ($user->is_company == 1)
                                <div class="mb-3 row g-0">
                                    <label for="companyName" class="col-sm-4 col-form-label text-uppercase text-dark">Company Name *</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control @error('companyName') is-invalid @enderror" id="companyName" name="companyName" value="{{ old('companyName', optional($user->detail)->business_name) }}">
                                        <div class="invalid-feedback">@error('companyName') {{ $message }} @enderror</div>
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3 row g-0">
                                <label for="dob" class="col-sm-4 col-form-label text-uppercase text-dark">@if($user->is_company == 0) Full Name * @else Contact Name @endif</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control @error('fullName') is-invalid @enderror" id="fullName" name="fullName" value="{{ old('fullName', (!empty($user) ? $user->name : null)) }}">
                                    <div class="invalid-feedback">@error('fullName') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                @if($user->is_company == 1)
                                    <label for="serviceType" class="col-sm-4 col-form-label text-uppercase text-dark">Service Type *</label>
                                    <div class="col-sm-8" id="serviceField">
                                        @if (!is_null($user->detail) && isset($user->detail->services) && !empty($user->detail->services))
                                            @foreach(json_decode($user->detail->services) as $key => $serviceVal)
                                                @if($key > 0)
                                                    <div class="serviceField my-3 input-group">
                                                        <select class="form-select @error('serviceType.*') is-invalid @enderror" aria-label="serviceType" aria-describedby="removeService{{ $key }}" name="serviceType[]">
                                                            <option value="">None</option>
                                                            @foreach($services as $index => $service)
                                                                @if($serviceVal == $service->id) @php $selectService = 'selected' @endphp @else  @php $selectService = null @endphp @endif
                                                                <option value="{{ $service->id }}" {{ $selectService }}>{{ $service->services }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button class="btn btn-outline-danger" id="removeService{{ $key }}" type="button" onclick="removeItem(this)"><i class="bi bi-dash-circle"></i></button>
                                                        <div class="invalid-feedback">@error('serviceType.*') {{ $message }} @enderror</div>
                                                    </div>
                                                @else
                                                    <div class="serviceField">
                                                        <select class="form-select @error('serviceType.*') is-invalid @enderror" aria-label="serviceType" name="serviceType[]">
                                                            <option value="">None</option>
                                                            @foreach($services as $index => $service)
                                                                @if($serviceVal == $service->id) @php $selectService = 'selected' @endphp @else  @php $selectService = null @endphp @endif
                                                                <option value="{{ $service->id }}" {{ $selectService }}>{{ $service->services }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">@error('serviceType.*') {{ $message }} @enderror</div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <div class="serviceField">
                                                <select class="form-select @error('serviceType.*') is-invalid @enderror" aria-label="serviceType" name="serviceType[]">
                                                    <option value="">None</option>
                                                    @foreach($services as $index => $service)
                                                        {{-- @if($serviceVal == $service->id) @php $selectService = 'selected' @endphp @else  @php $selectService = null @endphp @endif --}}
                                                        <option value="{{ $service->id }}">{{ $service->services }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">@error('serviceType.*') {{ $message }} @enderror</div>
                                            </div>
                                        @endif
                                        <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("serviceField")'><i class="bi bi-plus-lg"></i> add another service</button>
                                    </div>
                                @else
                                    <label for="skillType" class="col-sm-4 col-form-label text-uppercase text-dark">Skill Type *</label>
                                    <div class="col-sm-8" id="skillField">
                                        @if (!empty($user->detail->skills))
                                            @foreach(json_decode($user->detail->skills) as $key => $skillVal)
                                                @if($key > 0)
                                                    <div class="skillField my-3 input-group">
                                                        <select class="form-select @error('skillType.*') is-invalid @enderror" aria-label="skillType" aria-describedby="removeSkill{{ $key }}" name="skillType[]">
                                                            <option value="">None</option>
                                                            @foreach($skills as $index => $skill)
                                                                @if($skillVal == $skill->id) @php $selectSkill = 'selected' @endphp @else  @php $selectSkill = null @endphp @endif
                                                                <option value="{{ $skill->id }}" {{ $selectSkill }}>{{ $skill->skills }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button class="btn btn-outline-danger" id="removeSkill{{ $key }}" type="button" onclick="removeItem(this)"><i class="bi bi-dash-circle"></i></button>
                                                        <div class="invalid-feedback">@error('skillType.*') {{ $message }} @enderror</div>
                                                    </div>
                                                @else
                                                    <div class="skillField">
                                                        <select class="form-select @error('skillType.*') is-invalid @enderror" aria-label="skillType" name="skillType[]">
                                                            <option value="">None</option>
                                                            @foreach($skills as $index => $skill)
                                                                @if($skillVal == $skill->id) @php $selectSkill = 'selected' @endphp @else  @php $selectSkill = null @endphp @endif
                                                                <option value="{{ $skill->id }}" {{ $selectSkill }}>{{ $skill->skills }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">@error('skillType.*') {{ $message }} @enderror</div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                        <div class="skillField">
                                            <select class="form-select @error('skillType.*') is-invalid @enderror" aria-label="skillType" name="skillType[]">
                                                <option value="">None</option>
                                                @foreach($skills as $index => $skill)
                                                    <option value="{{ $skill->id }}">{{ $skill->skills }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">@error('skillType.*') {{ $message }} @enderror</div>
                                        </div>
                                        @endif

                                        <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("skillField")'><i class="bi bi-plus-lg"></i> add another skill</button>
                                    </div>
                                @endif
                            </div>

                            @if($user->is_company == 0)
                                <div class="mb-3 row g-0">
                                    <label for="skillLevel" class="col-sm-4 col-form-label text-uppercase text-dark">Skill Level *</label>
                                    <div class="col-sm-8">
                                        @if(!empty(old('skillLevel'))) @php $skillLevel = old('skillLevel') @endphp @else @php $skillLevel = optional($user->detail)->skill_level @endphp @endif
                                        <select class="form-select @error('skillLevel') is-invalid @enderror" aria-label="skillLevel" name="skillLevel">
                                            <option value="">Select a value</option>
                                            <option value="Professional" {{ ($skillLevel == 'Professional') ? 'selected' : null }}>Professional</option>
                                            <option value="Amateur" {{ ($skillLevel == 'Amateur') ? 'selected' : null }}>Amateur</option>
                                            <option value="Enthusiast" {{ ($skillLevel == 'Enthusiast') ? 'selected' : null }}>Enthusiast</option>
                                            <option value="Student" {{ ($skillLevel == 'Student') ? 'selected' : null }}>Student</option>
                                        </select>
                                        <div class="invalid-feedback">@error('skillLevel') {{ $message }} @enderror</div>
                                    </div>
                                </div>
                            @endif

                            <script src="{{ asset('vendor/ckeditor5/build/ckeditor.js') }}"></script>
                            <div class="mb-3 row g-0">
                                <label for="resume" class="col-sm-4 col-form-label text-uppercase text-dark">Résumé/Bio</label>
                                <div class="col-sm-8">
                                    <textarea class="form-control" id="resume" name="resume" rows="4">{{ old('resume', optional($user->detail)->resume) }}</textarea>
                                </div>
                            </div>
                            <x-front.post-editor-script target="resume" />

                            @if($user->is_company == 0)
                                <div class="mb-3 row g-0">
                                    <label for="preferredProjectType" class="col-sm-4 col-form-label text-uppercase text-dark">Preferred Project Type</label>
                                    <div class="col-sm-8" id="itemField">
                                        @if(!empty($user->detail->preferred_project_type) && !empty(json_decode($user->detail->preferred_project_type)[0]))
                                            @foreach(json_decode($user->detail->preferred_project_type) as $key => $prefer)
                                                @if($key > 0)
                                                    <div class="itemField my-3 input-group">
                                                        <select class="form-select @error('prefer.*') is-invalid @enderror" aria-label="preferredProjectType" name="prefer[]" aria-describedby="removePrefer{{ $key }}">
                                                            <option value="">None</option>
                                                            <option value="1" {{ ($prefer == '1') ? 'selected' : null }}>Paid</option>
                                                            <option value="2" {{ ($prefer == '2') ? 'selected' : null }}>Deferred</option>
                                                            <option value="3" {{ ($prefer == '3') ? 'selected' : null }}>Profit Share</option>
                                                            <option value="4" {{ ($prefer == '4') ? 'selected' : null }}>Low-Pay</option>
                                                            <option value="5" {{ ($prefer == '4') ? 'selected' : null }}>Expenses Only</option>
                                                        </select>
                                                        <button class="btn btn-outline-danger" id="removePrefer{{ $key }}" type="button" onclick="removeItem(this)"><i class="bi bi-dash-circle"></i></button>
                                                        <div class="invalid-feedback">@error('prefer.*') {{ $message }} @enderror</div>
                                                    </div>
                                                @else
                                                    <div class="itemField">
                                                        <select class="form-select @error('prefer.*') is-invalid @enderror" aria-label="preferredProjectType" name="prefer[]">
                                                            <option value="">None</option>
                                                            <option value="1" {{ ($prefer == '1') ? 'selected' : null }}>Paid</option>
                                                            <option value="2" {{ ($prefer == '2') ? 'selected' : null }}>Deferred</option>
                                                            <option value="3" {{ ($prefer == '3') ? 'selected' : null }}>Profit Share</option>
                                                            <option value="4" {{ ($prefer == '4') ? 'selected' : null }}>Low-Pay</option>
                                                            <option value="5" {{ ($prefer == '4') ? 'selected' : null }}>Expenses Only</option>
                                                        </select>
                                                        <div class="invalid-feedback">@error('prefer.*') {{ $message }} @enderror</div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <div class="itemField">
                                                <select class="form-select @error('prefer.*') is-invalid @enderror" aria-label="preferredProjectType" name="prefer[]">
                                                    <option value="">None</option>
                                                    <option value="1">Paid</option>
                                                    <option value="2">Deferred</option>
                                                    <option value="3">Profit Share</option>
                                                    <option value="4">Low-Pay</option>
                                                    <option value="5">Expenses Only</option>
                                                </select>
                                                <div class="invalid-feedback">@error('prefer.*') {{ $message }} @enderror</div>
                                            </div>
                                        @endif
                                        <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("itemField")'><i class="bi bi-plus-lg"></i> add another item</button>
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3 row g-0">
                                <label for="tools" class="col-sm-4 col-form-label text-uppercase text-dark">@if($user->is_company == 0) Tools/Equipment @else Facilities/Equipment @endif</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="tools" name="tools" value="{{ old('tools', optional($user->detail)->equipment) }}">
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="website" class="col-sm-4 col-form-label text-uppercase text-dark">Website(s)</label>
                                <div class="col-sm-8" id="websiteField">
                                    @if(!empty($user->detail->websites))
                                        @foreach(json_decode($user->detail->websites) as $key => $website)
                                            @if($key > 0)
                                                <div class="websiteField my-3 input-group">
                                                    <input type="url" class="form-control @error('website.*') is-invalid @enderror" id="website" name="website[]" aria-describedby="removeWebsite{{ $key }}" value="{{ $website }}">
                                                    <button class="btn btn-outline-danger" id="removeWebsite{{ $key }}" type="button" onclick="removeItem(this)"><i class="bi bi-dash-circle"></i></button>
                                                    <div class="invalid-feedback">@error('website.*') {{ $message }} @enderror</div>
                                                </div>
                                            @else
                                                <div class="websiteField">
                                                    <input type="url" class="form-control @error('website.*') is-invalid @enderror" id="website{{ $key }}" name="website[]" value="{{ $website }}">
                                                    <div class="invalid-feedback">@error('website.*') {{ $message }} @enderror</div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        <div class="websiteField">
                                            <input type="url" class="form-control @error('website.*') is-invalid @enderror" id="website" name="website[]">
                                            <div class="invalid-feedback">@error('website.*') {{ $message }} @enderror</div>
                                        </div>
                                    @endif
                                    <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("websiteField")'><i class="bi bi-plus-lg"></i> add another website</button>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="videoLinks" class="col-sm-4 col-form-label text-uppercase text-dark">Video Links</label>
                                <div class="col-sm-8" id="linkField">
                                    @if (!empty($user->detail->video_links))
                                        @foreach (json_decode($user->detail->video_links) as $key => $vLink)
                                            @if ($key > 0)
                                                <div class="linkField my-3 input-group">
                                                    <input type="url" class="form-control @error('videoLinks.*') is-invalid @enderror" id="videoLinks" name="videoLinks[]" aria-describedby="removeVideoLink{{ $key }}" value="{{ $vLink }}">
                                                    <button class="btn btn-outline-danger" id="removeVideoLink{{ $key }}" type="button" onclick="removeItem(this)"><i class="bi bi-dash-circle"></i></button>
                                                    <div class="invalid-feedback">@error('videoLinks.*') {{ $message }} @enderror</div>
                                                </div>
                                            @else
                                                <div class="linkField">
                                                    <input type="url" class="form-control @error('videoLinks.*') is-invalid @enderror" id="videoLinks" name="videoLinks[]" value="{{ $vLink }}">
                                                    <div class="invalid-feedback">@error('videoLinks.*') {{ $message }} @enderror</div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        <div class="linkField">
                                            <input type="url" class="form-control @error('videoLinks.*') is-invalid @enderror" id="videoLinks" name="videoLinks[]">
                                            <div class="invalid-feedback">@error('videoLinks.*') {{ $message }} @enderror</div>
                                        </div>
                                    @endif
                                    <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("linkField")'><i class="bi bi-plus-lg"></i> add another link</button>
                                </div>
                            </div>

                          

                            <div class="mb-3 row g-0">
                                <label for="address" class="col-sm-4 col-form-label text-uppercase text-dark">Address</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="address" name="address" value="{{ old('address', optional($user->detail)->address) }}">
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="cityOrProvince" class="col-sm-4 col-form-label text-uppercase text-dark">City/Province *</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control @error('cityOrProvince') is-invalid @enderror" id="cityOrProvince" name="cityOrProvince" value="{{ old('cityOrProvince', optional($user->detail)->city_or_province) }}">
                                    <div class="invalid-feedback">@error('cityOrProvince') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="zipCode" class="col-sm-4 col-form-label text-uppercase text-dark">Post Code/Zip Code</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="zipCode" name="zipCode" value="{{ old('zipCode', optional($user->detail)->postal_code) }}">
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="telephone" class="col-sm-4 col-form-label text-uppercase text-dark">Telephone *</label>
                                <div class="col-sm-8">
                                    <input type="tel" class="form-control @error('telephone') is-invalid @enderror" id="telephone" name="telephone" value="{{ old('telephone', optional($user->detail)->telephone) }}">
                                    <div class="invalid-feedback">@error('telephone') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            @if ($user->is_company == 0)
                            <div class="mb-3 row g-0">
                                <label for="agent" class="col-sm-4 col-form-label text-uppercase text-dark">Agent's</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control @error('agent') is-invalid @enderror" id="agent" name="agent" value="{{ old('agent', optional($user->detail)->agent) }}">
                                    <div class="invalid-feedback">@error('agent') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="agentEmail" class="col-sm-4 col-form-label text-uppercase text-dark">Agent's Email</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control @error('agentEmail') is-invalid @enderror" id="agentEmail" name="agentEmail" value="{{ old('agentEmail', optional($user->detail)->agent_email) }}">
                                    <div class="invalid-feedback">@error('agentEmail') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="agentTelephone" class="col-sm-4 col-form-label text-uppercase text-dark">Agent's Telephone</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control @error('agentTelephone') is-invalid @enderror" id="agentTelephone" name="agentTelephone" value="{{ old('agentTelephone', optional($user->detail)->agent_telephone) }}">
                                    <div class="invalid-feedback">@error('agentTelephone') {{ $message }} @enderror</div>
                                </div>
                            </div>
                        @endif

                            <div class="mb-3 row g-0">
                                <label for="country" class="col-sm-4 col-form-label text-uppercase text-dark">Country *</label>
                                <div class="col-sm-8">
                                    <select class="form-select @error('country') is-invalid @enderror" aria-label="country" name="country">
                                        <option value="">Country*</option>
                                        @foreach($countries as $country)
                                            @if(!empty(old('country'))) @php $countryVal = old('country') @endphp @else @php $countryVal = optional($user->detail)->country @endphp @endif
                                            @if($countryVal == $country->id) @php $selectedCountry = 'selected' @endphp @else @php $selectedCountry = null @endphp @endif
                                            <option value="{{ $country->id }}" {{ $selectedCountry }}>{{ $country->country }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">@error('country') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            @if ($user->is_company == 0)
                                <div class="mb-3 row g-0">
                                    <label for="applicantType" class="col-sm-4 col-form-label text-uppercase text-dark">Is Applicant? *</label>
                                    <div class="col-sm-8">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="applicantType" id="adult" value="adult" {{ ((isset($user->detail->is_adult) && $user->detail->is_adult == 1) || old('applicantType') == "adult") ? "checked" : "" }}>
                                            <label class="form-check-label" for="adult" >Adult</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="applicantType" id="child" value="child" {{ ((isset($user->detail->is_adult) && $user->detail->is_adult == 0) || old('applicantType') == "child") ? "checked" : "" }}>
                                            <label class="form-check-label" for="child">Child (IF USER IS UNDER 17)</label>
                                        </div>
                                    </div>
                                </div>
                                <div id="applicantCheck" class="row g-0"  style="display: {{ ((isset($user->detail->is_adult) && $user->detail->is_adult == 0) || old('applicantType') == "child") ? "block" : "none" }}">
                                    <div class="mb-3 row g-0">
                                        <label for="guardianName" class="col-sm-4 col-form-label text-uppercase text-dark">GUARDIAN’S NAME *</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control @error('guardianName') is-invalid @enderror" id="guardianName" placeholder="Guardian's Name" name="guardianName" value="{{ old('guardianName', optional($user->detail)->guardian_name) }}" >
                                        <div class="invalid-feedback">@error('guardianName') {{ $message }} @enderror</div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row g-0">
                                        <label for="guardianDob" class="col-sm-4 col-form-label text-uppercase text-dark">GUARDIAN’S Date Of Birth *</label>
                                        <div class="col-sm-8">
                                            <input type="date" class="form-control @error('guardianDob') is-invalid @enderror" id="guardianDob" placeholder="Guardian's Date of Birth" name="guardianDob" value="{{ old('guardianDob', optional($user->detail)->guardian_dob) }}">
                                        <div class="invalid-feedback">@error('guardianDob') {{ $message }} @enderror</div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row g-0">
                                        <label for="dob" class="col-sm-4 col-form-label text-uppercase text-dark">Child Date of Birth *</label>
                                        <div class="col-sm-8">
                                            <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob', optional($user->detail)->dob) }}">
                                            <div class="invalid-feedback">@error('dob') {{ $message }} @enderror</div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row g-0">
                                        <label for="guardianRelation" class="col-sm-4 col-form-label text-uppercase text-dark">RELATIONSHIP TO APPLICANT *</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control @error('guardianRelation') is-invalid @enderror" id="guardianRelation" placeholder="Guardian's Relation" name="guardianRelation" value="{{ old('guardianRelation', optional($user->detail)->guardian_relation) }}">
                                        <div class="invalid-feedback">@error('guardianRelation') {{ $message }} @enderror</div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row g-0">
                                        <label for="guardianAddress" class="col-sm-4 col-form-label text-uppercase text-dark">GUARDIAN’S Address *</label>
                                        <div class="col-sm-8">
                                            <textarea class="form-control @error('guardianAddress') is-invalid @enderror" style="height:100px" placeholder="Guardian's Address" id="guardianAddress" name="guardianAddress">{{ old('guardianAddress', optional($user->detail)->guardian_address) }}</textarea>
                                        <div class="invalid-feedback">@error('guardianAddress') {{ $message }} @enderror</div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row g-0">
                                        <label for="guardianTelephone" class="col-sm-4 col-form-label text-uppercase text-dark">GUARDIAN’S Telephone *</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control @error('guardianTelephone') is-invalid @enderror" id="guardianTelephone" placeholder="Guardian's Telephone" name="guardianTelephone" value="{{ old('guardianTelephone', optional($user->detail)->guardian_telephone) }}">
                                        <div class="invalid-feedback">@error('guardianTelephone') {{ $message }} @enderror</div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row g-0">
                                        <label for="guardianEmail" class="col-sm-4 col-form-label text-uppercase text-dark">GUARDIAN’S Email *</label>
                                        <div class="col-sm-8">
                                            <input type="email" class="form-control @error('guardianEmail') is-invalid @enderror" id="guardianEmail" placeholder="Guardian's Email" name="guardianEmail" value="{{ old('guardianEmail', optional($user->detail)->guardian_email) }}">
                                        <div class="invalid-feedback">@error('guardianEmail') {{ $message }} @enderror</div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row g-0">
                                        <label for="guardianPassport" class="col-sm-4 col-form-label text-uppercase text-dark">Guardian Passport</label>

                                        <div class="col-sm-8">
                                            @if (isset($user->detail->guardian_passport) && !empty($user->detail->guardian_passport))
                                                <div class="w-100">
                                                    <a class="unique help-text" target="_blank" href="{{ asset('membersFile/' . base64_encode($user->id). '/gdata/'. $user->detail->guardian_passport )}} " >
                                                        <i class="bi bi-image-fill"></i> IMG_{{ $user->detail->guardian_passport }}
                                                    </a>
                                                </div>
                                            @endif
                                            <input type="hidden" name="currentPassport" value="{{ optional($user->detail)->guardian_passport }}">
                                            <input id="guardianPassport" type="file" class="form-control @error('guardianPassport') is-invalid @enderror" aria-describedby="guardianPassportHelp" accept=".png, .jpg, .jpeg" name="guardianPassport">
                                            <div class="invalid-feedback">@error('guardianPassport') {{ $message }} @enderror</div>
                                            <div id="guardianPassportHelp" class="form-text help-text">UPLOAD to UPDATE Guardian's PASSPORT’S DATA PAGE (SHOWING PHOTO PNG, JPG & JPEG are the accepted file types.)</div>

                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3 row g-0">
                                <label for="whatsapp" class="col-sm-4 col-form-label text-uppercase text-dark">Whatsapp</label>
                                <div class="col-sm-8">
                                    <input type="tel" class="form-control @error('whatsapp') is-invalid @enderror" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', optional($user->detail)->whatsapp) }}">
                                    <div class="invalid-feedback">@error('whatsapp') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="skype" class="col-sm-4 col-form-label text-uppercase text-dark">Skype ID</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control @error('skype') is-invalid @enderror" id="skype" name="skype" value="{{ old('skype', optional($user->detail)->skype) }}">
                                    <div class="invalid-feedback">@error('skype') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="facebook" class="col-sm-4 col-form-label text-uppercase text-dark">Facebook</label>
                                <div class="col-sm-8">
                                    <input type="url" class="form-control @error('facebook') is-invalid @enderror" id="facebook" name="facebook" value="{{ old('facebook', optional($user->detail)->facebook) }}">
                                    <div class="invalid-feedback">@error('facebook') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="instagram" class="col-sm-4 col-form-label text-uppercase text-dark">Instagram</label>
                                <div class="col-sm-8">
                                    <input type="url" class="form-control @error('instagram') is-invalid @enderror" id="instagram" name="instagram" value="{{ old('instagram', optional($user->detail)->instagram) }}">
                                    <div class="invalid-feedback">@error('instagram') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="linkedin" class="col-sm-4 col-form-label text-uppercase text-dark">Linkedin</label>
                                <div class="col-sm-8">
                                    <input type="url" class="form-control @error('linkedin') is-invalid @enderror" id="linkedin" name="linkedin" value="{{ old('linkedin', optional($user->detail)->linkedin) }}">
                                    <div class="invalid-feedback">@error('linkedin') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="audioClips" class="col-sm-4 col-form-label text-uppercase text-dark">Audio Links</label>
                                <div class="col-sm-8" id="audioField">
                                    @if (!empty($user->detail->audio_links))
                                        @foreach (json_decode($user->detail->audio_links) as $key => $aLink)
                                            @if ($key > 0)
                                                <div class="audioField my-3 input-group">
                                                    <input type="url" class="form-control @error('audioLinks.*') is-invalid @enderror" id="audioLinks" name="audioLinks[]" aria-describedby="removeVideoLink{{ $key }}" value="{{ $aLink }}">
                                                    <button class="btn btn-outline-danger" id="removeVideoLink{{ $key }}" type="button" onclick="removeItem(this)"><i class="bi bi-dash-circle"></i></button>
                                                    <div class="invalid-feedback">@error('audioLinks.*') {{ $message }} @enderror</div>
                                                </div>
                                            @else
                                                <div class="audioField">
                                                    <input type="url" class="form-control @error('audioLinks.*') is-invalid @enderror" id="audioLinks" name="audioLinks[]" value="{{ $aLink }}">
                                                    <div class="invalid-feedback">@error('audioLinks.*') {{ $message }} @enderror</div>
                                                </div>
                                            @endif
                                        @endforeach

                                        <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("audioField")'><i class="bi bi-plus-lg"></i> add another link</button>
                                    @else
                                        <div class="audioField">
                                            <input id="audioLinks" type="url" class="form-control @error('audioLinks') is-invalid @enderror" name="audioLinks[]">
                                            <div class="invalid-feedback">@error('audioLinks') {{ $message }} @enderror</div>
                                        </div>

                                        <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("audioField")'><i class="bi bi-plus-lg"></i> add another link</button>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="graphic" class="col-sm-4 col-form-label text-uppercase text-dark">Graphic/Text/Photo Samples</label>
                                <div class="col-sm-8" id="sampleFile">
                                    @if ($graphicFiles->isNotEmpty())
                                        <section class="d-block mb-2">
                                            @foreach ($graphicFiles as $file)
                                                <div class="mt-1">
                                                    <a href="{{ asset('membersFile/' . base64_encode($user->id) . '/' . $file->file) }}" class="unique help-text">{{ $file->file }}</a>&nbsp;&nbsp;
                                                    <a class="btn btn-danger btn-sm text-uppercase upload-btn" data-href="{{ route('user.delete', ['type' => 'graphic', 'g' => urlencode($hashids->encode($file->id))]) }}" onclick="removeMedia(this, 'graphic')"><i class="bi bi-trash"></i> remove</a>
                                                </div>
                                            @endforeach
                                        </section>
                                    @endif
                                    <div class="sampleFile">
                                        <input id="graphic" type="file" class="form-control @error('graphic') is-invalid @enderror" aria-describedby="graphicHelp" accept=".doc, .docx, .pdf, .jpg, .jpeg" name="graphic[]">
                                        <div class="invalid-feedback">@error('graphic') {{ $message }} @enderror</div>
                                    </div>

                                    <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("sampleFile")'><i class="bi bi-plus-lg"></i> add another sample</button>

                                    <section id="graphicHelp" class="form-text help-text">DOC, DOCX, PDF, JPG & JPEG are the accepted file types.</section>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="tags" class="col-sm-4 col-form-label text-uppercase text-dark">Tags</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <input type="hidden" id="_tag" name="tags">
                                        <input id="tags" type="text" class="form-control w-100 position-fixed" aria-describedby="tagLoader">
                                        <span class="input-group-text" id="tagLoader"><i class="bi bi-bootstrap-reboot"></i></span>
                                        <div class="form-text help-text">You can type your own tags, or choose from the most commonly used tags below.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                @if ($popularTags->isEmpty())
                                    <div class="form-text help-text text-center">No tags found.</div>
                                @else
                                    <div class="form-text help-text">
                                        @foreach ($popularTags as $tag)
                                            <a href="javascript:void(0)" class="unique" onclick="selectTag('{{ $tag->tag_name }}')">{{ $tag->tag_name }}</a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="mb-3 row g-0">
                                <hr class="border border-2 border-orange" style="opacity: 1;">
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="email" class="col-sm-4 col-form-label text-uppercase text-dark">E-mail Address *</label>
                                <div class="col-sm-8">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', (!empty($user)) ? $user->email : null) }}">
                                    <div class="invalid-feedback">@error('email') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="username" class="col-sm-4 col-form-label text-uppercase text-dark">Username *</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', (!empty($user)) ? $user->username : null) }}">
                                    <div class="invalid-feedback">@error('username') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="currentPassword" class="col-sm-4 col-form-label text-uppercase text-dark">Current Password</label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control @error('currentPassword') is-invalid @enderror" id="currentPassword" aria-describedby="currentPasswordHelp" autocomplete="off" name="currentPassword">
                                    <div class="invalid-feedback">@error('currentPassword') {{ $message }} @enderror</div>
                                    <div id="currentPasswordHelp" class="form-text help-text">Enter your current password to change the <em>E-mail address</em> or <em>Password</em>. <a href="{{ route('recover.password') }}" class="unique">Request new password.</a></div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label class="col-sm-12 col-form-label text-dark"><span class="text-uppercase">Change your password</span> (Consider entering a password for easy logins in the future):</label>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="password" class="col-sm-4 col-form-label text-uppercase text-dark">Password</label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="off">
                                    <div class="invalid-feedback">@error('password') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 row g-0">
                                <label for="password_confirmation" class="col-sm-4 col-form-label text-uppercase text-dark">Confirm Password</label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" autocomplete="off">
                                    <div class="invalid-feedback">@error('password_confirmation') {{ $message }} @enderror</div>
                                </div>
                            </div>

                            <div class="mb-3 mt-4 row g-0">
                                <hr class="border border-2 border-orange" style="opacity: 1;">
                            </div>

                            <div class="mb-3 row g-0">
                                <div class="help-text text-center">
                                    <p class="mb-0 fw-bold">Privacy Declaration</p>
                                    <p>We will not share your personal information with another party for any purpose, and shall do our utmost to prevent unauthorized access to it.</p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <input class="btn form-btn text-white text-uppercase border border-light d-block me-auto px-4 rounded-3" type="submit" name="submit" value="save">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5 col-lg-7 col-sm-7">
            <div class="p-3">
                <div class="text-start">
                    <a href="javascript:void(0)" class="text-capitalize btn btn-outline-dark mb-5" style="font-family: 'Antonio Regular';" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bi bi-x-circle"></i> close account</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmAction" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-uppercase cine-modal-heading" id="exampleModalLabel">Need your attention!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="noticeMessage" style="font-family: Futura Light BT"></p>
            </div>
            <div class="modal-footer">
                <a href="javascript:void(0)" id="mediaAction" class="btn btn-danger text-uppercase cine-modal-btn">Yes</a>
                <button type="button" class="btn btn-secondary text-uppercase cine-modal-btn" data-bs-dismiss="modal">No</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-uppercase cine-modal-heading text-danger" id="staticBackdropLabel">Cancel Account!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p style="font-family: Futura Light BT">Your account will be removed and all account information will be deleted. All of your content will also be deleted. This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                @if (empty($userId))
                    @php $cancelURL = route('user.cancel') @endphp
                @else
                    @php $cancelURL = route('admin.users.delete', ['user' => urlencode(base64_encode($userId))]) @endphp
                @endif
                <a href="{{ $cancelURL }}" class="btn btn-danger text-uppercase cine-modal-btn">Cancel Account</a>
                <button type="button" class="btn btn-secondary text-uppercase cine-modal-btn" data-bs-dismiss="modal">No</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modelLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title cropped-title text-uppercase">
                        Crop photo to fit
                        {{-- <a tabindex="0" class="unique" role="button" data-bs-toggle="popover"  data-bs-container=".modal-title" data-bs-placement="auto" data-bs-trigger="focus" title="📙 Crop guide" data-bs-content="You can move cropping mask, move the photo, or zoom photo to fit, and click Crop." data-bs-custom-class="cine-pop">
                            <i class="bi bi-info-square"></i>
                        </a> --}}
                    </h5>
                    <h6 class="cropped-title">You can move cropping mask, move the photo, or zoom photo to fit, and click Crop.</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close">
                </button>
            </div>
            <div class="modal-body">
                <div class="img-container">
                    <img id="croppedTarget" src="">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary button-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn text-white border border-light button-crop" id="crop">Crop</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="imageValidate" tabindex="-1" role="dialog" aria-labelledby="modelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <p class="cine-alert text-uppercase">Image must be of atleast 470x355px.</p>
                <div class="text-center">
                    <button type="button" class="btn button-cancel btn-orange text-white" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="unexpectedError" tabindex="-1" role="dialog" aria-labelledby="modelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <p class="cine-alert">OOPS! Something went wrong.Please try again later. </p>
                <div class="text-center">
                    <button type="button" class="btn button-cancel btn-orange text-white" data-bs-dismiss="modal" onclick="refreshCurrentPage()">OK</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadSuccess" tabindex="-1" role="dialog" aria-labelledby="modelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <p class="cine-alert">Your profile picture have been successfully updated.</p>
                <div class="text-center">
                    <button type="button" class="btn button-cancel btn-orange text-white" data-bs-dismiss="modal" onclick="refreshCurrentPage()">OK</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('vendor/tag-picker-main/index.min.js') }}"></script>
<script>
    const refreshCurrentPage = () => {
        location.reload();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const radioButtons = document.querySelectorAll('input[name="applicantType"]');
        const guardianContainer =document.getElementById('applicantCheck');
        radioButtons.forEach(radio => {
            radio.addEventListener('click', (event) => {
            (event.target.value === "child")
                ? guardianContainer.style.display = 'block'
                : guardianContainer.style.display = 'none';
            });
        });
    });

    const dataURItoBlob = (dataURI) => {
        let byteString = atob(dataURI.split(',')[1]);
        let ab = new ArrayBuffer(byteString.length);
        let ia = new Uint8Array(ab);
        let mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
        for (let i = 0; i < byteString.length; i++) {
            ia[i] = byteString.charCodeAt(i);
        }
        return new Blob([ab], {
            type: mimeString
        });
    }

    window.addEventListener('DOMContentLoaded', () => {
        let avatar = document.getElementById('avatar');
        let image = document.getElementById('croppedTarget');
        let target = document.getElementById('modal');
        let cropModel = new bootstrap.Modal(document.getElementById('modal'), { backdrop: 'static' });

        var canvasData;
        let cropper;

        document.getElementById('profilePhoto').addEventListener('change', (e) => {
            const file = e.target.files[0];
            image.onload = () => {
                if ((this.width < 470 || this.height < 355)) {
                    let dimensionlAlert = new bootstrap.Modal(document.getElementById('imageValidate'), { backdrop: 'static' });
                    dimensionlAlert.show();
                } else {
                    cropModel.show();
                }
            }
            if (file) {
                reader = new FileReader();
                reader.addEventListener("load", function() {
                    image.setAttribute("src", this.result);
                });
                reader.readAsDataURL(file);
            } else {
                image.setAttribute("src", "");
            }
        });

        target.addEventListener('shown.bs.modal', () => {
            cropper = new Cropper(image, {
                viewMode: 0,
                zoomable: true,
                movable: true,
                dragMode: 'move',
                aspectRatio: 470 / 355,
                autoCropArea: 0.5,
                cropBoxResizable: false,
                ready: () => {
                    cropper.setCanvasData(canvasData);
                },
            });
        });

        document.getElementById('crop').addEventListener('click', function() {
            let canvas;
            if (cropper) {
                canvas = cropper.getCroppedCanvas({
                    width: 470,
                    height: 355,
                });

                if (document.getElementById("userImage")) {
                    document.getElementById("userImage").style.display = "none";
                }

                if (document.getElementById("imageUploadText")) {
                    document.getElementById("imageUploadText").style.display = "none";
                }

                avatar.src = canvas.toDataURL();
                let blob = dataURItoBlob(canvas.toDataURL());
                let file = new File( [blob], `canvasImage.${blob.type.split('/')[1]}`, { type: blob.type } );

                @if (!empty($userId))
                    @php $imgUploadURL = route('update.image', ['userId' => urlencode(base64_encode($userId))]) @endphp
                @else
                    @php $imgUploadURL = route('update.image') @endphp
                @endif

                const imgUploadURL = "{{ $imgUploadURL }}";

                const headers = {
                    "Authorization" : "Bearer {{ $userToken }}",
                };

                let formData = new FormData;
                formData.append("profilePhoto", blob);

                fetch(imgUploadURL, {
                        method: "POST",
                        headers: headers,
                        body: formData,
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            console.log(data);
                            let imageAlert = new bootstrap.Modal(document.getElementById('unexpectedError'), { backdrop: 'static' });
                            imageAlert.show();
                        } else {
                            let formAlert = new bootstrap.Modal(document.getElementById('uploadSuccess'), { backdrop: 'static' });
                            formAlert.show();
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        let imageAlert = new bootstrap.Modal(document.getElementById('unexpectedError'), { backdrop: 'static' });
                        imageAlert.show();
                    });


                // localStorage.setItem("cine_blob", canvas.toDataURL());
            }
            cropModel.hide();
        });

        target.addEventListener('hidden.bs.modal', function() {
            if (cropper) {
                canvasData = cropper.getCanvasData();
                cropper.destroy();
            }
            cropper = null;
        });
    });


    const picker = new TP(document.getElementById('tags'), state = {
        escape: [',', ' ', '\n', '\t'],
        join: ', ',
        max: 10,
        min: 0,
        pattern: null,
    });

    @if ($tagMeta->isNotEmpty())
        @php $metaString = '' @endphp
        @foreach($tagMeta as $index => $meta)
            @if($index == $tagMeta->count() - 1)
                @php $metaString .= "'" . $meta->tag->tag_name . "'"  @endphp
            @else
                @php $metaString .= "'" . $meta->tag->tag_name . "',"  @endphp
            @endif
        @endforeach
        let tagArray = [{!! $metaString !!}];
        document.getElementById('_tag').value = tagArray;
        picker.set(tagArray);
    @endif

    // Manage Tag suggestion in dropdown.
    const autoComplete = (input) => {
        const outerDiv = document.createElement('div');
        outerDiv.setAttribute('id', 'tagList');
        outerDiv.classList.add('position-relative', 'w-100', 'pt-1');

        const innerDiv = document.createElement('div');
        innerDiv.classList.add('position-absolute', 'w-100', 'mt-4', 'fade', 'show', 'bottom-0', 'rounded');

        const list = document.createElement('ul');
        list.classList.add('list-group', 'position-absolute', 'w-100');

        input.addEventListener('keyup', () => {
            let tagText = input.textContent.trim();
            let formData = new FormData();
            formData.append('tag', tagText);
            document.getElementById('tagLoader').innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

            fetch("{{ route('fetch.tags') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.getElementsByName('csrf-token')[0].getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then((data) => {
                let response = data;
                let html_txt = '';
                if (response.success !== false) {
                    for (let x in response.data) {
                        html_txt += '<li class="list-group-item"><a class="unique" href="javascript:void(0)"  onclick="selectTag(\'' + response.data[x].tag_name + '\', \'drop\')">'+ response.data[x].tag_name +'</a></li>';
                    }
                    list.innerHTML = html_txt;
                    innerDiv.innerHTML = list.outerHTML;
                    outerDiv.innerHTML = innerDiv.outerHTML;
                    document.getElementById('tagLoader').insertAdjacentElement('afterend', outerDiv);
                    document.getElementById('tagLoader').innerHTML = '<i class="bi bi-bootstrap-reboot"></i>';
                }else {
                    outerDiv.innerHTML = '';
                    document.getElementById('tagLoader').insertAdjacentElement('afterend', outerDiv.outerHTML);
                    document.getElementById('tagLoader').innerHTML = '<i class="bi bi-bootstrap-reboot"></i>';
                }
            })
            .catch((error) => {
                console.error(error);
                document.getElementById('tagLoader').innerHTML = '<i class="bi bi-bootstrap-reboot"></i>';
            });
        });
    }
    autoComplete(document.querySelector('.tag-picker__tag.tag-picker__text span'))

    document.querySelector(':not(.tag-picker__tag.tag-picker__text span), :not(#tagList)').addEventListener('click', () => {
        if (document.getElementById('tagList')) {
            document.getElementById('tagList').remove();
        }
        document.querySelector('.tag-picker__tag.tag-picker__text span').textContent = '';
    });

    picker.on('change', (name, i) => {
        let tagField = document.getElementById('_tag');
        tagField.value = picker.tags;
    });

    picker.on('has.tag', function(tag, index) {
        const node = this.self.querySelector('.' + this.state['class'] + '__tag[title="' + tag + '"]');
        if (node) {
            node.classList.add(this.state['class'] + '__tag--mark');
            setTimeout(() => {
                node.classList.remove(this.state['class'] + '__tag--mark');
            }, 2000);
        }
    });

    const removeTags = () => {
        let tagField = document.getElementById('_tag');
        tagField.value = "";
        picker.let();
    }

    const selectTag = (tag, method = '') => {
        picker.set(tag);
        if (document.getElementById('tagList')) {
            document.getElementById('tagList').remove();
        }
        document.getElementById('_tag').value = picker.tags;
    }

    // Allow users to change focus without adding tag
    /* let hasValue = false;

    picker.input.addEventListener('input', function() {
        hasValue = !!this.textContent;
    });

    picker.on('blur', function(tags, count) {
        if (0 === count || !hasValue) {
            return; // Ignore if no tags available or input has no value
        }
        let lastTag = tags[count - 1];
        this.let(lastTag); // Remove the last tag
        this.input.textContent = lastTag; // Put the last tag back to the input
        setTimeout(() => {
            let hiddenTags = document.getElementById('_tag').value;
            picker.set(hiddenTags.split(','));
        }, 2000);

    }); */

    const openFile = () => {
        document.getElementById("profilePhoto").click();
    }

    const anotherItem = (classorId) => {
        const btn = document.createElement('button');
        let targetArea = document.getElementById(classorId);
        let target = targetArea.querySelector(`.${classorId}:last-of-type`);
        let doppleGangers = targetArea.querySelectorAll("." + classorId);
        let totalDopalGangers = doppleGangers.length;
        let clone = target.cloneNode(true);
        btn.classList.add('btn' ,'btn-outline-danger');
        btn.setAttribute("id", "removeSkill" + totalDopalGangers);
        btn.setAttribute("type", "button");
        btn.setAttribute("onclick", "removeItem(this)");
        btn.innerHTML = `<i class="bi bi-dash-circle"></i>`;
        clone.classList.add("my-3", "input-group");
        if(clone.querySelector('.btn') != null) {
            clone.querySelector('.btn').remove();
        }
        let selectTag = clone.querySelector('select, input');
        selectTag.value = '';
        selectTag.setAttribute("aria-describedby", "removeSkill" + totalDopalGangers);
        selectTag.insertAdjacentElement('afterend', btn);
        target.insertAdjacentElement('afterend', clone);
    }

    const removeItem = (e) => {
        e.parentElement.remove();
    }

    const removeMedia = (elem, type) => {
        let modal = new bootstrap.Modal(document.getElementById('confirmAction'), { backdrop: 'static' });
        let message = '';
        let url = '';
        switch (type) {
            case 'image':
                message = 'Are you sure? Do your really want to delete your Profile Photo?';
                url = "{{ route('user.delete', ['type' => 'image']) }}";
                break;
            case 'audio':
                message = 'Are you sure? Do your really want to delete your Audio Clip?';
                url = elem.getAttribute('data-href');
                break;
            case 'graphic':
                message = 'Are you sure? Do your really want to delete your Graphic File?';
                url = elem.getAttribute('data-href');
                break;
            default:
                message = '';
                url = '';
                console.error('Invalid request type: ' + type);
                break;
        }
        document.getElementById('noticeMessage').innerHTML = message;
        document.getElementById('mediaAction').setAttribute('href', url);
        if (message !== '') {
            
        }else {
            console.error('Uanable to open modal. Please pass a valid parameter.');
        }
    }
</script>
@endsection
