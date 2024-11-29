@extends('frontend.master')

@section('frontend_title', 'Contact Us | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('frontend/img/cover_about_us.jpg') }});">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">About Us</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item active text-custom-color">About</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- About Start -->
    <div class="container-fluid about">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="about-img">
                        <div style="background-image: url('{{ asset($about_us->about_us_image) }}'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 450px;"></div>

                    </div>
                </div>
                <div class="col-lg-7 wow fadeInRight" data-wow-delay="0.4s">
                    <div class="section-title text-start mb-5">
                        <h4 class="sub-title pe-3 mb-2">About Us</h4>
                        <div class="custom_description">
                            <p class="mb-4">{!! $about_us->description !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Chairman Message Start -->
    <div class="container-fluid about bg-light">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-7 wow fadeInLeft" data-wow-delay="0.4s">
                    <div class="section-title text-start mb-5">
                        <h4 class="sub-title pe-3 mb-2">Chairman Message</h4>
                        <div class="custom_description">
                            <p class="mb-4">{!! $about_message->description !!}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="about-img">
                        <div style="background-image: url('{{ asset($about_message->about_us_image) }}'); background-size: cover; background-position: top; background-repeat: no-repeat; height: 450px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Chairman Message End -->

    <!-- Team Start -->
    <div class="container-fluid team">
        <div class="container py-5">
            <div class="section-title wow fadeInUp" data-wow-delay="0.1s">
                <div class="sub-style">
                    <h4 class="sub-title px-3">Meet our team</h4>
                </div>
            </div>
            <div class="team-carousel owl-carousel">
                @foreach ($our_team as $item)
                    <div class="testimonial-item">
                        <div class="testimonial-inner p-3">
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
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Team End -->

@endsection
