@extends('layouts.front.app')
@section('title', 'Advertising')
@section('pageName', 'advertising')
@section('meta')
    <meta name="keywords" content="">
    <meta name="description" content="CineAfri was founded by Ishmael Annobil, the London-based poet, filmmaker, journalist, digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of 11, and entered journalism soon after high school. He has directed several keynote art documentaries, including Hornsleth: Product of Love, Kenji Yoshida: Artist of the Soul; and In the Presence of Awe: The Transvangarde.">
@endsection
@section('content')
    <div class="row w-100 g-0">
        <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2 pb-5">
            <div class="col-xl-8 bg-bright-orange mb-5">
                <div class="row w-100 g-0">
                    <div class="col-md-6 col-12">
                        <img src="{{ asset('front_assets/images/conch.jpg') }}" class="img-fluid bulletin-img">
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="position-relative w-100 h-100">
                            <div class="text-center bulletin py-5 px-5 position-relative top-50 translate-middle-y">
                                <h3>CINEAFRI IS THE BEST ‘BILLBOARD’ ON THE BLOCK ...PICK YOUR CONCH.</h3>
                                
                                <p>WE ARE THE MOST DYNAMIC FILMMAKERS NETWORK, ON THE MOST CREATIVE CONTINENT IN THE WORLD, WHICH MAKES US YOUR NATURAL ROUTE TO THE CENTRESTAGE.</p>
    
                                <p>OUR ADVERTISING RATES ARE NON-COMBATIVE — JUST TRUE... BECAUSE WE ARE BIG-HEARTED, INNOVATIVE, TRENDSETTING AND ULTRA-RESOURCEFUL.</p>
                                
    
                                <h4>INFO & TECHNICAL DATA</h4>
                                <p>WE OFFER HEADER, INLINE AND FOOTER BANNER ADVERTISING SLOTS FOR HIGH IMPACT ACROSS EVERY PAGE OF CINEAFRI. ALL BANNER ADS TYPES ARE THE SAME WIDTH, AND THEY ARE RANDOMISED TO KEEP THEM FRESH.</p>
    
                                <h4>BANNER ADS SIZES</h4>
                                <p>1095PX WIDE X 135 PIXELS OR TALLER</p>
    
                                <a href="{{ route('contact') }}" class="border text-uppercase border-light text-decoration-none rounded-3 btn btn-sm btn-orange">request a quote</a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
