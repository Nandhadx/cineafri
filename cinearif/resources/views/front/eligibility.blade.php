@extends('layouts.front.variantColor')
@section('title', 'Eligibility List - ' . ucfirst($target))
@section('pageName', 'eligibility list - ' . $target)
@section('bgColor', '#777')
@section('content')
    @if ($target === "individual")
        <div class="row justify-content-center w-100 g-0 pb-5">
            {{-- previous grid: col-xl-7 --}}
            <div class="col-xl-8 col-12 text-center px-2">
                <div class="card el" style="border-radius: 20px;">
                    <div class="card-body">
                        <div class="row g-0 text-start">
                            <h5 class="text-center text-uppercase mt-1">Individual Membership</h5>
                                @foreach($skills as $key => $skill_group)
                                    @if($key % 4 == 0)

                                        @if(!empty($skills[$key]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($skills[$key] as $skill)
                                                        <li class="list-group-item border-0 p-0">{{ $skill }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if(!empty($skills[$key + 1]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($skills[$key + 1] as $skill)
                                                        <li class="list-group-item border-0 p-0">{{ $skill }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if(!empty($skills[$key + 2]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($skills[$key + 2] as $skill)
                                                        <li class="list-group-item border-0 p-0">{{ $skill }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if(!empty($skills[$key + 3]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($skills[$key + 3] as $skill)
                                                        <li class="list-group-item border-0 p-0">{{ $skill }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                    @endif
                                @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($target === "company")
        <div class="row justify-content-center w-100 g-0 pb-5">
            {{-- previous grid: col-xl-7 --}}
            <div class="col-xl-8 col-12 text-center px-2">
                <div class="card el mb-5" style="border-radius: 20px;">
                    <div class="card-body">
                        <div class="row g-0 text-start">
                            <h5 class="text-center text-uppercase mt-1">Company Membership</h5>
                                @foreach($services as $key => $service_group)
                                    @if($key % 4 == 0)

                                        @if(!empty($services[$key]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($services[$key] as $service)
                                                        <li class="list-group-item border-0 p-0">{{ $service }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if(!empty($services[$key + 1]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($services[$key + 1] as $service)
                                                        <li class="list-group-item border-0 p-0">{{ $service }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if(!empty($services[$key + 2]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($services[$key + 2] as $service)
                                                        <li class="list-group-item border-0 p-0">{{ $service }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if(!empty($services[$key + 3]))
                                            <div class="col-md-3">
                                                <ul class="list-group">
                                                    @foreach($services[$key + 3] as $service)
                                                        <li class="list-group-item border-0 p-0">{{ $service }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                    @endif
                                @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection