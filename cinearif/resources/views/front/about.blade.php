@extends('layouts.front.app')
@section('title')
    {{ (!empty($content)) ? $content->page_title : 'The  Founder' }}
@endsection
@section('meta')
    @if (!empty($content))
        <meta name="keywords" content="{{ $content->keywords }}">
        <meta name="description" content="{{ $content->meta_description }}">
    @else
        <meta name="keywords" content="">
        <meta name="description" content="CineAfri was founded by Ishmael Annobil, the London-based poet, filmmaker, journalist, digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of 11, and entered journalism soon after high school. He has directed several keynote art documentaries, including Hornsleth: Product of Love, Kenji Yoshida: Artist of the Soul; and In the Presence of Awe: The Transvangarde.">
    @endif
@endsection
@section('pageName')
    {{ (!empty($content)) ? $content->page_name : 'about' }}
@endsection
@section('content')
<div class="row justify-content-center w-100 g-0">
    <div class="col-xl-6 col-12 about-intro text-center px-2">
        @if (!empty($content) && !is_null($content->body_intro))
            {!! $content->body_intro !!}
        @else
            <p>CINEAFRI IS A DYNAMIC NETWORK DEDICATED TO AFRICAN FILMMAKING.<br>IT IS THE ULTIMATE CREATIVE HUB, WHERE FILMMAKERS AND RELATED COMPANIES REACH OUT TO EACH OTHER;<br>RECRUIT AND OFFER TALENT, SKILLS AND FACILITIES; AND SHARE THEIR VIDEOS AND NEWS WITH THEIR FANS.</p>
            <p>&nbsp;</p>
            <p>CINEAFRI FILLS A HUGE GAP IN THE AFRICAN FILMMAKING WORLD  —  IT REFLECTS PROUDLY THE GIANTS STRIDES AFRICAN FILMMAKING IS MAKING AGAINST ALL ODDS, AND HELPS ITS MEMBERS DEVELOP A SOLID SENSE OF PLACE<br>IN THIS EXCITING INDUSTRY, LOCALLY AND INTERNATIONALLY.</p>
            <p>&nbsp;</p>
            <p>MEMBERS ARE LISTED ACCORDING TO THEIR SKILLSET AND GEOGRAPHICAL LOCATION, WITH DETAILED INFO ABOUT THEIR WORK, SERVICES & FACILITIES, CURRENT AND PAST PROJECTS AND ACCOMPLISHMENTS,<br>AND THE KINDS OF COLLABORATION THEY ARE INTERESTED IN.</p>
            <p>&nbsp;</p>
            <p>MEMBERSHIP IS OPEN TO ANYONE WORKING IN (OR HOPING TO WORK IN) THE AFRICAN FILM AND VIDEO MAKING<br>IN ANY CAPACITY, REGARDLESS OF LOCATION, NATIONALITY, EDUCATION, OR AGE.<br>AFTER ALL, FILMMAKING IS THE LANGUAGE OF TOGETHERNESS.</p>
            <p>&nbsp;</p>
            <p>LIKE ALL CREATIVE COMMUNITIES, CINEAFRI ENCOURAGES ITS MEMBERS TO PLAY ACTIVE PARTS IN ITS WORK<br>AND SPREAD THE WORD, AS STAKEHOLDERS IN THE DEVELOPMENT OF FILMMAKING<br>ON THE MOST CREATIVE CONTINENT ON EARTH.</p>
            <p>&nbsp;</p>
            <p>MEMBERS CAN POST JOB AND CASTING ADVERTS, VIDEOS, NEWS, AND NOTICES FOR FREE!<br>NON-MEMBERS AND FILM FANS CAN WATCH ALL VIDEOS, READ THE NEWS, AND BROWSE OUR JOB ADS FOR FREE!<br>MEMBERSHIP IS FREE!</p>
            <p>&nbsp;</p>
            <a href="{{ route('join') }}"><strong>JOIN NOW</strong></a>
            <p>&nbsp;</p>
        @endif
    </div>
</div>
<div class="row w-100 g-0">
    <div class="about-bg" style="background: #000000;">
        <div class="founder-content mx-auto mt-5 mb-5">
            <div class="w-100">
                <img class="img-fluid w-100" src="{{ asset('front_assets/images/CINEAFRI_ABOUT_US_EDIT_BW_04.jpg') }}" alt="founder">
            </div>
            <div class="founder-info text-center text-justify text-break px-4 py-3 text-white">
                @if (!empty($content) && !is_null($content->body_main))
                    {!! $content->body_main !!}
                @else
                    <h1 class="text-uppercase text-center title">The Founder</h1>
                    <p>CineAfri was founded by Ishmael Annobil, the London-based poet, filmmaker, journalist, digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of 11, and entered journalism soon after high school. He has directed several keynote art documentaries, including <a href="http://www.thehornslethfilm.com" target="_self"><em>Hornsleth: Product of Love</em></a>, <em>Kenji Yoshida: Artist of the Soul</em>; and <em>In the Presence of Awe: The Transvangarde</em>. He is currently filming <a href="http://thelindakarshanfilm.com" target="_self"><em>Linda Karshan: Choreographing the Page</em></a>, a definitive documentary on one of America’s greatest minimalist artists. His surreal fictional feature, <em>Salamander Walks</em>, is currently in post, and his forthcoming fictional films include Icarus, and <em>Drosophila</em>, a psychological thriller. He has lived in Sudan and Kenya, where he performed his acclaimed poetry show, <em>Criers on the Thresholds of Reality</em>. He is the founder of the Welsh poetry festival, <em>Iolo’s Children</em>, and Wales’ first serious arts journal, <em>Circa21 Newspaper</em>. A master photographer, and pioneer of important low-light techniques, Ishmael’s photography has been published in prominent publications, including The Independent Newspaper, and the prestigious French magazine <em>M3</em>. Recently anthologised in <em>Another English</em> (The Poetry Foundation, America), Ishmael has published two books of poetry namely <em>Seven Horn Elegy</em> and <em>Ethiop</em>, one monograph of Gadangme emblems, <em>Abetei</em>, and one music album, <em>Zingliwu</em>. He is also the founder/editor ofonline art and design journal <em>Chiaroscuro Magazine</em>, and founder/Producer of <em>Stonedog Productions</em>, a London-based film collective. Ishmael attended Christian Methodist Secondary School (Ghana), studied Social Anthropology extramurally at Goldsmith’s College, London, and undertook a PgDip in Visual Communications at West Herts College.</p>
                    <p class="text-center">Websites: <a href="http://www.stonedog.info">www.stonedog.info</a> | <a href="http://www.chiaroscuromagazine.com/">www.chiaroscuromagazine.com/</a></p>
                    <p>&nbsp;</p>
                    <h1 class="text-uppercase text-center title mt-3">The Developer</h1>
                    <p>CineAfri was developed for the Web by Ruzanna Hovasapyan, a developer noted for her refined aesthetics and no-nonsense, user-friendly functionality. An Armenian by birth, Ruzanna is responsible for interpreting Ishmael’s graphic design and vision accurately, and for creating accessible backend protocol. She has developed most of Ishmael's major web-based projects to date, including the renowned arts publication, Chiaroscuro Magazine. A photographer and intrepid traveller, Ruzanna fell in love with Africa during a visit to Kenya, and she views CineAfri as an opportunity to contribute something special to the continents development, and to help its youth achieve a global presence for their extraordinary creativity. To that end, she donated part of the development work on the project.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
