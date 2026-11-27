@extends('frontend.master')

@section('frontend_title', 'Book Cheap Hotels online | Trip Travello')

@section('frontend_content')

    @php $bc = breadcrumb('explore_bangladesh'); @endphp
    <section class="breadcrumb-area bread-bg-7" {!! breadcrumbStyle($bc) !!}>

        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'Hotel List' }}</h2>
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
                                <li>Hotel</li>
                                <li>{{ $bc->title ?? 'Hotel List' }}</li>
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


    <section class="card-area section--padding">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="filter-wrap margin-bottom-30px">
                        <div class="filter-top d-flex align-items-center justify-content-between pb-4">
                            <div>
                                <h3 class="title font-size-24">2224 Hotels found</h3>
                                <p class="font-size-14">
                                    <span class="me-1 pt-1">Book with confidence:</span>No hotel
                                    booking fees
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">

                <div class="col-lg-4">
                    <div class="sidebar mt-0">

                        <div class="sidebar-widget">

                            <h3 class="title stroke-shape">Search Hotels</h3>

                            <div class="sidebar-widget-item">
                                <div class="contact-form-action">
                                    <form action="#">
                                        <div class="input-box">
                                            <label class="label-text">Destination / hotel name</label>
                                            <div class="form-group">
                                                <span class="la la-map-marker form-icon"></span>
                                                <input class="form-control" type="text" name="text" placeholder="Destination, hotel name" />
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="btn-box pt-2">
                                <a href="#!" class="theme-btn">Search Now</a>
                            </div>

                        </div>

                        <div class="sidebar-widget">
                            <h3 class="title stroke-shape">Price per Night</h3>
                            <div class="sidebar-price-range">
                                <div class="main-search-input-item">
                                    <div class="price-slider-amount padding-bottom-20px">
                                        <label for="amount2" class="filter__label">Price:</label>
                                        <input type="text" id="amount2" class="amounts" />
                                    </div>
                                    <div id="slider-range2"></div>
                                </div>
                                <div class="btn-box pt-4">
                                    <button class="theme-btn theme-btn-small theme-btn-transparent" type="button">
                                        Apply
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="sidebar-widget">
                            <h3 class="title stroke-shape">Star Category</h3>
                            <div class="stars-container">
                                <button class="star-btn" data-value="1">
                                    <span class="star">1 ★</span>
                                </button>
                                <button class="star-btn" data-value="2">
                                    <span class="star">2 ★</span>
                                </button>
                                <button class="star-btn" data-value="3">
                                    <span class="star">3 ★</span>
                                </button>
                                <button class="star-btn" data-value="4">
                                    <span class="star">4 ★</span>
                                </button>
                                <button class="star-btn" data-value="5">
                                    <span class="star">5 ★</span>
                                </button>
                            </div>
                        </div>

                        <div class="sidebar-widget">
                            <h3 class="title stroke-shape">Meal Plans</h3>
                            <div class="sidebar-category">
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="ht1" />
                                    <label for="ht1">Room Only</label>
                                </div>
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="ht2" />
                                    <label for="ht2">Breakfast Included</label>
                                </div>
                            </div>
                        </div>

                        <div class="sidebar-widget">
                            <h3 class="title stroke-shape">Refundability</h3>
                            <div class="sidebar-category">
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="r6" />
                                    <label for="r6">Refundable <span class="color-text-3 font-size-13 ms-1">(35)</span></label>
                                </div>
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="r7" />
                                    <label for="r7">Non Refundable <span class="color-text-3 font-size-13 ms-1">(1)</span></label>
                                </div>
                            </div>
                        </div>

                        <div class="sidebar-widget">
                            <h3 class="title stroke-shape">Facilities and Services</h3>
                            <div class="sidebar-category">
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="f1" />
                                    <label for="f1">Air Conditioning</label>
                                </div>
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="chb12" />
                                    <label for="chb12">Airport Transport</label>
                                </div>
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="f2" />
                                    <label for="f2">Fitness Center</label>
                                </div>
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="f3" />
                                    <label for="f3">Flat Tv</label>
                                </div>
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="f4" />
                                    <label for="f4">Heater</label>
                                </div>
                                <div class="custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="f5" />
                                    <label for="f5">Internet – Wifi</label>
                                </div>
                                <div class="collapse" id="facilitiesMenu">
                                    <div class="custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="f6" />
                                        <label for="f6">Parking</label>
                                    </div>
                                    <div class="custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="f7" />
                                        <label for="f7">Pool</label>
                                    </div>
                                    <div class="custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="f8" />
                                        <label for="f8">Restaurant</label>
                                    </div>
                                    <div class="custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="f9" />
                                        <label for="f9">Smoking Room</label>
                                    </div>
                                    <div class="custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="f10" />
                                        <label for="f10">Spa &amp; Sauna</label>
                                    </div>
                                    <div class="custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="f11" />
                                        <label for="f11">Washer &amp; Dryer</label>
                                    </div>
                                </div>
                                <a class="btn-text" data-bs-toggle="collapse" href="#facilitiesMenu" role="button" aria-expanded="false" aria-controls="facilitiesMenu">
                                    <span class="show-more">Show More <i class="la la-angle-down"></i></span>
                                    <span class="show-less">Show Less <i class="la la-angle-up"></i></span>
                                </a>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-lg-8">

                    <div class="card-item card-item-list">
                        <div class="card-img">
                            <a href="#!" class="d-block">
                                <img src="{{ asset('/frontend/images/img1.jpg') }}" alt="hotel-img" />
                            </a>
                            <span class="badge">Bestseller</span>
                            <div class="add-to-wishlist icon-element" data-bs-toggle="tooltip" data-placement="top" title="Bookmark">
                                <i class="la la-heart-o"></i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="#!">The Millennium Hilton New York</a>
                            </h3>
                            <p class="card-meta">124 E Huron St, New york</p>
                            <div class="card-rating">
                                <span class="badge text-white">5</span>
                                <span class="review__text">Stars</span>
                            </div>
                            <div class="card-price d-flex align-items-center justify-content-between">
                                <p>
                                    <span class="price__from">From</span>
                                    <span class="price__num">৳88.00</span>
                                    <span class="price__text">Per night</span>
                                </p>
                                <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="card-item card-item-list">
                        <div class="card-img">
                            <a href="#!" class="d-block">
                                <img src="{{ asset('/frontend/images/img2.jpg') }}" alt="hotel-img" />
                            </a>
                            <div class="add-to-wishlist icon-element" data-bs-toggle="tooltip" data-placement="top" title="Bookmark">
                                <i class="la la-heart-o"></i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="#!">Best Western Grant Park Hotel</a>
                            </h3>
                            <p class="card-meta">124 E Huron St, Chicago</p>
                            <div class="card-rating">
                                <span class="badge text-white">4</span>
                                <span class="review__text">Stars</span>
                            </div>
                            <div class="card-price d-flex align-items-center justify-content-between">
                                <p>
                                    <span class="price__from">From</span>
                                    <span class="price__num">৳58.00</span>
                                    <span class="price__text">Per night</span>
                                </p>
                                <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="card-item card-item-list">
                        <div class="card-img">
                            <a href="#!" class="d-block">
                                <img src="{{ asset('/frontend/images/img3.jpg') }}" alt="hotel-img" />
                            </a>
                            <span class="badge">Featured</span>
                            <div class="add-to-wishlist icon-element" data-bs-toggle="tooltip" data-placement="top" title="Bookmark">
                                <i class="la la-heart-o"></i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="#!">Hyatt Regency Maui Resort & Spa</a>
                            </h3>
                            <p class="card-meta">200 Nohea Kai Dr, Lahaina, HI</p>
                            <div class="card-rating">
                                <span class="badge text-white">5</span>
                                <span class="review__text">Star</span>
                            </div>
                            <div class="card-price d-flex align-items-center justify-content-between">
                                <p>
                                    <span class="price__from">From</span>
                                    <span class="price__num">৳88.00</span>
                                    <span class="price__text">Per night</span>
                                </p>
                                <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            {{-- <div class="row">
                <div class="col-lg-12">
                    <div class="btn-box mt-3 text-center">
                        <button type="button" class="theme-btn">
                            <i class="la la-refresh me-1"></i>Load More
                        </button>
                        <p class="font-size-13 pt-2">Showing 1 - 6 of 2224 Hotels</p>
                    </div>
                </div>
            </div> --}}

        </div>

    </section>

@endsection
