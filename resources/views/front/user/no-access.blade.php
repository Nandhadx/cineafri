<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Access Denied | CINEAFRI</title>
    <link rel="shortcut icon" href="{{ asset('front_assets/favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/module.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-front.header />
    <div id="main" class="w-100" style="background: #ff7a4d;">
        <div class="col-12">
            <div class="row w-100 g-0">
                <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2">
                    <p class="text-white text-uppercase fs-2 fw-bold" style="font-family: 'Antonio Regular'; letter-spacing: 2px;">
                        <a class="text-dark text-decoration-none" href="{{ route('login') }}">login</a> or <a class="text-dark text-decoration-none" href="{{ route('join') }}">join</a> {{ (isset($isPost) && $isPost) ? 'to post': 'to view this page' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    <x-front.footer />
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>