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
                                    <form action="#" class="row">
                                        <div class="col-lg-3 col-sm-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Where would like to go?</label>
                                                <div class="form-group">
                                                    <span class="la la-map-marker form-icon"></span>
                                                    <input class="form-control" type="text" placeholder="Destination" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end col-lg-3 -->
                                        <div class="col-lg-3 col-sm-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Check in - Check out</label>
                                                <div class="form-group">
                                                    <span class="la la-calendar form-icon"></span>
                                                    <input class="date-range form-control" type="text" name="daterange" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end col-lg-3 -->
                                        <div class="col-lg-3 col-sm-6 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Room Type</label>
                                                <div class="form-group select2-container-wrapper">
                                                    <div class="select-contain select-contain-shadow w-auto">
                                                        <select class="select-contain-select">
                                                            <option value="0">Select Type</option>
                                                            <option value="1">Single</option>
                                                            <option value="2">Double</option>
                                                            <option value="3">Triple</option>
                                                            <option value="4">Quad</option>
                                                            <option value="5">Queen</option>
                                                            <option value="6">King</option>
                                                            <option value="7">Twin</option>
                                                            <option value="8">Double-double</option>
                                                            <option value="9">Studio</option>
                                                            <option value="10">Suite</option>
                                                            <option value="11">Mini Suite</option>
                                                            <option value="12">President Suite</option>
                                                            <option value="13">President Suite</option>
                                                            <option value="14">Apartments</option>
                                                            <option value="15">Connecting rooms</option>
                                                            <option value="16">Murphy Room</option>
                                                            <option value="17">Accessible Room</option>
                                                            <option value="18">Cabana</option>
                                                            <option value="19">Adjoining rooms</option>
                                                            <option value="20">Adjacent rooms</option>
                                                            <option value="21">Villa</option>
                                                            <option value="22">Executive Floor</option>
                                                            <option value="23">Smoking room</option>
                                                            <option value="24">Non-Smoking Room</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end col-lg-3 -->
                                        <div class="col-lg-3 col-sm-6">
                                            <div class="input-box">
                                                <label class="label-text">Guests and Rooms</label>
                                                <div class="form-group">
                                                    <div class="dropdown dropdown-contain gty-container">
                                                        <a class="dropdown-toggle dropdown-btn" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                                            <span class="adult" data-text="Adult" data-text-multi="Adults">0 Adult</span>
                                                            -
                                                            <span class="children" data-text="Child" data-text-multi="Children">0 Child</span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-wrap">
                                                            <div class="dropdown-item">
                                                                <div class="qty-box d-flex align-items-center justify-content-between">
                                                                    <label>Rooms</label>
                                                                    <div class="qtyBtn d-flex align-items-center">
                                                                        <div class="qtyDec">
                                                                            <i class="la la-minus"></i>
                                                                        </div>
                                                                        <input type="text" name="room_number" value="0" class="qty-input" />
                                                                        <div class="qtyInc">
                                                                            <i class="la la-plus"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-item">
                                                                <div class="qty-box d-flex align-items-center justify-content-between">
                                                                    <label>Adults</label>
                                                                    <div class="qtyBtn d-flex align-items-center">
                                                                        <div class="qtyDec">
                                                                            <i class="la la-minus"></i>
                                                                        </div>
                                                                        <input type="text" name="adult_number" value="0" />
                                                                        <div class="qtyInc">
                                                                            <i class="la la-plus"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-item">
                                                                <div class="qty-box d-flex align-items-center justify-content-between">
                                                                    <label>Children</label>
                                                                    <div class="qtyBtn d-flex align-items-center">
                                                                        <div class="qtyDec">
                                                                            <i class="la la-minus"></i>
                                                                        </div>
                                                                        <input type="text" name="child_number" value="0" />
                                                                        <div class="qtyInc">
                                                                            <i class="la la-plus"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end dropdown -->
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end col-lg-3 -->
                                    </form>
                                </div>
                                <!-- end contact-form-action -->
                                <div class="advanced-wrap">
                                    <a class="btn collapse-btn theme-btn-hover-gray font-size-15" data-bs-toggle="collapse" href="#collapseTwo" role="button" aria-expanded="false" aria-controls="collapseTwo">
                                        More option <i class="la la-angle-down ms-1"></i>
                                    </a>
                                    <div class="pt-3 collapse" id="collapseTwo">
                                        <div class="slider-range-wrap">
                                            <div class="price-slider-amount padding-bottom-20px">
                                                <label for="amount" class="filter__label">Price:</label>
                                                <input type="text" id="amount" class="amounts" readonly />
                                            </div>
                                            <!-- end price-slider-amount -->
                                            <div id="slider-range"></div>
                                            <!-- end slider-range -->
                                        </div>
                                        <!-- end slider-range-wrap -->
                                        <div class="checkbox-wrap padding-top-30px">
                                            <h3 class="title font-size-15 pb-3">
                                                Hotel Facilities
                                            </h3>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c1" />
                                                <label for="c1">Air Conditioning</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c2" />
                                                <label for="c2">Airport Transport</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c3" />
                                                <label for="c3">Fitness Center</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c4" />
                                                <label for="c4">Flat Tv</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c5" />
                                                <label for="c5">Heater</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c6" />
                                                <label for="c6">Internet - wi-fi</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c7" />
                                                <label for="c7">Parking</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c8" />
                                                <label for="c8">Pool</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c9" />
                                                <label for="c9">Restaurant</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c10" />
                                                <label for="c10">Smoking Room</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c11" />
                                                <label for="c11">Spa & Sauna</label>
                                            </div>
                                            <div class="custom-checkbox d-inline-block me-4">
                                                <input type="checkbox" class="form-check-input" id="c12" />
                                                <label for="c12">Washer & Dryer</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn-box pt-3">
                                    <a href="#" class="theme-btn">Search Now</a>
                                </div>
                            </div>
                            <!-- end search-fields-container -->
                        </div>
                        <!-- end search-result-content -->
                    </div>
                    <!-- end col-lg-12 -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end breadcrumb-wrap -->
        <div class="bread-svg-box">
            <svg class="bread-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
                <polygon points="100 0 50 10 0 0 0 10 100 10"></polygon>
            </svg>
        </div>
        <!-- end bread-svg -->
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
                                    <div class="add-to-wishlist icon-element" data-bs-toggle="tooltip" data-placement="top" title="Bookmark">
                                        <i class="la la-heart-o"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-title">
                                        <a href="{{ route('frontend.hotel.details', $item->slug) }}">{{ $item->name }}</a>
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
                                        <a href="{{ route('frontend.hotel.details', $item->slug) }}" class="btn-text">See details<i class="la la-angle-right"></i></a>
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
