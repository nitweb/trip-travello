@extends('frontend.master')

@section('frontend_title', 'Our Services | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.5)), url({{ asset('frontend/img/cover_service.jpg') }});">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Services</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item active text-custom-color">Services</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Services Start -->
    <div class="container-fluid service">
        <div class="container py-5">
            <div class="row g-4 justify-content-center">
                @foreach ($services as $item)
                    <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp mb-4" data-wow-delay="0.1s">
                        <div class="service-item rounded">
                            <div class="service-img rounded-top">
                                <img src="{{ asset($item->serviceDetail->service_image) }}" class="img-fluid rounded-top w-100" style="height: 300px" alt="">
                            </div>
                            <div class="service-content rounded-bottom bg-light p-4">
                                <div class="service-content-inner">
                                    <h5 class="mb-4">{{ $item->title }}</h5>
                                    <p class="mb-4">{{ Str::limit($item->serviceDetail->short_description, 120) }}</p>
                                    <a href="{{ route('frontend.service.details', $item->slug) }}" class="btn btn-primary rounded-pill text-white py-2 px-4 mb-2">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Services End -->

@endsection
