<footer id="footer" class="w-100 d-inline-block">
    <div class="row g-0 w-100 mt-1">
        <div class="w-100 mb-3">
            <ul class="nav justify-content-center text-uppercase lh-1 mt-3">
                {{-- <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle border-end link-border" data-bs-toggle="dropdown" href="javascript:;" role="button" aria-expanded="false">community</a>
                    <ul class="dropdown-menu" style="background: #ff7a4d">
                        <li><a class="dropdown-item" href="{{ route('com.discourse') }}">discourse</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('com.lounge') }}">advice lounge</a></li>
                    </ul>
                </li> --}}
                @auth
                    <li class="nav-item">
                        <a class="nav-link border-end link-border" href="{{ route('user.post.list') }}">my posts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link border-end link-border" href="{{ route('user.edit') }}">my profile</a>
                    </li>
                @endauth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">contact us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('ad.rates') }}">Advertising</a>
                </li>
                <li class="nav-item">
                    <a class="d-block border border-light text-decoration-none rounded-3 btn-orange" href="{{ route('post.on.cine') }}">post on cineafri</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="row w-100 text-center pb-5 g-0 px-2">
        @if (!empty(Helper::footerContent()))
            <div class="pt-5 f-content">
                {!! Helper::footerContent()->upper_body !!}
                {!! Helper::footerContent()->lower_body !!}
            </div>
        @else
            <h2 class="my-5 block-title">SERVING THE MOST CREATIVE CONTINENT ON EARTH</h2>
            <p><strong>SNAIL MAIL ADDRESS &amp; PHONE NUMBERS</strong><br>CINEAFRI, 60 SWINLEY HOUSE, REDHILL STREET, LONDON, UNITED KINGDOM KW1 4BB<br>TEL: <a class="p-0 text-white text-decoration-none" href="tel:+442073884676">+ 44 207 3884676</a> / <a class="p-0 text-white text-decoration-none" href="tel:+447491333424">+ 44 7491 333424</a></p>
        @endif
    </div>
</footer>