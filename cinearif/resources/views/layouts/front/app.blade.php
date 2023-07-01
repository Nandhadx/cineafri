<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | CINEAFRI</title>
    @yield('meta')
    <link rel="shortcut icon" href="{{ asset('front_assets/fav_round.png') }}" type="image/png">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/module.css') }}">
    @yield('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-front.header />
    <div id="main" class="w-100">
        <div class="col-12">
            <div class="row g-0">
                <div class="position-relative" style="height: 150px; display:none;">
                    <div class="title-badge position-absolute position-absolute top-50 start-50 translate-middle px-sm-5 px-2 py-1 rounded-3">
                        <span class="text-uppercase">@yield('pageName')</span>
                    </div>
                </div>
            </div>
            @yield('content')
        </div>
    </div>
    <x-front.footer />
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
