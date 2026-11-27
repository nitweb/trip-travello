@extends('frontend.master')

@section('frontend_title', $hotel->name . '| Trip Travello')

@section('frontend_content')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


    {{-- ############### Breadcrumb Area ############### --}}
    @php $bc = breadcrumb('hotel_details'); @endphp
    @php
        $coverStyle = $hotel->cover_image ? 'style="background-image: url(\'' . asset($hotel->cover_image) . '\');"' : breadcrumbStyle($bc);
    @endphp
    <section class="breadcrumb-area bread-bg" {!! $coverStyle !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <div class="breadcrumb-content">
                                        <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? $hotel->name }}</h2>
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
                                            <li>{{ $bc->title ?? $hotel->name }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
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


    {{-- ############### Hotel Details Area ############### --}}
    <section class="tour-detail-area padding-bottom-90px">

        <div class="single-content-navbar-wrap menu section-bg" id="single-content-navbar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="single-content-nav" id="single-content-nav">
                            <ul>
                                <li>
                                    <a data-scroll="description" href="#description" class="scroll-link active">Hotel Details</a>
                                </li>
                                <li>
                                    <a data-scroll="amenities" href="#amenities" class="scroll-link">Amenities</a>
                                </li>
                                <li>
                                    <a data-scroll="faq" href="#faq" class="scroll-link">Faq</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="single-content-box">
            <div class="container">
                <div class="row">

                    <div class="col-lg-8">
                        <div class="single-content-wrap padding-top-60px">

                            <div id="description" class="page-scroll">

                                @if ($hotel->image)
                                    <div class="detail-banner-image mb-4">
                                        <a data-fancybox="hotel-banner" data-src="{{ asset($hotel->image) }}" data-caption="{{ $hotel->name }}">
                                            <img src="{{ asset($hotel->image) }}" alt="{{ $hotel->name }}" />
                                        </a>
                                    </div>
                                @endif

                                <div class="single-content-item pb-4">
                                    <h3 class="title font-size-26">{{ $hotel->name }}</h3>
                                    <div class="d-flex align-items-center pt-2">
                                        <p class="me-2"><i class="la la-map-marker me-1"></i>{{ $hotel->address }}</p>
                                    </div>
                                </div>

                                <div class="section-block"></div>

                                <div class="single-content-item py-4">
                                    <div class="row">

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-hotel"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Hotel Type
                                                    </h3>
                                                    <span class="font-size-13">{{ $hotel->stars }} Star</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-user"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Extra People
                                                    </h3>
                                                    <span class="font-size-13">No Charge</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-bed"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Minimum Stay
                                                    </h3>
                                                    <span class="font-size-13">2 Nights</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-money"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Security Deposit
                                                    </h3>
                                                    <span class="font-size-13">৳279</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-globe"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Country
                                                    </h3>
                                                    <span class="font-size-13">{{ $hotel->country }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-globe"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        City
                                                    </h3>
                                                    <span class="font-size-13">{{ $hotel->city }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-globe"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        State
                                                    </h3>
                                                    <span class="font-size-13">{{ $hotel->state }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-map"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Zip Code
                                                    </h3>
                                                    <span class="font-size-13">{{ $hotel->zip_code }}</span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="section-block"></div>

                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <h3 class="title font-size-20">
                                        About Hilton Hotel and Resorts
                                    </h3>
                                    <p class="py-3">
                                        {!! $hotel->description !!}
                                    </p>
                                </div>

                                <div class="section-block"></div>

                            </div>

                            <div id="amenities" class="page-scroll">
                                <div class="single-content-item padding-top-40px padding-bottom-20px">
                                    <h3 class="title font-size-20">Amenities</h3>
                                    <div class="amenities-feature-item pt-4">
                                        <div class="row">
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-wifi"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            WI-FI
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-check"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Swimming Pool
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-television"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Television
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-coffee"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Coffee
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-tree"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Air Conditioning
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-gear"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Fitness Facility
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-check"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Fridge
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-glass"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Wine Bar
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-music"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Entertainment
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-lock"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Secure Vault
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-car"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Pick And Drop
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-check"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Room Service
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-check-circle"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Pets Allowed
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-coffee"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Breakfast
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-car"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Free Parking
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-fire"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Fire Place
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-wheelchair"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Handicap Accessible
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-user-secret"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Doorman
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-building"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Elevator In Building
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-gift"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Suitable For Events
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                            <div class="col-lg-4 responsive-column">
                                                <div class="single-tour-feature d-flex align-items-center mb-3">
                                                    <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                        <i class="la la-gamepad"></i>
                                                    </div>
                                                    <div class="single-feature-titles">
                                                        <h3 class="title font-size-15 font-weight-medium">
                                                            Play Place
                                                        </h3>
                                                    </div>
                                                </div>
                                                <!-- end single-tour-feature -->
                                            </div>
                                            <!-- end col-lg-4 -->
                                        </div>
                                        <!-- end row -->
                                    </div>
                                </div>
                                <!-- end single-content-item -->
                                <div class="section-block"></div>
                            </div>

                            <div id="faq" class="page-scroll">
                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <h3 class="title font-size-20">FAQs</h3>
                                    <div class="accordion accordion-item padding-top-30px" id="accordionExample2">
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingFour">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour" aria-expanded="true" aria-controls="faqCollapseFour">
                                                        <span class="ms-3">How do I know a reservation is accepted or
                                                            confirmed?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseFour" class="collapse show" aria-labelledby="faqHeadingFour" data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingFive">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFive" aria-expanded="false" aria-controls="faqCollapseFive">
                                                        <span class="ms-3">Am I allowed to decline reservation
                                                            requests?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseFive" class="collapse" aria-labelledby="faqHeadingFive" data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingSix">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseSix" aria-expanded="false" aria-controls="faqCollapseSix">
                                                        <span class="ms-3">What happens if I let a reservation request
                                                            expire?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseSix" class="collapse" aria-labelledby="faqHeadingSix" data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingSeven">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseSeven" aria-expanded="false" aria-controls="faqCollapseSeven">
                                                        <span class="ms-3">How do I set reservation requirements?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseSeven" class="collapse" aria-labelledby="faqHeadingSeven" data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                    </div>
                                </div>
                                <!-- end single-content-item -->
                                <div class="section-block"></div>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="sidebar single-content-sidebar mb-0">

                            <div class="sidebar-widget single-content-widget">

                                <form action="{{ route('frontend.confirm.hotel.booking', $hotel->id) }}">
                                    @csrf

                                    <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">
                                    <input type="hidden" name="total_price" class="total_price" value="{{ $rooms->min('price_per_night') }}">
                                    <input type="hidden" name="duration" id="duration" value="1">

                                    <div class="sidebar-widget-item">
                                        <div class="sidebar-book-title-wrap mb-3">
                                            <h3>Popular</h3>
                                            <p>
                                                @if ($hotel->discount_price > 0)
                                                    <span class="text-form">Starts from</span><span class="text-value ms-2 me-1">৳<span id="total_price">{{ $rooms->min('price_per_night') - ($rooms->min('price_per_night') * $hotel->discount_price) / 100 }}</span></span>
                                                    <span class="before-price">৳{{ $rooms->min('price_per_night') }}</span>
                                                @else
                                                    <span class="text-form">Starts from</span><span class="text-value ms-2 me-1">৳{{ $rooms->min('price_per_night') }}</span>
                                                @endif
                                                /per night
                                            </p>
                                        </div>
                                    </div>

                                    <div class="sidebar-widget-item">
                                        <div class="contact-form-action">
                                            <div class="input-box">
                                                <label class="label-text">Check In</label>
                                                <div class="form-group">
                                                    <input type="date" id="check_in_date" class="form-control" name="check_in_date" value="{{ \Carbon\Carbon::now()->toDateString() }}" min="{{ \Carbon\Carbon::now()->toDateString() }}" required>
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Check Out</label>
                                                <div class="form-group">
                                                    <input type="date" id="check_out_date" class="form-control" name="check_out_date" value="{{ \Carbon\Carbon::now()->addDay()->toDateString() }}" min="{{ \Carbon\Carbon::now()->toDateString() }}" required>
                                                </div>
                                            </div>

                                            <div class="input-box">
                                                <label class="label-text">Room Types</label>
                                                <div class="form-group select2-container-wrapper">
                                                    <div class="select-contain w-auto">
                                                        <select class="select-contain-select" id="room_id" name="room_id" required>
                                                            <option value="">- SELECT ROOM TYPE -</option>
                                                            @foreach ($rooms as $room_type)
                                                                <option value="{{ $room_type->id }}" {{ $loop->first ? 'selected' : '' }}>
                                                                    {{ ucwords($room_type->room_type) }} (Capacity: {{ $room_type->capacity }}, Price: ৳{{ $room_type->price_per_night }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="qty-box mb-2 d-flex align-items-center justify-content-between">
                                                <label class="font-size-16">Adults <span>Age 18+</span></label>
                                                <div class="qtyBtn d-flex align-items-center">
                                                    <div class="qtyDec"><i class="la la-minus"></i></div>
                                                    <input type="text" name="adults" value="{{ $rooms->first()->capacity }}" id="adults" required />
                                                    <div class="qtyInc"><i class="la la-plus"></i></div>
                                                </div>
                                            </div>

                                            <div class="qty-box mb-2 d-flex align-items-center justify-content-between">
                                                <label class="font-size-16">Children <span>2-12 years old</span></label>
                                                <div class="qtyBtn d-flex align-items-center">
                                                    <div class="qtyDec"><i class="la la-minus"></i></div>
                                                    <input type="text" name="children" value="0" required />
                                                    <div class="qtyInc"><i class="la la-plus"></i></div>
                                                </div>
                                            </div>

                                            <div class="qty-box mb-2 d-flex align-items-center justify-content-between">
                                                <label class="font-size-16">Infants <span>0-2 years old</span></label>
                                                <div class="qtyBtn d-flex align-items-center">
                                                    <div class="qtyDec"><i class="la la-minus"></i></div>
                                                    <input type="text" name="infants" value="0" required />
                                                    <div class="qtyInc"><i class="la la-plus"></i></div>
                                                </div>
                                            </div>

                                            <div class="btn-box pt-2">
                                                <button type="submit" class="theme-btn text-center w-100 mb-2"><i class="la la-shopping-cart me-2 font-size-18"></i>
                                                    Book Now
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </form>

                            </div>

                            <div class="sidebar-widget single-content-widget">
                                <h3 class="title stroke-shape">Why Book With Us?</h3>
                                <div class="sidebar-list">
                                    <ul class="list-items">
                                        <li>
                                            <i class="la la-dollar icon-element me-2"></i>No-hassle best price guarantee
                                        </li>
                                        <li>
                                            <i class="la la-microphone icon-element me-2"></i>Customer care available 24/7
                                        </li>
                                        <li>
                                            <i class="la la-thumbs-up icon-element me-2"></i>Hand-picked Tours & Activities
                                        </li>
                                        <li>
                                            <i class="la la-file-text icon-element me-2"></i>Free Travel Insureance
                                        </li>
                                    </ul>
                                </div>
                                <!-- end sidebar-list -->
                            </div>

                            <div class="sidebar-widget single-content-widget">
                                <h3 class="title stroke-shape">Get a Question?</h3>
                                <p class="font-size-14 line-height-24">
                                    Do not hesitate to give us a call. We are an expert team and we are happy to talk to you.
                                </p>
                                <div class="sidebar-list pt-3">
                                    <ul class="list-items">
                                        <li>
                                            <i class="la la-map-marker icon-element me-2"></i>
                                            <a>{{ siteSetting()->site_address }}</a>
                                        </li>
                                        <li>
                                            <i class="la la-phone icon-element me-2"></i>
                                            <a href="tel:{{ siteSetting()->site_phone }}">{{ siteSetting()->site_phone }}</a>
                                        </li>
                                        @if (!empty(siteSetting()->site_phone_alter))
                                            <li><i class="fa-solid fa-phone-volume"></i> <a href="tel:{{ siteSetting()->site_phone_alter }}">{{ siteSetting()->site_phone_alter }}</a></li>
                                        @endif
                                        <li>
                                            <i class="la la-envelope icon-element me-2"></i>
                                            <a href="mailto:{{ siteSetting()->site_email }}">{{ siteSetting()->site_email }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>

    {{-- #################### Total Price (Include Number of days count) Script #################### --}}
    <script>
        $(document).ready(function() {
            // Function to calculate total days
            function calculateTotalDays() {
                let check_in_date = $('#check_in_date').val();
                let check_out_date = $('#check_out_date').val();

                // Ensure both dates are valid
                if (check_in_date && check_out_date) {
                    let days = Math.round((new Date(check_out_date) - new Date(check_in_date)) / (1000 * 60 * 60 *
                        24));
                    return days >= 0 ? days : 0; // Return 0 if the difference is negative
                }
                return 0;
            }

            // Function to update total price
            function updateTotalPrice() {
                let room_id = $('#room_id').val();
                let totalDays = calculateTotalDays();
                if (totalDays == 0) {
                    totalDays = 1;
                }
                let duration = $('#duration').val(totalDays);

                // Ensure valid room ID and total days before making AJAX call
                if (room_id && totalDays > 0) {
                    $.ajax({
                        url: "{{ route('admin.hotel-booking.show-total-price') }}",
                        type: 'POST',
                        data: {
                            room_id: room_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            // console.log(response);
                            console.log(response.capacity);
                            if (response && response.price_per_night) {
                                let totalPrice = response.price_per_night * totalDays;
                                $("#total_price").text(totalPrice);
                                $(".total_price").val(totalPrice);
                                $("#adults").val(response.capacity);
                                console.log(`Total Price: ${totalPrice}`);
                            } else {
                                console.error('Invalid response data');
                                $("#total_price").text('');
                                $(".total_price").val('');
                                $("#adults").val(response.capacity);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(`AJAX Error: ${error}`);
                        }
                    });
                } else {
                    $("#total_price").text('');
                    $(".total_price").val('');
                }
            }

            // Update total days display
            function updateTotalDaysDisplay() {
                let totalDays = calculateTotalDays();
                $('#total_days').text(`Total Days: ${totalDays}`); // Optional: Display total days
            }

            // Bind events to check_in_date, check_out_date, and room_id
            $('#check_in_date, #check_out_date').on('keyup change', function() {
                updateTotalDaysDisplay();
                updateTotalPrice(); // Update price on date changes
            });

            $('#room_id').on('change', function() {
                updateTotalPrice(); // Update price on room change
            });
        });
    </script>



@endsection
