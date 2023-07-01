<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CINEAFRI</title>
    <meta name="description"
        content="Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.">
    <link rel="shortcut icon" href="{{ asset('front_assets/favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/module.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
    <style>
        .btn-intro {
            background-color: #bd7575;
        }
    </style>
</head>

<body>
    <div id="main" class="w-100">
        <div id="not-mini" class="d-none d-sm-flex">
            <div class="slider w-100 position-relative">
                {{-- W3 Slider --}}
                <img class="slide img-fluid" src="{{ asset('front_assets/images/CINEAFRI_HOME_IMAGE1.fw.png') }}" alt="Background">
                <div class="position-absolute px-4 translate-middle" style="left: 50%; top: 80%;">
                    {{-- <img src="{{ asset('front_assets/images/ca_logo.png') }}" class="img-fluid logo" alt="Logo"> --}}
                    <a href="{{ route('member.list') }}"
                        class="btn btn-dark border border-black text-white text-uppercase rounded-3 d-block mb-3 mt-sm-3 mt-2 btn-sm px-4 float-end btn-enter">Enter</a>
                </div>
            </div>
        </div>

        <div id="mini" class="d-flex d-sm-none">
            <div class="slider w-100 position-relative">
                {{-- W3 Slider --}}
                <img class="slide img-fluid" src="{{ asset('front_assets/images/mobile.PNG') }}" alt="Background">
                <div class="position-absolute px-4 start-0 translate-end" style="top: 70%;left: 33% !important;">
                    {{-- <img src="{{ asset('front_assets/images/ca_logo.png') }}" class="img-fluid logo" alt="Logo"> --}}
                    <a href="{{ route('member.list') }}"
                        class="btn btn-dark border border-white text-uppercase text-white mx-auto d-block mb-3 mt-5 rounded-pill btn-sm px-4 text-center btn-enter">Enter</a>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('vendor/w3/w3.js') }}"></script>
    <script type="text/javascript">
        w3.slideshow("#not-mini .slider > .slide", 5000);
        w3.slideshow("#mini .slider > .slide", 5000);
    </script>
</body>

</html>
