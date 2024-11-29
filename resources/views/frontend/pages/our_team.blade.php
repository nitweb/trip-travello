@extends('frontend.master')

@section('frontend_title', 'Our Services | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('frontend/img/cover_team.jpg') }});">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Team</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item active text-custom-color">Team</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Team Start -->
    <div class="container-fluid team">
        <div class="container py-3 mb-3">
            <div class="row g-4 justify-content-center">

                <div class="row g-4 justify-content-center">
                    <div class="col-md-12">
                        <div class="section-title text-center">
                            <div class="sub-style">
                                <h4 class="sub-title px-3 mb-2">Top Level Team</h4>
                            </div>
                        </div>
                    </div>
                    @if (count($top_level_team) > 0)
                        @foreach ($top_level_team as $item)
                            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="team-item rounded">
                                    <div class="team-img rounded-top h-100">
                                        <img src="{{ asset($item->team_image) }}" class="img-fluid rounded-top w-100" style="height: 280px" alt="{{ $item->name }}">
                                    </div>
                                    <div class="team-content text-center border border-primary border-top-0 rounded-bottom p-4">
                                        <h5>{{ $item->name }}</h5>
                                        <p class="mb-0">{{ $item->designation }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-md-12 text-center">
                            <p class="text-danger">No item found!</p>
                        </div>
                    @endif
                </div>

                <div class="row g-4 justify-content-center mt-5">
                    <div class="col-md-12">
                        <div class="section-title text-center">
                            <div class="sub-style">
                                <h4 class="sub-title px-3 mb-2">Student Level Team</h4>
                            </div>
                        </div>
                    </div>
                    @if (count($student_level_team) > 0)
                        @foreach ($student_level_team as $item)
                            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="team-item rounded">
                                    <div class="team-img rounded-top h-100">
                                        <img src="{{ asset($item->team_image) }}" class="img-fluid rounded-top w-100" style="height: 280px" alt="{{ $item->name }}">
                                    </div>
                                    <div class="team-content text-center border border-primary border-top-0 rounded-bottom p-4">
                                        <h5>{{ $item->name }}</h5>
                                        <p class="mb-0">{{ $item->designation }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-md-12 text-center">
                            <p class="text-danger">No item found!</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
    <!-- Team End -->

@endsection

