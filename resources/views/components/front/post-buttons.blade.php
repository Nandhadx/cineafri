@php
    $currentRouteName =  request()->route()->getName();
    $currentRouteParams = request()->route()->parameters;

    switch ($currentRouteName) {
        case 'jobs.job':
            $editURL = route("edit.job", $currentRouteParams);
            break;
        case 'auditions.audition':
            $editURL = route("edit.audition", $currentRouteParams);
            break;
        case 'notice.notice':
        $editURL = route("edit.notice", $currentRouteParams);
            break;
        default:
            $editURL = "javascript:void(0)";
            break;
    }
@endphp
<div class="d-flex mt-3">
    <div style="width: auto;">
        @auth
            @if (auth()->user()->id != $userId && auth()->user()->is_admin === 0)
                <button class="btn btn-sm btn-contact text-white text-uppercase px-4" style="background: #7396FF;" onclick="showApplicationForm()">Apply</button>
            @elseif(auth()->user()->id != $userId && auth()->user()->is_admin === 1)
                <button class="btn btn-sm btn-contact text-white text-uppercase px-4" style="background: #7396FF;" onclick="showApplicationForm()">Apply</button>
                <a href="{{ $editURL }}" class="btn btn-sm btn-contact text-white text-uppercase px-4 ms-3" style="background: #7396FF;">Edit</a>
            @else
                <a href="{{ $editURL }}" class="btn btn-sm btn-contact text-white text-uppercase px-4" style="background: #7396FF;">Edit</a>
            @endif
        @endauth
        @guest
            <a href="{{ route('login') }}" class="btn btn-sm btn-contact text-white text-uppercase px-4" style="background: #7396FF;">Log in to apply</a>
        @endguest
    </div>

    <!-- AddToAny BEGIN -->
    <div class="a2a_kit a2a_kit_size_32 a2a_default_style ms-3">
        <a class="a2a_dd" href="https://www.addtoany.com/share"></a>
        <a class="a2a_button_facebook"></a>
        <a class="a2a_button_twitter"></a>
        <a class="a2a_button_pinterest"></a>
    </div>
    <script async src="https://static.addtoany.com/menu/page.js"></script>
    <!-- AddToAny END -->
</div>