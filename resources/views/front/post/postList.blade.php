@extends('layouts.front.variantColor')
@section('title', 'My Posts')
@section('pageName', 'my posts')
@section('bgColor', '#ffdcd1')
@section('styles')
    <style>
        .title-text, .badge-heading {
            font-family: 'Antonio Regular';
        }
        .badge-heading {
            letter-spacing: 2px;
            font-size: 18px;
        }

        .title-text {
            color: #535353;
        }

        .post-table td {
            font-size: 14px;
        }
        .td-text {
            font-family: 'Futura Light BT';
        }
    </style>
@endsection
@section('content')
<div class="row w-100 g-0">
    <div class="w-100 d-flex flex-column justify-content-center align-items-center th-container px-2">
        <div class="card col-sm-4 mb-5" style="background: hsl(0, 0%, 80%);">
            <div class="card-body p-2">
                <div class="p-sm-5 p-4" style="background: hsl(0, 0%, 100%);">
                    <div class="d-flex flex-column justify-content-center">
                        <div class="text-center mb-2"><span class="badge bg-secondary badge-heading text-uppercase py-2 px-4">My Posts</span></div>
                        @if (!empty($posts))
                            <div class="table-responsive">
                                <table class="table post-table">
                                    <tbody>
                                        @foreach ($posts as $post)
                                            <tr>
                                                <td class="text-start text-orange fw-bold td-text">{{ $post['type'] }}:</td>
                                                <td class="text-start text-uppercase"><a class="title-text text-decoration-none" href="{{ $post['url'] }}">{{ $post['title'] }}</a></td>
                                                <td class="text-end td-text">{{ $post['created_at'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center">
                                <p class="td-text">No post found.</p>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex flex-column justify-content-center mt-5">
                        <div class="text-center mb-2"><span class="badge bg-secondary badge-heading text-uppercase py-2 px-4">My Community Posts</span></div>
                        @if ($community->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table post-table">
                                    <tbody>
                                        @foreach ($community as $post)
                                            <tr>
                                                <td class="text-start text-orange fw-bold td-text">{{ Helper::communityCategory($post->category) }}:</td>
                                                <td class="text-start text-uppercase">
                                                    @if($post->category == 1) @php $route = 'com.lounge.post' @endphp @else @php $route = 'com.discourse.post' @endphp @endif
                                                    <a class="title-text text-decoration-none" href="{{ route($route, ['slug' => $post->slug]) }}">{{ $post->topic }}</a>
                                                </td>
                                                <td class="text-end td-text">{{ date('d M, Y', strtotime($post->created_at)) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center">
                                <p class="td-text">No community post found.</p>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex flex-column justify-content-center mt-5">
                        <div class="text-center mb-2"><span class="badge bg-secondary badge-heading text-uppercase py-2 px-4">My Community Comments</span></div>
                        @if ($comments->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table post-table">
                                    <tbody>
                                        @foreach ($comments as $comment)
                                            <tr>
                                                <td class="text-start text-orange fw-bold td-text">{{ Helper::communityCategory($comment->commentable->category) }}</td>
                                                <td class="text-start text-uppercase">
                                                    @if($comment->commentable->category == 1) @php $route = 'com.lounge.post' @endphp @else @php $route = 'com.discourse.post' @endphp @endif
                                                    <a class="title-text text-decoration-none" href="{{ route($route, ['slug' =>  $comment->commentable->slug]) }}">{{ $comment->commentable->topic }}</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center">
                                <p class="td-text">No comment found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection