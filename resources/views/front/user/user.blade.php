@extends('layouts.front.variantColor')
@section('title', (!empty($user->name)) ? $user->name : $user->username)
@section('meta')
<meta name="description" content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
@endsection
@section('pageName', 'members\'s page')
@section('styles')
<style>
    #userInfo {
        letter-spacing: 1px;
        font-size: 15px;
    }
    #userInfo svg {
        height: 16px;
        width: 16px;
    }
    .btn-orangish, .btn-orangish:hover {
        background-color: #f7931e;
    }
    .btn-bluish, .btn-bluish:hover {
        background-color: #7396FF;
    }
    .btn-greyish, .btn-greyish:hover {
        background-color: #b3b3b3;
    }
    .user-avatar {
        width: 30px;
        height: 30px;
    }
    .anchor {
        text-decoration: none;
        color: #000000;
    }
    .anchor:hover {
        font-weight: bold;
        color: #000000;
    }
    .cine-tab-link {
        color: #000000 !important;
    }
    .cine-tab-link.active {
        background-color: #ff7a4d !important;
        color: #ffffff !important;
        border-color: #ff7a4d !important;
    }
</style>
@endsection
@section('content')
<div class="row w-100 g-0">
    @if(session('success'))
        <div class="alert alert-success cine-alert d-flex mx-auto align-items-center alert-dismissible fade show" role="alert" style="width: auto;">
            <span class="d-block me-2"><i class="bi bi-check-circle-fill"></i></i></span>
            <div>
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @error('critical')
        <div class="alert alert-danger cine-alert d-flex mx-auto align-items-center alert-dismissible fade show" role="alert" style="width: auto;">
            <span class="d-block me-2"><i class="bi bi-exclamation-diamond-fill"></i></span>
            <div>
                {{ $message }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @enderror
    <div class="w-100 d-flex flex-row justify-content-center align-items-center th-container px-2 pb-5">
        <div class="col-sm-6 mb-5">
            <div class="row g-0">
                <div class="col-sm-6 ps-5 position-relative" style="background: #999;">
                    <div class="user-basic py-5">
                        @if (!empty($user->is_company == 0))
                            <p class="text-white text-uppercase mb-0 name">{{ $user->name }}</p>
                            @isset($user->detail->skills)
                                <p class="text-white text-uppercase skill">{{ Helper::skill(json_decode($user->detail->skills)[0]) }}</p>
                            @endisset
                        @else
                            <p class="text-white text-uppercase mb-0 name">{{ $user->detail->business_name ?? "" }}</p>
                            @isset($user->detail->services)
                                <p class="text-white text-uppercase skill">{{ Helper::service(json_decode($user->detail->services)[0]) }}</p>
                            @endisset
                        @endif
                        <p class="text-white text-uppercase skill">Based in: @if (!empty($user->detail->city_or_province)){{ $user->detail->city_or_province . ','}} @endif @if (!empty($user->detail->country)) {{ Helper::country($user->detail->country) }} @endif</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    @if (!empty($user->detail->image))
                        <img class="img-fluid" src="{{ asset('membersFile/' . base64_encode($user->id) . '/' . $user->detail->image) }}" />
                    @else
                        <img class="img-fluid" src="{{ asset('front_assets/images/member-default.jpg') }}" />
                    @endif
                </div>
            </div>
            <div class="row g-0">
                <div class="col-sm-12" style="background: #f5f5f5;">
                    <div class="p-5 user-info" style="letter-spacing: 2px;">

                        @if (!empty($user->detail->resume))
                            <div class="mb-3 blog">
                                {!! $user->detail->resume !!}
                            </div>
                        @endif

                        <div id="userInfo" class="fw-bold">
                            @if ($user->is_company == 1 && !empty($user->name))
                                <p>
                                    <span class="text-uppercase">Contact Name:</span>
                                    <span class="text-orange text-uppercase">{{ $user->name }}</span>
                                </p>
                            @endif

                            <p>
                                @if ($user->is_company == 0)
                                    <span class="text-uppercase">Skills/Job Title:</span>
                                    @isset($user->detail->skills)
                                        @foreach(json_decode($user->detail->skills) as $index => $skill)
                                            @if($index > 0)
                                                <span class="text-orange text-uppercase"> / {{ Helper::skill($skill) }}</span>
                                            @else
                                                <span class="text-orange text-uppercase">{{ Helper::skill($skill) }}</span>
                                            @endif
                                        @endforeach
                                    @endisset
                                @else
                                    <span class="text-uppercase">Field/Sector:</span>
                                    @isset($user->detail->services)
                                        @foreach(json_decode($user->detail->services) as $index => $service)
                                            @if($index > 0)
                                                <span class="text-orange text-uppercase"> / {{ Helper::service($service) }}</span>
                                            @else
                                                <span class="text-orange text-uppercase">{{ Helper::service($service) }}</span>
                                            @endif
                                        @endforeach
                                    @endisset
                                @endif
                            </p>

                            @if ($user->is_company == 0 && !empty($user->detail->skill_level))
                                <p>
                                    <span class="text-uppercase">Skill Level:</span>
                                    <span class="text-orange text-uppercase">{{ $user->detail->skill_level }}</span>
                                </p>
                            @endif

                            @if ($user->is_company == 0 && !empty($user->detail->preferred_project_type) && !empty(json_decode($user->detail->preferred_project_type)[0]))
                                <p>
                                    <span class="text-uppercase">Project Type:</span>
                                    @foreach (json_decode($user->detail->preferred_project_type) as $index => $project_tpye)
                                        @if ($index > 0)
                                            <span class="text-orange text-uppercase">/ {{ Helper::projectType($project_tpye) }}</span>
                                        @else
                                            <span class="text-orange text-uppercase">{{ Helper::projectType($project_tpye) }}</span>
                                        @endif
                                    @endforeach
                                </p>
                            @endif

                            @if (isset($user->detail->equipment) && !empty($user->detail->equipment))
                                <p>
                                    <span class="text-uppercase">{{ ($user->is_company == 1) ? 'Facilities & equipment' : 'Tools/Equipment' }}:</span>
                                    <span class="text-orange text-uppercase">{{ $user->detail->equipment }}</span>
                                </p>
                            @endif

                            @if (isset($user->detail->guardian_name) && isset($user->detail->is_adult) && !empty($user->detail->guardian_name && $user->detail->is_adult == 0))
                                <p>
                                    <span class="text-uppercase">Guardian:</span>
                                    <span class="text-orange text-uppercase">{{ $user->detail->guardian_name }}</span>
                                </p>
                            @endif
                            @if (isset($user->detail->agent) && !empty($user->detail->agent))
                                <p>
                                    <span class="text-uppercase">Agent:</span>
                                    <span class="text-orange text-uppercase">{{ $user->detail->agent }}</span>
                                </p>
                            @endif

                            @if (isset($user->detail->websites) && !empty($user->detail->websites && !empty(json_decode($user->detail->websites)[0])))
                                <p>
                                    <span class="text-uppercase">Website[s]:</span>
                                    @if (count(json_decode($user->detail->websites)) > 1)
                                        <br>
                                    @endif
                                    @foreach (json_decode($user->detail->websites) as $website)
                                        <a href="{{ $website }}" target="_blank" class="unique text-uppercase">{{ $website }}</a><br>
                                    @endforeach
                                </p>
                            @endif

                            @if (!empty($user->detail->video_links) && !empty(json_decode($user->detail->video_links)[0]))
                                <p>
                                    <span class="text-uppercase">Video Links:</span><br>
                                    @if (!empty(json_decode($user->detail->video_links)[0]))
                                        @foreach (json_decode($user->detail->video_links) as $video)
                                            <a href="{{ $video }}" target="_blank" class="unique text-uppercase">{{ $video }}</a><br>
                                        @endforeach
                                    @endif
                                </p>
                            @endif

                            @if (!empty($user->detail->audio_links) && !empty(json_decode($user->detail->audio_links)[0]))
                                <p>
                                    <span class="text-uppercase">Audio Links:</span><br>
                                    @if (!empty(json_decode($user->detail->audio_links)[0]))
                                        @foreach (json_decode($user->detail->audio_links) as $audio)
                                            <a href="{{ $audio }}" target="_blank" class="unique text-uppercase">{{ $audio }}</a><br>
                                        @endforeach
                                    @endif
                                </p>
                            @endif

                            @if ($graphicFiles->isNotEmpty())
                                <p>
                                    <span class="text-uppercase">Sample of works:</span><br>
                                    @foreach ($graphicFiles as $file)
                                        <x-front.file-icon file-name="{{ $file->file }}" /> <a href="{{ asset('membersFile/' . base64_encode($user->id) . '/' . $file->file) }}" class="unique text-uppercase" >{{ $file->file }}</a><br>
                                    @endforeach
                                </p>
                            @endif

                            @if (isset($user->detail->whatsapp) && !empty($user->detail->whatsapp))
                                <p>
                                    <span class="text-uppercase">WhatsApp:</span>
                                    <span class="text-orange text-uppercase">{{ $user->detail->whatsapp }}</span>
                                </p>
                            @endif

                            @if (isset($user->detail->skype) && !empty($user->detail->skype))
                                <p>
                                    <span class="text-uppercase">Skype:</span>
                                    <span class="text-orange text-uppercase">{{ $user->detail->skype }}</span>
                                </p>
                            @endif

                            @if (isset($user->detail->facebook) && !empty($user->detail->facebook))
                                <p>
                                    <span class="text-uppercase">Facebook:</span>
                                    <a href="{{ $user->detail->facebook }}" target="_blank" class="unique text-uppercase">{{ $user->detail->facebook }}</a>
                                </p>
                            @endif

                            @if (isset($user->detail->instagram) && !empty($user->detail->instagram))
                                <p>
                                    <span class="text-uppercase">Instagram:</span>
                                    <a href="{{ $user->detail->instagram }}" target="_blank" class="unique text-uppercase">{{ $user->detail->instagram }}</a>
                                </p>
                            @endif

                            @if (isset($user->detail->linkedin) && !empty($user->detail->linkedin))
                                <p>
                                    <span class="text-uppercase">Linkedin:</span>
                                    <a href="{{ $user->detail->linkedin }}" target="_blank" class="unique text-uppercase">{{ $user->detail->linkedin }}</a>
                                </p>
                            @endif
                        </div>

                        @if ($tagMeta->isNotEmpty())
                            @foreach ($tagMeta as $meta)
                                <span class="badge bg-secondary cine-tag">{{ $meta->tag->tag_name }}</span>
                            @endforeach
                            <br>
                        @endif

                        @if (auth()->user()->id != $user->id)
                            <a href="{{ route('user.contact', ['id' => urlencode(base64_encode($user->id))]) }}" class="btn btn-sm mt-3 btn-contact text-white btn-bluish">Contact Member</a>
                            @if (auth()->user()->is_admin == 1)
                                <a href="{{ route('admin.user.edit', ['user' => urlencode(base64_encode($user->id))]) }}" class="btn btn-sm mt-3 btn-contact text-white btn-bluish">Edit {{$user->username}}'s Profile</a>
                            @endif
                            <a href="{{ route('toggle.follow', ['id' => urlencode(base64_encode($user->id))]) }}" class="btn btn-sm mt-3 btn-contact text-white px-4 btn-orangish">{{ (!empty($isFollowing)) ? 'Unfollow' : 'Follow'  }}</a>
                            <a href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-sm mt-3 btn-contact text-white px-4 btn-greyish">{{ $totalFollowers ?? 0 }} Followers | {{ $following ?? 0 }} Following</a> 
                        @else
                            <a href="{{ route('user.edit') }}" class="btn btn-sm mt-3 btn-contact text-white btn-bluish">Edit Profile</a>
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-sm mt-3 btn-contact text-white px-4 btn-greyish">{{ $totalFollowers ?? 0 }} Followers | {{ $following ?? 0 }} Following</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="myModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" style="height: 400px;">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type = "button" class = "btn-close" data-bs-dismiss="modal" aria-label="close"></button>
            </div>
            <div class="modal-body">
                <nav>
                    <div class="nav nav-tabs justify-content-center nav-fill mb-3" id="nav-tab" role="tablist">
                        <button class="nav-link cine-tab-link cine-text active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Followers</button>
                        <button class="nav-link cine-tab-link cine-text" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Following</button>
                    </div>
                </nav>
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                        <div id="followerScroll">
                            <ul id="follower-list" class="list-group" data-page-start="1" data-page-end></ul>
                            <x-front.custom-spinner key="loader-one" /> 
                        </div>
                    </div>
                    <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                        <div id="followingScroll">
                            <ul id="following-list" class="list-group" page-start="1" page-end></ul>
                            <div id="loading">
                                <div class="circle1"></div>
                                <div class="circle1"></div>
                                <div class="circle1"></div>
                            </div>
                            <x-front.custom-spinner key="loader-two"/> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script>
        const loaderOne = document.getElementById('loader-one');
        const loaderTwo = document.getElementById('loader-two');
        const followerListContainer = document.getElementById("follower-list");

        const followerRequest = (page = 1) => {
            loaderOne.classList.remove('d-none');
            followerListContainer.setAttribute("data-page-start", parseInt(page) + 1 ?? 1);
            axios.get("{{ route('api.follower.list',['id' => urlencode(base64_encode   ($user->id))])}}" + `?page=${page}`, {
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Authorization': 'Bearer {{ $accessToken }}'
                }
            }).then(response => {
                loaderOne.classList.add('d-none');
                const result = response.data;
                const followerData = result.data;
                const followerDetails = followerData.data;
                followerListContainer.setAttribute("data-page-end", parseInt(followerData.last_page) ?? 1);
                if (followerDetails.length > 0) {
                    followerDetails.forEach((item) => {
                        let list  = document.createElement ("li");
                        let image = document.createElement("img");
                        let anchor = document.createElement("a");
                        image.setAttribute("src", "{{ asset('membersFile') }}" + "/" + btoa(item.follower_id) + "/" + item.follower_detail.image );
                        anchor.setAttribute("href", "{{ url('user') }}" + "/" + btoa(item.follower_id));
                        anchor.setAttribute("target", "_blank");
                        anchor.classList.add("anchor", "ps-2", "help-text");
                        image.className = "bg-info rounded-circle user-avatar display";
                        anchor.innerHTML = item.follower_data.name;
                        list.classList.add('list-group-item', 'list-group-item-action');
                        list.appendChild(image);
                        list.appendChild(anchor);
                        followerListContainer.appendChild(list);
                    });
                }else{
                    loaderOne.classList.add('d-none');
                    followerListContainer.innerHTML = '<li class="list-group-item text-center help-text">You have no followers!</li>';
                }
            });
        };
        const followingListContainer = document.getElementById("following-list");
        const followingRequest = (page = 1)=> {
            loaderTwo.classList.remove('d-none');
            followingListContainer.setAttribute("page-start", parseInt(page) + 1 ?? 1);
            axios.get("{{ route('api.following.list',['id' => urlencode(base64_encode($user->id))])  }}" + `?page=${page}`, {
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Authorization': 'Bearer {{ $accessToken }}'
                }
            }).then(response => {
                loaderTwo.classList.add('d-none');
                const result = response.data;  
                const followingData = result.data;
                const followingDetails = followingData.data;
                followingListContainer.setAttribute("page-end", parseInt(followingData.last_page) ?? 1);
                if (followingDetails.length > 0) {
                    followingDetails.forEach((item) => {
                        let list  = document.createElement ("li");
                        let image = document.createElement ("img");
                        let anchor = document.createElement ("a");
                        image.setAttribute("src", "{{ asset('membersFile') }}" + "/" + btoa(item.following_id) + "/" + item.following_detail.image );
                        anchor.setAttribute("href" ,"{{ url('user') }}" + "/" + btoa(item.following_id));
                        anchor.setAttribute("target", "_blank");
                        anchor.classList.add("anchor", "ps-2", "help-text");
                        image.className = "bg-info rounded-circle user-avatar display";
                        anchor.innerHTML = item.following_data.name;
                        list.classList.add('list-group-item', 'list-group-item-action');
                        list.appendChild(image);
                        list.appendChild(anchor);
                        followingListContainer.appendChild(list);
                    });
                } else {
                    loaderTwo.classList.add('d-none');
                    followingListContainer.innerHTML = '<li class="list-group-item text-center help-text">You are not following anyone!</li>';
                }
            });
        };

        const executeFollowerRequest = () => {
            const pageStart = document.getElementById("follower-list").getAttribute("data-page-start") ?? 1;
            const pageEnd = document.getElementById("follower-list").getAttribute("data-page-end") ?? 1;
            setTimeout(() => {
                setTimeout(() => {
                    (pageStart <= pageEnd) && followerRequest(pageStart);
                },300);
            },1000);
        };

        const executeFollowingRequest = () => {
            const pageStart = document.getElementById("following-list").getAttribute("page-start") ?? 1;
            const pageEnd = document.getElementById("following-list").getAttribute("page-end") ?? 1;
            setTimeout(() => {
                setTimeout(() => {
                    (pageStart <= pageEnd) && followingRequest(pageStart);
                },300);
            },1000);
        };

        document.querySelector("#myModal .modal-dialog-scrollable .modal-body").addEventListener("scroll", (event) => {
            const firstTab = document.getElementById('nav-home-tab');
            if (firstTab.classList.contains("active")) {
                const { scrollHeight, scrollTop, clientHeight } = event.target;
                if (Math.abs(scrollHeight - clientHeight - scrollTop) < 1) {
                    executeFollowerRequest();
                }
            } else {
                const { scrollHeight, scrollTop, clientHeight } = event.target;
                if (Math.abs(scrollHeight - clientHeight - scrollTop) < 1) {
                    executeFollowingRequest();
                }
            }
        });

        followerRequest();
        followingRequest();
    </script>
@endsection
