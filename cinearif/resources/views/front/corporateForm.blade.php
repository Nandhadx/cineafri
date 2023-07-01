@extends('layouts.front.variantBg')
@section('title', 'User Account')
@section('pageName', 'company membership')
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('styles')
<style>
    .cine-pop {
        font-family: 'Antonio Regular';
    }
</style>
@endsection
@section('content')
<div class="row w-100 g-0 ">
    <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2">
        <div class="row g-0 justify-content-center w-100">
            <div class="col-xl-4 col-lg-7 col-sm-7">
                <div class="card form-contianer w-100 mb-5">
                    <div class="card-body p-2">
                        <form class="form-bg p-5" id="registerForm" enctype="multipart/form-data">
                            <p class="text-center"><strong>MEMBERSHIP IS FREE</strong></p>
                            <p class="text-center">You may have separate Individual and Corporate membership accounts, for your personal practice and company/service, respectively.</p>
                            <a href="{{ route('eligibility', ['target' => 'company']) }}" class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3 mb-3">click here for full eligibility list</a>
                            @honeypot
                            <x-front.membership-navigator />
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('company') is-invalid @enderror" id="company" placeholder="Company/Business Name" name="company" value="{{ old('company') }}">
                                <label class="text-uppercase" for="company">Company/Business Name</label>
                                <div class="invalid-feedback">@error('company') {{ $message }} @enderror</div>
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select @error('country') is-invalid @enderror" id="country" aria-label="Country" name="country">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    @if(old('country') == $country->id) @php $selected = 'selected' @endphp @else @php $selected = null @endphp @endif
                                    <option value="{{ $country->id }}" {{ $selected }}>{{ $country->country }}</option>
                                    @endforeach
                                </select>
                                <label class="text-uppercase" for="country">Country</label>
                                <div class="invalid-feedback">@error('country') {{ $message }} @enderror</div>
                            </div>

                            <div class="form-floating mb-3" id="service">
                                <select class="form-select @error('serviceType.*') is-invalid @enderror" id="serviceType" aria-label="Skill Type" name="serviceType[]">
                                    <option value="">Select Service</option>
                                    @php
                                        $containOther = false;
                                        $otherId= null;
                                    @endphp
                                    @foreach($services as $service)
                                        @if ($service->services === "Other" || $service->services === "other")
                                            @php 
                                            $containOther = true;
                                            $otherId = $service->id;
                                            @endphp
                                            @php continue @endphp
                                        @endif
                                        <option value="{{ $service->id }}">{{ $service->services }}</option>
                                    @endforeach
                                    @if ($containOther === true)
                                        <option value="{{$otherId}}">Other</option>
                                    @endif
                                </select>
                                <label class="text-uppercase" for="serviceType">Service Type</label>
                                <div class="invalid-feedback">@error('serviceType.*') {{ $message }} @enderror</div>
                            </div>

                            <div id="extras"></div>

                            <button type="button" class="btn form-btn-blue text-white text-uppercase border border-light d-block mx-auto px-3 rounded-3 mb-3" onclick="anotherService()"><i class="bi bi-plus-lg"></i> add another service</button>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" placeholder="Username" name="username" value="{{ old('username') }}">
                                <label class="text-uppercase" for="username">Username</label>
                                <div class="invalid-feedback">@error('username') {{ $message }} @enderror</div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="E-mail Address" name="email" value="{{ old('email') }}">
                                <label class="text-uppercase" for="email">E-mail Address</label>
                                <div class="invalid-feedback">@error('email') {{ $message }} @enderror</div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="file" class="form-control cine-file-input @error('profilePhoto') is-invalid @enderror" id="profilePhoto" placeholder="Profile Photo (500X388 / 2MB MAX)" name="profilePhoto" accept="image/*" style="padding-top: 2rem; padding-bottom: 2rem;">
                                <div class="mt-2 w-100"><img class="img-fluid mx-auto d-block" id="avatar" src=""></div>
                                <label class="text-uppercase" for="profilePhoto"  style="font-size: 16px">Profile Photo (500X388 / 7MB MAX)</label>
                                <div class="invalid-feedback">@error('profilePhoto') {{ $message }} @enderror</div>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input @error('acceptTerms') is-invalid @enderror"" type="checkbox" value="yes" id="acceptTerms" name="acceptTerms" >
                                <label class="form-check-label" for="flexCheckChecked">
                                    I agree to CINEAFRI <a class="unique " href="{{ route('terms') }}">Terms and Conditions, Privacy and Security Policies</a>.
                                </label>
                                <div class="invalid-feedback">@error('acceptTerms') {{ $message }} @enderror</div>
                            </div>
                            <button class="btn form-btn text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" id="submitBtn">join</button>

                        </form>
                    </div>
                </div>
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
                       <button type="button" class="btn  button-cancel btn-orange text-white" data-bs-dismiss="modal">OK</button>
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
                        <button type="button" class="btn  button-cancel btn-orange text-white" data-bs-dismiss="modal">OK</button>
                    </div>
            </div>  
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    const anotherService = () => {
        const div = document.createElement('div');
        const btn = document.createElement('button');
        const errDiv = document.createElement('div');

        div.classList.add('input-group', 'flex-nowrap', 'align-items-start', 'mb-3');
        btn.setAttribute('type', 'button');
        btn.style.height = '58px';
        btn.classList.add('btn', 'btn-danger');
        btn.setAttribute("onclick", "removeItem(this)");
        btn.innerHTML = `<i class="bi bi-dash-circle"></i>`;

        let skillFeild = document.getElementById('service');
        let clone = skillFeild.cloneNode(true);

        clone.classList.remove('mb-3');
        clone.classList.add('flex-grow-1');
        clone.querySelector('select').classList.remove('is-invalid');

        div.appendChild(clone);
        document.getElementById('extras').appendChild(div);

        div.querySelector('#service').insertAdjacentElement('afterend', btn);
    }

    const removeItem = (e) => {
        e.parentElement.remove();
    }

    // Crop Profile photo
    window.addEventListener('DOMContentLoaded', function() {
        let avatar = document.getElementById('avatar');
        let image = document.getElementById('croppedTarget');
        let input = document.getElementById('profilePhoto');
        let target = document.getElementById('modal');
        let alert = document.getElementById('alert');
        let submitBtn = event.target.submitBtn;
        let myModal = new bootstrap.Modal(target, {
            backdrop: 'static'
        });

        var canvasData;
        let cropper;

        input.addEventListener("change", function(e) {
            const file = e.target.files[0];
            image.onload = function() {
                if ((this.width < 470 || this.height < 355)) {
                    let dimensionlAlert = new bootstrap.Modal(document.getElementById('imageValidate'), { backdrop: 'static' });                
                    dimensionlAlert.show();
                } else {
                    myModal.show();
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

        target.addEventListener('shown.bs.modal', function() {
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

            document.getElementById('crop').addEventListener('click', function() {
                let canvas;
                if (cropper) {
                    canvas = cropper.getCroppedCanvas({
                        width: 470,
                        height: 355,
                    });
                    avatar.src = canvas.toDataURL();
                    localStorage.setItem("cine_blob", canvas.toDataURL());
                }
                myModal.hide();
            });

            target.addEventListener('hidden.bs.modal', function() {
                if (cropper) {
                    canvasData = cropper.getCanvasData();
                    cropper.destroy();
                }
                cropper = null;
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

    document.getElementById("registerForm").addEventListener("submit", (event) => {
        event.preventDefault();
        const endPointURL = "{{ route('api.join.corporate')}}";
        const sweetElement = document.querySelector("input[autocomplete='nope']");
        let formData = new FormData;
        let imageBlobCorporate = localStorage.getItem("cine_blob");
        let serviceType = document.querySelectorAll("#serviceType");

        if (sweetElement) {
            if (sweetElement.name.includes("{{ env('HONEYPOT_NAME') }}")) {
                formData.append(sweetElement.name, sweetElement.value);
                formData.append("{{ env('HONEYPOT_VALID_FROM') }}", document.querySelector("[name='{{ env('HONEYPOT_VALID_FROM') }}']").value);
            }
        }

        for (let i = 0; i < serviceType.length; i++) {
            formData.append("serviceType[]", serviceType[i].value);
        }

        formData.append("company", event.target.company.value);
        formData.append("country", event.target.country.value);
        formData.append("username", event.target.username.value);
        formData.append("email", event.target.email.value);
        if (document.getElementById("acceptTerms").checked) {
            formData.append("acceptTerms", event.target.acceptTerms.value);
        } else {
            formData.append("acceptTerms", "");
        }

        if (imageBlobCorporate !== null || undefined) {
            formData.append("profilePhoto", dataURItoBlob(imageBlobCorporate));
        }
        submitBtn.setAttribute("disabled", "disabled");
        submitBtn.innerHTML = 'Please wait <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

        fetch(endPointURL, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                localStorage.removeItem("cine_blob");
                if (!data.success) {
                    avatar.setAttribute('src', '');
                    document.getElementById('profilePhoto').value = "";
                    document.querySelectorAll(".invalid-feedback").forEach((item) => {
                        item.parentElement.children[0].classList.remove("is-invalid");
                        item.innerHTML = "";
                    });
                    let validationErrors = data.data;
                    let keys = Object.keys(validationErrors);
                    let service = document.querySelectorAll("#serviceType");
                    
                    if (keys.length > 0) {
                        keys.forEach(key => {
                            const errMsg = validationErrors[key][0];
                            if (key.match(/serviceType.*/)) {
                                let splitTermArr = key.split(".");
                                service[parseInt(splitTermArr[1])].classList.add("is-invalid");
                                service[parseInt(splitTermArr[1])].parentElement.querySelector(".invalid-feedback").innerHTML = errMsg;
                            } else {
                                let elem = document.getElementById(key);
                                elem.classList.add("is-invalid");
                                elem.parentElement.querySelector(".invalid-feedback").innerHTML = errMsg;
                            }
                        });
                    }
                    submitBtn.removeAttribute("disabled", "disabled");
                    submitBtn.innerHTML = 'join';
                } else {
                    window.location.href = "{{ route('login') }}";
                }
            })
            .catch(err => {
                localStorage.removeItem("cine_blob");
                submitBtn.removeAttribute("disabled", "disabled");
                submitBtn.innerHTML = 'join';
                avatar.setAttribute('src', '');
                document.getElementById('profilePhoto').value = "";
                console.error(err);
                let formAlert = new bootstrap.Modal(document.getElementById('unexpectedError'), { backdrop: 'static' });
                formAlert.show();
            });
    });
</script>
@endsection