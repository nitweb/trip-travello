@extends('frontend.master')

@section('frontend_title', $tour_package->name . '| Trip Travello')

@section('frontend_content')

    <section class="container py-3">
        <div class="gallery-container">
            <div class="gallery-thumbs-wrapper">
                <button class="thumb-nav-btn thumb-nav-up" id="thumbNavUp"><i class="fa fa-chevron-up"></i></button>
                <div class="gallery-thumbs" id="galleryThumbs">
                    <img src="{{ asset('frontend/images/cars/car-thumb-01.jpg') }}" data-large="{{ asset('frontend/images/cars/car-large-01.jpg') }}" class="active" alt="Thumb 1">
                    <img src="{{ asset('frontend/images/cars/car-thumb-02.jpg') }}" data-large="{{ asset('frontend/images/cars/car-large-02.jpg') }}" alt="Thumb 2">
                    <img src="{{ asset('frontend/images/cars/car-thumb-03.jpg') }}" data-large="{{ asset('frontend/images/cars/car-large-03.jpg') }}" alt="Thumb 3">
                    <img src="{{ asset('frontend/images/cars/car-thumb-04.jpg') }}" data-large="{{ asset('frontend/images/cars/car-large-04.jpg') }}" alt="Thumb 4">
                    <img src="{{ asset('frontend/images/cars/car-thumb-05.jpg') }}" data-large="{{ asset('frontend/images/cars/car-large-05.jpg') }}" alt="Thumb 5">
                </div>
                <button class="thumb-nav-btn thumb-nav-down" id="thumbNavDown"><i class="fa fa-chevron-down"></i></button>
            </div>
            <div class="gallery-main" id="galleryMain">
                <img src="{{ asset('frontend/images/cars/car-large-01.jpg') }}" alt="Large Image" id="mainGalleryImage">
            </div>
        </div>
    </section>

    <section class="tour-detail-area padding-bottom-90px">

        <div class="single-content-box">

            <div class="container">

                <div class="row">

                    <div class="col-lg-8">
                        <div class="single-content-wrap padding-top-60px">
                            <div id="description" class="page-scroll">
                                <div class="single-content-item pb-4">
                                    <h3 class="title font-size-26">
                                        {{ $tour_package->name }}
                                    </h3>
                                    <div class="d-flex flex-wrap align-items-center pt-2">
                                        <p class="me-2">{{ $tour_package->address }}</p>
                                    </div>
                                </div>
                                <!-- end single-content-item -->
                                <div class="section-block"></div>
                                <div class="single-content-item py-4">
                                    <div class="row">
                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-clock-o"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Days
                                                    </h3>
                                                    <span class="font-size-13">{{ $tour_package->day }}</span>
                                                </div>
                                            </div>
                                            <!-- end single-tour-feature -->
                                        </div>
                                        <!-- end col-lg-4 -->
                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-users"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Group Size
                                                    </h3>
                                                    <span class="font-size-13">{{ $tour_package->group_size }}</span>
                                                </div>
                                            </div>
                                            <!-- end single-tour-feature -->
                                        </div>
                                        <!-- end col-lg-4 -->
                                        <div class="col-lg-4 responsive-column">
                                            <div class="single-tour-feature d-flex align-items-center mb-3">
                                                <div class="single-feature-icon icon-element ms-0 flex-shrink-0 me-3">
                                                    <i class="la la-user"></i>
                                                </div>
                                                <div class="single-feature-titles">
                                                    <h3 class="title font-size-15 font-weight-medium">
                                                        Min Age
                                                    </h3>
                                                    <span class="font-size-13">{{ $tour_package->min_age }}</span>
                                                </div>
                                            </div>
                                            <!-- end single-tour-feature -->
                                        </div>
                                        <!-- end col-lg-4 -->
                                    </div>
                                    <!-- end row -->
                                </div>
                                <!-- end single-content-item -->
                                <div class="section-block"></div>
                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <h3 class="title font-size-20">Description</h3>
                                    <p class="py-3">{!! $tour_package->description !!}</p>
                                </div>
                                <!-- end single-content-item -->
                                <div class="section-block"></div>
                            </div>
                        </div>
                        <!-- end single-content-wrap -->
                    </div>

                    <div class="col-lg-4">

                        <div class="sidebar single-content-sidebar mb-0" style="margin-top: 0; padding-top: 60px;">

                            <div class="sidebar-widget single-content-widget">

                                <div class="sidebar-widget-item">
                                    <div class="sidebar-book-title-wrap mb-3">
                                        @if ($tour_package->total_price > 0)
                                            @if ($tour_package->discount_price > 0)
                                                <p class="d-flex align-items-center mb-3">
                                                    <span class="text-form">Price:</span>
                                                    <span class="ms-2 me-1 fw-bold">৳ {{ $tour_package->price }}</span>
                                                </p>
                                                <p class="d-flex align-items-center mb-3">
                                                    <span class="text-form">Discount:</span>
                                                    <span class="ms-2 me-1 fw-bold">{{ $tour_package->discount_price }}%</span>
                                                </p>
                                            @endif
                                            <p class="d-flex align-items-center mb-3">
                                                <span class="text-form">Total Price:</span>
                                                <span class="text-value ms-2 me-1 fw-bold">৳ {{ $tour_package->total_price }}</span>
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <h3 class="title stroke-shape">Request Confirm Tour Package</h3>
                                <p class="font-size-14 line-height-24">
                                    Pleases share your contact information. Our team will get in touch with you shortly.
                                </p>
                                <div class="enquiry-forum mt-3">
                                    <div class="form-box">
                                        <div class="form-content">
                                            <div class="contact-form-action">

                                                <form method="post" action="{{ route('frontend.tour.package.confirmation.store') }}">

                                                    @csrf

                                                    <input type="hidden" name="tour_package_id" value="{{ $tour_package->id }}">

                                                    <div class="input-box">
                                                        <label class="label-text">Name</label>
                                                        <div class="form-group">
                                                            <span class="la la-user form-icon"></span>
                                                            <input class="form-control" type="text" name="user_name" placeholder="Enter your name" value="{{ auth()->check() ? auth()->user()->name : '' }}" required />
                                                        </div>
                                                    </div>

                                                    <div class="input-box">
                                                        <label class="label-text">Phone Number</label>
                                                        <div class="form-group">
                                                            <span class="la la-phone form-icon"></span>
                                                            <input class="form-control" type="text" name="user_phone" placeholder="Enter your phone number" value="{{ auth()->check() ? auth()->user()->phone : '' }}" required />
                                                        </div>
                                                    </div>

                                                    <div class="input-box">
                                                        <label class="label-text">Email</label>
                                                        <div class="form-group">
                                                            <span class="la la-envelope-o form-icon"></span>
                                                            <input class="form-control" type="email" name="user_email" placeholder="Enter your email" value="{{ auth()->check() ? auth()->user()->email : '' }}" required />
                                                        </div>
                                                    </div>

                                                    <div class="btn-box">
                                                        <button type="submit" class="theme-btn w-100 text-center">
                                                            Submit
                                                        </button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="sidebar-widget single-content-widget">
                                <h3 class="title stroke-shape">Cancellation Policy</h3>
                                <div class="sidebar-list">
                                    <ul class="list-items">
                                        <li>
                                            <i class="la la-calendar-times-o icon-element me-2"></i>
                                            Free cancellation up to 7 days before departure
                                        </li>
                                        <li>
                                            <i class="la la-exclamation-triangle icon-element me-2"></i>
                                            50% refund for cancellations 3-6 days before departure
                                        </li>
                                        <li>
                                            <i class="la la-times-circle icon-element me-2"></i>
                                            No refund for cancellations within 2 days of departure
                                        </li>
                                        <li>
                                            <i class="la la-info-circle icon-element me-2"></i>
                                            Please contact us for more details on our cancellation policy
                                        </li>
                                    </ul>
                                </div>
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

@endsection
