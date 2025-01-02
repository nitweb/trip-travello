@extends('frontend.master')

@section('frontend_title', 'Confirm Hotel Booking | Trip Travello')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    <section class="breadcrumb-area bread-bg">
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">Confirm Hotel Booking</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="breadcrumb-list text-end">
                            <ul class="list-items">
                                <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                <li>Confirm Hotel Booking</li>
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

    {{-- ############### Confirm Booking Area ############### --}}
    <section class="booking-area padding-top-100px padding-bottom-70px">
        <div class="container">
            <form method="post" action="{{ route('frontend.hotel-booking.store') }}">
                @csrf
                <div class="row">
                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" />
                    <input type="hidden" name="hotel_id" value="{{ $hotel->id }}" />
                    <input type="hidden" name="room_id" value="{{ $room_id }}" />
                    <input type="hidden" name="check_in_date" value="{{ $check_in_date }}" />
                    <input type="hidden" name="check_out_date" value="{{ $check_out_date }}" />
                    <input type="hidden" name="adults" value="{{ $adults }}" />
                    <input type="hidden" name="children" value="{{ $children }}" />
                    <input type="hidden" name="infants" value="{{ $infants }}" />
                    <input type="hidden" name="total_price" value="{{ $total_price }}" />

                    <div class="col-lg-8">
                        <div class="form-box">
                            <div class="form-title-wrap">
                                <h3 class="title">Your Personal Information</h3>
                            </div>
                            <div class="form-content">
                                <div class="contact-form-action">
                                    <div class="row">
                                        <div class="col-lg-12 responsive-column">
                                            <div class="input-box">
                                                <label class="label-text">First Name</label>
                                                <div class="form-group">
                                                    <span class="la la-user form-icon"></span>
                                                    <input class="form-control" type="text" name="name"
                                                        value="{{ Auth::user()->name }}" placeholder="First name"
                                                        readonly />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 responsive-column">
                                            <div class="input-box">
                                                <label class="label-text">Your Email</label>
                                                <div class="form-group">
                                                    <span class="la la-envelope-o form-icon"></span>
                                                    <input class="form-control" type="email" name="email"
                                                        value="{{ Auth::user()->email }}" placeholder="Email address"
                                                        readonly />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 responsive-column">
                                            <div class="input-box">
                                                <label class="label-text">Phone Number</label>
                                                <div class="form-group">
                                                    <span class="la la-phone form-icon"></span>
                                                    <input class="form-control" type="text" name="phone"
                                                        value="{{ Auth::user()->phone }}" placeholder="Phone Number"
                                                        readonly />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 responsive-column">
                                            <div class="input-box">
                                                <label class="label-text">Address Line</label>
                                                <div class="form-group">
                                                    <span class="la la-map-marked form-icon"></span>
                                                    <input class="form-control" type="text" name="address"
                                                        value="{{ Auth::user()->address }}" placeholder="Address line"
                                                        readonly />
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="btn-box">
                            <button class="theme-btn" type="submit">
                                Confirm Booking
                            </button>
                        </div>

                    </div>

                    <div class="col-lg-4">
                        <div class="form-box booking-detail-form">
                            <div class="form-title-wrap">
                                <h3 class="title">Booking Details</h3>
                            </div>
                            <div class="form-content">
                                <div class="card-item shadow-none radius-none mb-0">
                                    <div class="card-img pb-4">
                                        <a href="#!" class="d-block">
                                            <img src="{{ asset($hotel->image) }}" alt="tour-img" />
                                        </a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h3 class="card-title">{{ $hotel->name }}</h3>
                                            </div>
                                            {{-- <div>
                                                <a href="tour-details.html" class="btn ms-1"><i class="la la-edit" data-bs-toggle="tooltip" data-placement="top" title="Edit"></i></a>
                                            </div> --}}
                                        </div>
                                        <div class="card-rating">
                                            <span class="badge text-white">{{ $hotel->stars }}</span>
                                            <span class="review__text">Stars</span>
                                        </div>
                                        <div class="section-block"></div>
                                        <ul class="list-items list-items-2 list-items-flush py-2">
                                            <li class="font-size-15">
                                                <span class="w-auto d-block mb-n1"><i
                                                        class="la la-calendar me-1 text-black font-size-17"></i>Check
                                                    in</span>{{ $check_in_date }}
                                            </li>
                                            <li class="font-size-15">
                                                <span class="w-auto d-block mb-n1"><i
                                                        class="la la-calendar me-1 text-black font-size-17"></i>Check
                                                    out</span>{{ $check_out_date }}
                                            </li>
                                            <li class="font-size-15">
                                                <span class="w-auto d-block mb-n1"><i
                                                        class="la la-clock-o me-1 text-black font-size-17"></i>Duration</span>{{ $duration }}
                                                days
                                            </li>
                                            <li class="font-size-15">
                                                <span class="w-auto d-block mb-n1"><i
                                                        class="la la-map-marker me-1 text-black font-size-17"></i>Location</span>{{ $hotel->address }}
                                            </li>
                                        </ul>
                                        <h3 class="card-title pb-3">Order Details</h3>
                                        <div class="section-block"></div>
                                        <ul class="list-items list-items-2 py-3">
                                            {{-- <li><span>Tour:</span>3 Days</li>
                                            <li><span>Extra Benefits:</span>No</li> --}}
                                            <li><span>Adults:</span>{{ $adults }}</li>
                                            <li><span>Children:</span>{{ $children }}</li>
                                            <li><span>Infants:</span>{{ $infants }}</li>
                                        </ul>
                                        <div class="section-block"></div>
                                        <ul class="list-items list-items-2 pt-3">
                                            {{-- <li><span>Sub Total:</span>$240</li> --}}
                                            {{-- <li><span>Taxes And Fees:</span>$5</li> --}}
                                            <li><span>Total Price:</span> ৳{{ $total_price }}</li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- end card-item -->
                            </div>
                            <!-- end form-content -->
                        </div>
                        <!-- end form-box -->
                    </div>

                </div>

                {{-- <div class="col-lg-12">
                    <div class="btn-box">
                        <button class="theme-btn" type="submit">
                            Confirm Booking
                        </button>
                    </div>
                </div> --}}

            </form>

        </div>

    </section>

@endsection
