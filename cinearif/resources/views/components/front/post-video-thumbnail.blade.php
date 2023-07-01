<div class="border border-2 border-header-gray p-1">
    @if (Helper::isVideoFromYT($url))
        @php
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
            $videoId = optional($match)[1];
        @endphp
        <a href="{{ route('video.video', ['slug' => $slug]) }}"><img class="img-thumbnail rounded-0 border-0 p-0" src="http://img.youtube.com/vi/{{ $videoId }}/maxresdefault.jpg" alt="thumbnail"></a>
    @endif

    @if (Helper::isVideoFromVimeo($url))
        @php
            $urlParts = explode("/", parse_url($url, PHP_URL_PATH));
            $videoId = (int)$urlParts[count($urlParts) - 1];

            $vimeo = file_get_contents( "https://vimeo.com/api/v2/video/$videoId.json" );
            $video = json_decode($vimeo);
            $thumb = $video[0]->thumbnail_large;
        @endphp
        <a href="{{ route('video.video', ['slug' => $slug]) }}"><img class="img-thumbnail rounded-0 border-0 p-0" src="{{ $thumb }}" alt="thumbnail"></a>
    @endif
    <div style="height: 5.125rem">
        <a class="text-decoration-none thub-link" href="{{ route('video.video', ['slug' => $slug]) }}">
            <h5 class="thumb-text text-uppercase mt-2 fw-bold">{!! $title !!}</h5>
        </a>
        @if(!empty($credit))
            <span class="thumb-text text-uppercase x-small text-dark fw-bold">By {!! $credit !!}</span>
        @else
            <span>&nbsp;</span>
        @endif
    </div>
</div>
