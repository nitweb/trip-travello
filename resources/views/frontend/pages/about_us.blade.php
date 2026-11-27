@extends('frontend.master')

@section('frontend_title', 'About Us | Trip Travello')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    @php $bc = breadcrumb('about_us'); @endphp
    <section class="breadcrumb-area" {!! breadcrumbStyle($bc, '/frontend/images/about_us_cover.webp') !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'About Us' }}</h2>
                                @if ($bc && $bc->subtitle)
                                    <p class="sec__desc text-white pt-2">{{ $bc->subtitle }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="breadcrumb-list text-end">
                            <ul class="list-items">
                                <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                <li>{{ $bc->title ?? 'About Us' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bread-svg-box">
            <svg class="bread-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
                <polygon points="100 0 50 10 0 0 0 10 100 10"></polygon>
            </svg>
        </div>
    </section>

    {{-- ############### Start info-area ############### --}}
    <section class="info-area padding-top-100px padding-bottom-70px">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <img src="{{ asset($who_we_are->about_us_image) }}" alt="about-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title mb-2">Who We Are?</h3>
                            <p class="card-text">
                                {!! $who_we_are->description !!}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <img src="{{ asset($what_we_do->about_us_image) }}" alt="about-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title mb-2">What We Do?</h3>
                            <p class="card-text">
                                {!! $what_we_do->description !!}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <img src="{{ asset($our_mission->about_us_image) }}" alt="about-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title mb-2">Our Mission</h3>
                            <p class="card-text">
                                {!! $our_mission->description !!}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ############### About Area ############### --}}
    <section class="about-area overflow-hidden">
        <div class="container">
            <div class="row">

                <div class="col-lg-6">
                    <div class="section-heading margin-bottom-40px">
                        <h2 class="sec__title mb-3">About Us</h2>
                        <p>{!! $about_us->description !!}</p>
                    </div>
                </div>

                <div class="col-lg-5 ms-auto">
                    <div class="image-box about-img-box">
                        <img src="{{ asset($about_us->about_us_image) }}" alt="about-img" class="img__item img__item-1" />
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
