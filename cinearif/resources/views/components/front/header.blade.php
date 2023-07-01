<style>
#navbar {
    background: #ffffff;
    border-bottom: 1px solid #ffffff;
}
    </style>
<header id="navbar" role="banner" class="mt-2 w-100 d-none d-sm-none d-md-none d-lg-none d-xl-flex">
    <div class="row w-100 my-3">
        <div class="col-md-2">
            {{-- <a href="{{ route('about') }}">
                <img class="ms-4" src="{{ asset('front_assets/images/logo.png') }}" width="100%" height="auto" alt="logo" srcset="">
            </a> --}}
        </div>
        <div class="col-md-8">
            <a href="{{ route('about') }}">
                <img class="" src="{{ asset('front_assets/images/NNNNN.png') }}" width="50%" height="auto" alt="logo" srcset="" style="
                margin-left: 17.5rem!important;
                margin-bottom: -2rem!important;
            ">
            </a>
            {{-- <ul class="nav justify-content-center text-uppercase" style="margin-top: 1%;">
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('about') }}">about</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('member.list') }}">members</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('service.list') }}">companies</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('jobs.list') }}">film & tv jobs</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('auditions.list') }}">casting calls & auditions</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('notices.list') }}">notices</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('video.list') }}">videos</a>
                </li>
                <li class="nav-item border-end link-border dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">community</a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('com.discourse') }}">discourse</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('com.lounge') }}">advice lounge</a></li>
                    </ul>
                </li>
                @guest
                    <li class="nav-item border-end link-border">
                        <a class="nav-link" href="{{ route('join.individual') }}">join</a>
                    </li>
                @endguest
                @if (auth()->check())
                    <li class="nav-item">
                        <a class="nav-link unique" href="{{ route('logout') }}">logout</a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link unique" href="{{ route('login') }}">login</a>
                    </li>
                @endif
            </ul> --}}
        </div>
        <div class="col-md-2 text-center px-4">
            <a class="border text-uppercase border-light text-decoration-none rounded-3 btn btn-sm btn-orange" href="{{ route('post.on.cine') }}" style="margin-top: 1%;">post on cineafri</a>
        </div>
    </div>
</header>
<header id="navbar" role="banner" class="w-100 d-none d-sm-none d-md-none d-lg-none d-xl-flex">
    <div class="row w-100 my-3">
        <div class="col-md-2">
            {{-- <a href="{{ route('about') }}">
                <img class="ms-4" src="{{ asset('front_assets/images/logo.png') }}" width="100%" height="auto" alt="logo" srcset="">
            </a> --}}
        </div>
        <div class="col-md-8">
            <ul class="nav justify-content-center text-uppercase" style="margin-top: 1%;">
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('about') }}">about</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('member.list') }}">members</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('service.list') }}">companies</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('jobs.list') }}">film & tv jobs</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('auditions.list') }}">casting calls & auditions</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('notices.list') }}">notices</a>
                </li>
                <li class="nav-item border-end link-border">
                    <a class="nav-link" href="{{ route('video.list') }}">videos</a>
                </li>
                <li class="nav-item border-end link-border dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">community</a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('com.discourse') }}">discourse</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('com.lounge') }}">advice lounge</a></li>
                    </ul>
                </li>
                @guest
                    <li class="nav-item border-end link-border">
                        <a class="nav-link" href="{{ route('join.individual') }}">join</a>
                    </li>
                @endguest
                @if (auth()->check())
                    <li class="nav-item">
                        <a class="nav-link unique" href="{{ route('logout') }}">logout</a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link unique" href="{{ route('login') }}">login</a>
                    </li>
                @endif
            </ul>
        </div>
        <div class="col-md-2 text-center px-4">
            {{-- <a class="border text-uppercase border-light text-decoration-none rounded-3 btn btn-sm btn-orange" href="{{ route('post.on.cine') }}" style="margin-top: 1%;">post on cineafri</a> --}}
        </div>
    </div>
</header>
<header id="navbar-sm" role="banner" class="w-100 bg-dark py-3 d-xl-none d-lg-flex d-md-flex d-sm-flex d-flex">
    <div class="container-fluid text-center">
        <a class="btn btn-outline-light my-auto" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-grid-3x2-gap-fill" viewBox="0 0 16 16">
                <path d="M1 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V4zM1 9a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V9zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V9z"/>
            </svg>
            MENU
        </a>
        <div class="collapse mt-3" id="collapseExample">
            <div class="w-100">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('about') }}">About</a></li>
                    <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('member.list') }}">Members</a></li>
                    <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('service.list') }}">Companies</a></li>
                    <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('jobs.list') }}">Film & TV Jobs</a></li>
                    <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('auditions.list') }}">Casting Calls & Auditions</a></li>
                    <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('notices.list') }}">Notices</a></li>
                    <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('video.list') }}">Videos</a></li>
                    <li class="list-group-item bg-dark border-light px-0">
                        <a class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="collapse" href="#communityOptions" role="button" aria-expanded="false" aria-controls="communityOptions">Community</a>
                        <div class="collapse" id="communityOptions">
                            <ul class="list-group list-group">
                                <li><a class="list-group-item border-dark" href="{{ route('com.discourse') }}">discourse</a></li>
                                <li><a class="list-group-item border-dark" href="{{ route('com.lounge') }}">advice lounge</a></li>
                            </ul>
                        </div>
                    </li>
                    @guest
                        <li class="list-group-item bg-dark border-light"><a class="text-white text-decoration-none" href="{{ route('join.individual') }}">Join</a></li>
                    @endguest
                    <li class="list-group-item bg-dark border-light"><a class="text-decoration-none unique" href="{{ route('post.on.cine') }}">Post on Cineafri</a></li>
                    @if (auth()->check())
                        <li class="list-group-item bg-dark border-light"><a class="text-decoration-none unique" href="{{ route('logout') }}">Logout</a></li>
                    @else
                        <li class="list-group-item bg-dark border-light"><a class="text-decoration-none unique" href="{{ route('login') }}">Login</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</header>
