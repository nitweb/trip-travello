@extends('frontend.master')

@section('frontend_title', 'Hotel | Trip Travello')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    <section class="breadcrumb-area bread-bg-7">

        <div class="breadcrumb-wrap">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-lg-12">

                        <div class="search-result-content">

                            <div class="section-heading">
                                <h2 class="sec__title text-white">Hotel Search Result</h2>
                            </div>

                            <div class="search-fields-container margin-top-30px">

                                <div class="contact-form-action">

                                    <form action="{{ route('frontend.hotel.search') }}" method="GET" class="row">

                                        <div class="col-lg-3 col-sm-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Destination / Hotel name</label>
                                                <div class="form-group">
                                                    <span class="la la-map-marker form-icon"></span>
                                                    <input class="form-control" type="text" placeholder="Destination"
                                                        name="city" value="{{ request('city') }}" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Check in</label>
                                                <div class="form-group">
                                                    <span class="la la-calendar form-icon"></span>
                                                    <input class="date-range form-control" type="date"
                                                        name="check_in_date" min="{{ date('Y-m-d') }}"
                                                        value="{{ request('check_in_date') }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Check out</label>
                                                <div class="form-group">
                                                    <span class="la la-calendar form-icon"></span>
                                                    <input class="date-range form-control" type="date"
                                                        name="check_out_date" min="{{ date('Y-m-d') }}"
                                                        value="{{ request('check_out_date') }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Room Type</label>
                                                <div class="form-group select2-container-wrapper">
                                                    <div class="select-contain select-contain-shadow w-auto">
                                                        <select class="select-contain-select" name="room_type">
                                                            <option value="">Select Type</option>
                                                            <option value="single"
                                                                {{ request('room_type') == 'single' ? 'selected' : '' }}>
                                                                Single</option>
                                                            <option value="double"
                                                                {{ request('room_type') == 'double' ? 'selected' : '' }}>
                                                                Double</option>
                                                            <option value="triple"
                                                                {{ request('room_type') == 'triple' ? 'selected' : '' }}>
                                                                Triple</option>
                                                            <option value="quad"
                                                                {{ request('room_type') == 'quad' ? 'selected' : '' }}>Quad
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="btn-box pt-3">
                                            <button type="submit" class="theme-btn">Search Now</button>
                                        </div>

                                    </form>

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

    {{-- ############### Hotel Card Area ############### --}}
    <section class="card-area section--padding">
        <div class="container">

            <div class="row">

                @if (count($hotel) > 0)
                    @foreach ($hotel as $item)
                        <div class="col-lg-4 responsive-column">
                            <div class="card-item">
                                <div class="card-img">
                                    <a href="{{ route('frontend.hotel.details', $item->slug) }}" class="d-block">
                                        <img src="{{ asset($item->image) }}" alt="hotel-img" />
                                    </a>
                                    {{-- <div class="add-to-wishlist icon-element" data-bs-toggle="tooltip"
                                        data-placement="top" title="Bookmark">
                                        <i class="la la-heart-o"></i>
                                    </div> --}}
                                </div>
                                <div class="card-body">
                                    <h3 class="card-title">
                                        <a
                                            href="{{ route('frontend.hotel.details', $item->slug) }}">{{ $item->name }}</a>
                                    </h3>
                                    <p class="card-meta">{{ $item->address }}</p>
                                    <div class="card-rating">
                                        <span class="badge text-white">{{ $item->stars }}</span>
                                        <span class="review__text">Stars</span>
                                    </div>
                                    <div class="card-price d-flex align-items-center justify-content-between">
                                        <p>
                                            <span class="price__from">From</span>
                                            <span class="price__num">৳{{ $item->price_per_night }}</span>
                                            <span class="price__text">Per night</span>
                                        </p>
                                        <a href="{{ route('frontend.hotel.details', $item->slug) }}" class="btn-text">See
                                            details<i class="la la-angle-right"></i></a>
                                    </div>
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

    </section>



@endsection
