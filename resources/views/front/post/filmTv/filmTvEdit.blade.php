@extends('layouts.front.variantColor')
@section('title', 'Edit Film & Tv Jobs')
@section('pageName', 'edit a film & tv job')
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
                                <strong><span class="text-uppercase">Location:</span></strong> {{ $filledData['location'] }}, {{ Helper::country($filledData['country']) }}
                                / <strong><span class="text-uppercase">Duration:</span></strong> {{ Helper::duration($filledData['duration']) }}
                                / <strong><span class="text-uppercase">Start Date:</span></strong> {{ date('j M, Y', strtotime($filledData['startDate'])) }}
                                / <strong><span class="text-uppercase">Fee Type:</span></strong>
                                @foreach ($filledData['feeType'] as $key => $fee)
                                    @if ($key > 0)
                                        , {{ Helper::projectType($fee) }}
                                    @else
                                        {{ Helper::projectType($fee) }}
                                    @endif
                                @endforeach
                                @if(!empty($filledData['director']))
                                    / <strong><span class="text-uppercase">Director:</span></strong> <em><span class="text-orange">{{ $filledData['director'] }}</span></em>
                                @endif
                            </p>
                            <hr class="border border-3 border-orange" style="opacity: 1;">
                            <p class="post-info text-uppercase mb-0"><strong>Job description:</strong></p>
                            <span class="post-desc">{!! $filledData['description'] !!}</span>
                            <p class="post-info text-uppercase mb-0"><strong>Synopsis:</strong></p>
                            <span class="post-desc">{!! $filledData['synopsis'] !!}</span>
                            <p class="post-info">
                                <strong><span class="text-uppercase">Contact:</span></strong> {{ $filledData['contactName'] }}
                                @if ($filledData['showMail'] == 1)
                                    / <strong><span class="text-uppercase">Email:</span></strong> {{ $filledData['contactEmail'] }}
                                @endif
                                @if ($filledData['showTel'] == 1)
                                    / <strong><span class="text-uppercase">Telephone:</span></strong> {{ $filledData['contactTelephone'] }}
                                @endif
                                @if (!empty($filledData['productionCompany']))
                                    / <strong><span class="text-uppercase">Company:</span></strong> {{ $filledData['productionCompany'] }}
                                @endif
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
                    <form class="form-bg p-sm-5 p-4 bg-white" method="post" action="{{ route('edit.job', request()->route()->parameters()) }}">
                        <x-front.post-form-warning />
                        @csrf
                        <div class="mb-3 row g-0">
                            <label for="title" class="form-label text-uppercase text-dark">Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', optional($filledData)['title'] ?? $job->title) }}">
                            <div class="invalid-feedback">@error('title') {{ $message }} @enderror</div>
                        </div>
    
                        <script src="{{ asset('vendor/ckeditor5/build/ckeditor.js') }}"></script>
                        <div class="mb-3 row g-0">
                            <label for="description" class="form-label text-uppercase text-dark">Description *</label>
                            <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', optional($filledData)['description'] ?? $job->description) }}</textarea>
                            <div class="invalid-feedback">@error('description') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="synopsis" class="form-label text-uppercase text-dark">Synopsis *</label>
                            <textarea type="text" class="form-control @error('synopsis') is-invalid @enderror" id="synopsis" name="synopsis">{{ old('synopsis', optional($filledData)['synopsis'] ?? $job->synopsis) }}</textarea>
                            <div class="invalid-feedback">@error('synopsis') {{ $message }} @enderror</div>
                        </div>
                        <x-front.post-editor-script target="description" />
                        <x-front.post-editor-script target="synopsis" />
    
                        <div class="mb-3 row g-0">
                            <label for="lookingFor" class="form-label text-uppercase text-dark">Looking For *</label>
                            <select class="form-select @error('lookingFor') is-invalid @enderror" name="lookingFor" id="lookingFor">
                                <option value="">Select Skill</option>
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
                                    @if(old('lookingFor', optional($filledData)['lookingFor'] ?? $job->skill) == $skill->id) @php $select = 'selected' @endphp @else @php $select = null @endphp  @endif
                                    <option value="{{ $skill->id }}" {{ $select }}>{{ $skill->skills }}</option>
                                @endforeach
                                @if ($containOther === true)
                                    <option value="{{$otherId}}" @if(old('lookingFor', optional($filledData)['lookingFor'] ?? $job->skill) == $otherId) selected  @endif>Other</option>
                                @endif
                            </select>
                            <div class="invalid-feedback">@error('lookingFor') {{ $message }} @enderror</div>
                        </div>

                        <div class="mb-3 row g-0 d-none" id="otherFeild">
                            <input type="text" class="form-control @error('other') is-invalid @enderror" id="other" name="other" value="{{ old('other', optional($filledData)['other'] ?? $job->other_skill_name) }}">
                            <div class="invalid-feedback">@error('other') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="country" class="form-label text-uppercase text-dark">Country *</label>
                            <select class="form-select @error('country') is-invalid @enderror" name="country" id="country">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    @if(old('country', optional($filledData)['country'] ?? $job->country) == $country->id) @php $select = 'selected' @endphp @else @php $select = null @endphp  @endif
                                    <option value="{{ $country->id }}" {{ $select }}>{{ $country->country }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">@error('country') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="location" class="form-label text-uppercase text-dark">City, Region, Locale *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', optional($filledData)['location'] ?? $job->location) }}">
                            <div class="invalid-feedback">@error('location') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="duration" class="form-label text-uppercase text-dark">Duration *</label>
                            <select class="form-select @error('duration') is-invalid @enderror" name="duration" id="duration">
                                <option value="">Select Duration</option>
                                <option value="1" {{ (old('duration', optional($filledData)['duration'] ?? $job->duration) == 1) ? 'selected' : null }}>One Off</option>
                                <option value="2" {{ (old('duration', optional($filledData)['duration'] ?? $job->duration) == 2) ? 'selected' : null }}>On-going</option>
                                <option value="3" {{ (old('duration', optional($filledData)['duration'] ?? $job->duration) == 3) ? 'selected' : null }}>Permanent</option>
                                <option value="4" {{ (old('duration', optional($filledData)['duration'] ?? $job->duration) == 4) ? 'selected' : null }}>Part-Time</option>
                            </select>
                            <div class="invalid-feedback">@error('location') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <div class="col-sm-6 pe-sm-1">
                                <label for="startDate" class="form-label text-uppercase text-dark">Start Date *</label>
                                <input type="date" class="form-control @error('startDate') is-invalid @enderror" id="startDate" name="startDate" value="{{ old('startDate', optional($filledData)['startDate'] ?? $job->start_date) }}" min="{{ $job->start_date ?? date('Y-m-d') }}">
                                <div class="invalid-feedback">@error('startDate') {{ $message }} @enderror</div>
                            </div>
                            <div class="col-sm-6 ps-sm-1">
                                <label for="endDate" class="form-label text-uppercase text-dark">End Date</label>
                                <input type="date" class="form-control @error('endDate') is-invalid @enderror" id="endDate" name="endDate" value="{{ old('endDate', optional($filledData)['endDate'] ?? $job->end_date) }}" min="{{ $job->start_date ?? date('Y-m-d') }}">
                                <div class="invalid-feedback">@error('endDate') {{ $message }} @enderror</div>
                            </div>
                        </div>
    
                        @if (!empty(old('feeType', optional($filledData)['feeType'] ?? json_decode($job->fee_type))))
                            <div class="mb-3 row g-0" id="itemField">
                                @foreach (old('feeType', optional($filledData)['feeType'] ?? json_decode($job->fee_type)) as $key => $item)
                                    @if ($key > 0)
                                        <div class="itemField mt-3 input-group">
                                            <select class="form-select " id="preferredProjectType" name="feeType[]" aria-describedby="removeSkill{{ $key }}">
                                                <option value="">None</option>
                                                <option value="1" {{ ($item == 1) ? 'selected' : null }}>Paid</option>
                                                <option value="2" {{ ($item == 2) ? 'selected' : null }}>Deferred</option>
                                                <option value="3" {{ ($item == 3) ? 'selected' : null }}>Profit Share</option>
                                                <option value="4" {{ ($item == 4) ? 'selected' : null }}>Low-Pay</option>
                                                <option value="5" {{ ($item == 5) ? 'selected' : null }}>Expenses Only</option>
                                            </select><button class="btn btn-outline-danger" id="removeSkill2" type="button" onclick="removeItem(this)"><i class="bi bi-dash-circle"></i></button>
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    @else
                                        <div class="itemField">
                                            <label for="preferredProjectType" class="form-label text-uppercase text-dark">Fee Type *</label>
                                            <select class="form-select @error('feeType.*') is-invalid @enderror" id="preferredProjectType" name="feeType[]">
                                                <option value="">None</option>
                                                <option value="1" {{ ($item == 1) ? 'selected' : null }}>Paid</option>
                                                <option value="2" {{ ($item == 2) ? 'selected' : null }}>Deferred</option>
                                                <option value="3" {{ ($item == 3) ? 'selected' : null }}>Profit Share</option>
                                                <option value="4" {{ ($item == 4) ? 'selected' : null }}>Low-Pay</option>
                                                <option value="5" {{ ($item == 5) ? 'selected' : null }}>Expenses Only</option>
                                            </select>
                                            <div class="invalid-feedback">@error('feeType.*') {{ $message }} @enderror</div>
                                        </div>
                                    @endif
                                @endforeach
    
                                <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("itemField")' style="width: auto;"><i class="bi bi-plus-lg"></i> add another item</button>
                            </div>
                        @else
                            <div class="mb-3 row g-0" id="itemField">
                                <div class="itemField">
                                    <label for="preferredProjectType" class="form-label text-uppercase text-dark">Fee Type *</label>
                                    <select class="form-select @error('feeType.*') is-invalid @enderror" id="preferredProjectType" name="feeType[]">
                                        <option value="">None</option>
                                        <option value="1">Paid</option>
                                        <option value="2">Deferred</option>
                                        <option value="3">Profit Share</option>
                                        <option value="4">Low-Pay</option>
                                        <option value="5">Expenses Only</option>
                                    </select>
                                    <div class="invalid-feedback">@error('feeType.*') {{ $message }} @enderror</div>
                                </div>
    
                                <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mt-3 px-3 rounded-3" onclick='anotherItem("itemField")' style="width: auto;"><i class="bi bi-plus-lg"></i> add another item</button>
                            </div>
                        @endif
    
                        <div class="mb-3 row g-0">
                            <label for="contactName" class="form-label text-uppercase text-dark">Contact Name *</label>
                            <input type="text" class="form-control @error('contactName') is-invalid @enderror" id="contactName" name="contactName" value="{{ old('contactName', optional($filledData)['contactName'] ?? $job->contact_name) }}">
                            <div class="invalid-feedback">@error('contactName') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="contactEmail" class="form-label text-uppercase text-dark">Contact Email *</label>
                            <input type="email" class="form-control @error('contactEmail') is-invalid @enderror" id="contactEmail" name="contactEmail" value="{{ old('contactEmail', optional($filledData)['contactEmail'] ?? $job->contact_email) }}">
                            <div class="invalid-feedback">@error('contactEmail') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="contactTelephone" class="form-label text-uppercase text-dark">Contact Telephone *</label>
                            <input type="tel" class="form-control @error('contactTelephone') is-invalid @enderror" id="contactTelephone" name="contactTelephone" value="{{ old('contactTelephone', optional($filledData)['contactTelephone'] ?? $job->contact_telephone) }}">
                            <div class="invalid-feedback">@error('contactTelephone') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label class="form-label text-uppercase text-dark">Show my email address *</label>
                            <div class="form-check">
                                <input class="form-check-input @error('showMail') is-invalid @enderror" type="radio" name="showMail" id="hideEmail" value="0" {{ (old('showMail', optional($filledData)['showMail'] ?? $job->show_email) == 0) ? 'checked' : null }}>
                                <label class="form-check-label text-uppercase" for="hideEmail">No</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('showMail') is-invalid @enderror" type="radio" name="showMail" id="showEmail" value="1" {{ (old('showMail', optional($filledData)['showMail'] ?? $job->show_email) == 1) ? 'checked' : null }}>
                                <label class="form-check-label text-uppercase" for="showEmail">Yes</label>
                            </div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label class="form-label text-uppercase text-dark">Show telephone number *</label>
                            <div class="form-check">
                                <input class="form-check-input @error('showTel') is-invalid @enderror" type="radio" name="showTel" id="hideTelephone" value="0" {{ (old('showTel', optional($filledData)['showTel'] ?? $job->show_tel) == 0) ? 'checked' : null }}>
                                <label class="form-check-label text-uppercase" for="hideTelephone">No</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('showTel') is-invalid @enderror" type="radio" name="showTel" id="showTelephone" value="1" {{ (old('showTel', optional($filledData)['showTel'] ?? $job->show_tel) == 1) ? 'checked' : null }}>
                                <label class="form-check-label text-uppercase" for="showTelephone">Yes</label>
                            </div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="director" class="form-label text-uppercase text-dark">Director</label>
                            <input type="text" class="form-control @error('director') is-invalid @enderror" id="director" name="director" value="{{ old('director', optional($filledData)['director'] ?? $job->director) }}">
                            <div class="invalid-feedback">@error('director') {{ $message }} @enderror</div>
                        </div>
    
                        <div class="mb-3 row g-0">
                            <label for="productionCompany" class="form-label text-uppercase text-dark">Production Company</label>
                            <input type="text" class="form-control @error('productionCompany') is-invalid @enderror" id="productionCompany" name="productionCompany" value="{{ old('productionCompany', optional($filledData)['productionCompany'] ?? $job->company) }}">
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
@section('scripts')
    <script>
        const anotherItem = (classorId) => {
            const btn = document.createElement('button');
            let targetArea = document.getElementById(classorId);
            let target = targetArea.querySelector("." + classorId + ":last-of-type");
            let doppleGangers = targetArea.querySelectorAll("." + classorId);
            let totalDopalGangers = doppleGangers.length;
            let clone = target.cloneNode(true);
            btn.classList.add('btn' ,'btn-outline-danger');
            btn.setAttribute("id", "removeSkill" + totalDopalGangers);
            btn.setAttribute("type", "button");
            btn.setAttribute("onclick", "removeItem(this)");
            btn.innerHTML = `<i class="bi bi-dash-circle"></i>`;
            clone.classList.add("mt-3", "input-group");
            if(clone.querySelector('.btn') != null) {
                clone.querySelector('.btn').remove();
            }

            if(clone.querySelector('label') != null) {
                clone.querySelector('label').remove();
            }

            let selectTag = clone.querySelector('select, input');
            selectTag.value = '';
            selectTag.setAttribute("aria-describedby", "removeSkill" + totalDopalGangers);
            selectTag.insertAdjacentElement('afterend', btn);
            target.insertAdjacentElement('afterend', clone);
        };

        const removeItem = (e) => {
            e.parentElement.remove();
        };

        document.addEventListener("DOMContentLoaded", (event) => {
            const skillInput = document.getElementById("lookingFor");
            const check = "{{ Helper::haveOhterSkillField() }}";
            const elem = document.getElementById("otherFeild");
            if (skillInput.value == check) {
                elem.classList.remove("d-none");
            } else {
                elem.classList.add("d-none");
            }
        });

        document.getElementById("lookingFor").addEventListener("change", (event) => {
            const selectedValue = event.target.value;
            const check = "{{ Helper::haveOhterSkillField() }}";
            const elem = document.getElementById("otherFeild");
            if (selectedValue == check) {
                elem.classList.remove("d-none");
            } else {
                elem.classList.add("d-none");
            }
        });
    </script>
@endsection