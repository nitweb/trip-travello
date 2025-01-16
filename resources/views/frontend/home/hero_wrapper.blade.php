<section class="hero-wrapper">

    <div class="hero-box hero-bg">

        <span class="line-bg line-bg1"></span>
        <span class="line-bg line-bg2"></span>
        <span class="line-bg line-bg3"></span>
        <span class="line-bg line-bg4"></span>
        <span class="line-bg line-bg5"></span>
        <span class="line-bg line-bg6"></span>

        <div class="container">

            <div class="row">

                <div class="col-lg-12 mx-auto responsive--column-l">

                    <div class="hero-content pb-5">
                        <div class="section-heading">
                            <h2 class="sec__title cd-headline zoom">
                                Amazing
                                <span class="cd-words-wrapper">
                                    <b class="is-visible">Tours</b>
                                    <b>Adventures</b>
                                    <b>Flights</b>
                                    <b>Hotels</b>
                                    <b>Tourist Visa</b>
                                    <b>Student Visa</b>
                                    <b>Work Permit Visa</b>
                                    <b>Medical Visa</b>
                                </span>
                                Waiting for You
                            </h2>
                        </div>
                    </div>

                    <div class="section-tab text-center ps-4 d-flex justify-content-center">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center active" id="flight-tab" data-bs-toggle="tab" href="#flight" role="tab" aria-controls="flight" aria-selected="true">
                                    <i class="la la-plane me-1"></i>Flights
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center" id="hotel-tab" data-bs-toggle="tab" href="#hotel" role="tab" aria-controls="hotel" aria-selected="false">
                                    <i class="la la-hotel me-1"></i>Hotels
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center" id="visa-tab" data-bs-toggle="tab" href="#visa" role="tab" aria-controls="visa" aria-selected="false">
                                    <i class="la la-globe me-1"></i>Visa
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content search-fields-container" id="myTabContent">

                        <div class="tab-pane fade show active" id="flight" role="tabpanel" aria-labelledby="flight-tab">
                            <div class="section-tab section-tab-2 pb-3">
                                <ul class="nav nav-tabs" id="myTab3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="one-way-tab" data-bs-toggle="tab" href="#one-way" role="tab" aria-controls="one-way" aria-selected="true">
                                            One way
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="round-trip-tab" data-bs-toggle="tab" href="#round-trip" role="tab" aria-controls="round-trip" aria-selected="false">
                                            Round-trip
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="multi-city-tab" data-bs-toggle="tab" href="#multi-city" role="tab" aria-controls="multi-city" aria-selected="false">
                                            Multi-city
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-content" id="myTabContent3">


<<<<<<< HEAD
                                {{-- Flight One Way --}}
                                <div class="tab-pane fade show active" id="one-way" role="tabpanel" aria-labelledby="one-way-tab">
                                    <div class="contact-form-action">

                                        @if (Auth::check())
                                        <form class="row align-items-center" action="{{ route('frontend.flight-booking.store') }}" method="post" autocomplete="off">
                                            @csrf

=======




                                <div class="tab-pane fade show active" id="one-way" role="tabpanel" aria-labelledby="one-way-tab">
                                    <div class="contact-form-action">
                                        <form action="#" class="row align-items-center">
                                            <!-- Flying From -->
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
                                            <div class="col-lg-6 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying from</label>
                                                    <div class="form-group position-relative">
                                                        <span class="la la-map-marker form-icon"></span>
<<<<<<< HEAD
                                                        <input class="form-control" type="text" id="flying-from" name="flying_from" placeholder="City or airport" value="{{ Auth::user()->flying_from }}" />
                                                        <ul id="flyingFromDropdown" class="dropdown-menu" style="display: none; position: absolute; top: 100%; left: 0; width: 100%;"></ul>
=======
                                                        <input id="flyingFrom" class="form-control" type="text" placeholder="City or airport" autocomplete="off" />
                                                        <ul id="flyingFromDropdown" class="dropdown-menu"></ul>
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
                                                    </div>
                                                </div>
                                            </div>

<<<<<<< HEAD
=======
                                            <!-- Flying To -->
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
                                            <div class="col-lg-6">
                                                <div class="input-box">
                                                    <label class="label-text">Flying to</label>
                                                    <div class="form-group position-relative">
                                                        <span class="la la-map-marker form-icon"></span>
<<<<<<< HEAD
                                                        <input class="form-control" type="text" id="flying-to" name="flying_to" placeholder="City or airport" value="{{ Auth::user()->flying_to }}" />
                                                        <ul id="flyingToDropdown" class="dropdown-menu" style="display: none; position: absolute; top: 100%; left: 0; width: 100%;"></ul>
=======
                                                        <input id="flyingTo" class="form-control" type="text" placeholder="City or airport" autocomplete="off" />
                                                        <ul id="flyingToDropdown" class="dropdown-menu"></ul>
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
                                                    </div>
                                                </div>
                                            </div>

<<<<<<< HEAD
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Departing</label>
                                                    <div class="form-group">
                                                        <span class="la la-calendar form-icon"></span>
                                                        <input class="date-range form-control" type="date" name="departing" value="{{ Auth::user()->departing }}" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Passengers</label>
                                                    <div class="form-group">
                                                        <span class="la la-user form-icon"></span>
                                                        <input class="form-control" type="number" min="1" name="passengers" value="{{ Auth::user()->passengers }}" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Coach</label>
                                                    <div class="form-group select-contain select2-container-wrapper w-auto">
                                                        <select class="select-contain-select" name="coach">
                                                            <option value="economy" selected>Economy</option>
                                                            <option value="business">Business</option>
                                                            <option value="first_class">First class</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3">
                                                <button type="submit" class="theme-btn w-100 text-center margin-top-20px">Submit Now</button>
=======
                                            <div class="col-lg-3">
                                                <button type="submit" class="theme-btn w-100 text-center margin-top-20px">
                                                    Search Now
                                                </button>
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
                                            </div>
                                        </form>
                                        @else
                                        <a href="{{ route('frontend.user-login') }}" class="theme-btn w-100 text-center margin-top-20px">Please Login</a>
                                        @endif

                                    </div>
                                </div>






<<<<<<< HEAD
=======


>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
                                <!-- end tab-pane -->
                                <div class="tab-pane fade" id="round-trip" role="tabpanel" aria-labelledby="round-trip-tab">
                                    <div class="contact-form-action">
                                        <form action="#" class="row align-items-center">
                                            <div class="col-lg-6 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying from</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text" placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-6">
                                                <div class="input-box">
                                                    <label class="label-text">Flying to</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text" placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Departing - Returning</label>
                                                    <div class="form-group">
                                                        <span class="la la-calendar form-icon"></span>
                                                        <input class="date-range form-control" type="text" name="daterange" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Passengers</label>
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
                                                                <div class="dropdown-item">
                                                                    <div class="qty-box d-flex align-items-center justify-content-between">
                                                                        <label>Infants</label>
                                                                        <div class="qtyBtn d-flex align-items-center">
                                                                            <div class="qtyDec">
                                                                                <i class="la la-minus"></i>
                                                                            </div>
                                                                            <input type="text" name="infants_number" value="0" />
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
                                            <div class="col-lg-3 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Coach</label>
                                                    <div class="form-group select2-container-wrapper">
                                                        <div class="select-contain w-auto">
                                                            <select class="select-contain-select">
                                                                <option value="1" selected>Economy</option>
                                                                <option value="2">Business</option>
                                                                <option value="3">First class</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-3">
                                                <a href="flight-search-result.html" class="theme-btn w-100 text-center margin-top-20px">Search
                                                    Now</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- end tab-pane -->
                                <div class="tab-pane fade multi-flight-wrap" id="multi-city" role="tabpanel" aria-labelledby="multi-city-tab">
                                    <div class="contact-form-action multi-flight-field d-flex align-items-center">
                                        <form action="#" class="row flex-grow-1 align-items-center">
                                            <div class="col-lg-4 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying from</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text" placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-4 pe-0">
                                                <div class="input-box">
                                                    <label class="label-text">Flying to</label>
                                                    <div class="form-group">
                                                        <span class="la la-map-marker form-icon"></span>
                                                        <input class="form-control" type="text" placeholder="City or airport" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                            <div class="col-lg-4">
                                                <div class="input-box">
                                                    <label class="label-text">Departing</label>
                                                    <div class="form-group">
                                                        <span class="la la-calendar form-icon"></span>
                                                        <input class="date-range form-control date-multi-picker" id="date" type="text" name="daterange-single" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-3 -->
                                        </form>
                                        <div class="multi-flight-delete-wrap pt-3 ps-3">
                                            <button class="multi-flight-remove" type="button">
                                                <i class="la la-remove"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-lg-3 pe-0">
                                            <div class="form-group">
                                                <button class="theme-btn add-flight-btn margin-top-40px w-100" type="button">
                                                    <i class="la la-plus me-1"></i>Add another flight
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Passengers</label>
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
                                                            <div class="dropdown-item">
                                                                <div class="qty-box d-flex align-items-center justify-content-between">
                                                                    <label>Infants</label>
                                                                    <div class="qtyBtn d-flex align-items-center">
                                                                        <div class="qtyDec">
                                                                            <i class="la la-minus"></i>
                                                                        </div>
                                                                        <input type="text" name="infants_number" value="0" />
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
                                        <div class="col-lg-3 pe-0">
                                            <div class="input-box">
                                                <label class="label-text">Coach</label>
                                                <div class="form-group select2-container-wrapper">
                                                    <div class="select-contain w-auto">
                                                        <select class="select-contain-select">
                                                            <option value="1" selected>Economy</option>
                                                            <option value="2">Business</option>
                                                            <option value="3">First class</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end col-lg-3 -->
                                        <div class="col-lg-3">
                                            <a href="" class="theme-btn w-100 text-center margin-top-20px">Search
                                                Now</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- end tab-pane -->
                            </div>
                        </div>



                        {{-- hotel --}}
                        <div class="tab-pane fade" id="hotel" role="tabpanel" aria-labelledby="hotel-tab">
                            <div class="contact-form-action">

                                <form action="{{ route('frontend.hotel.search') }}" method="GET" class="row">

                                    <div class="col-lg-3 col-sm-6 pe-0">
                                        <div class="input-box">
                                            <label class="label-text">Destination / Hotel name</label>
                                            <div class="form-group position-relative">
                                                <span class="la la-map-marker form-icon"></span>
                                                <input id="search_hotel_home" class="form-control" type="text" placeholder="Destination / Hotel name" name="city" value="{{ request('hotel_city') }}" autocomplete="off" />
                                                <ul id="searchHotelsHome" class="dropdown-menu" style="display: none; position: absolute; top: 100%; left: 0; width: 100%;"></ul>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-3 col-sm-6 pe-0">
                                        <div class="input-box">
                                            <label class="label-text">Check in</label>
                                            <div class="form-group">
                                                <span class="la la-calendar form-icon"></span>
                                                <input class="date-range form-control" type="date" name="check_in_date" min="{{ date('Y-m-d') }}" value="{{ request('check_in_date') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-sm-6 pe-0">
                                        <div class="input-box">
                                            <label class="label-text">Check out</label>
                                            <div class="form-group">
                                                <span class="la la-calendar form-icon"></span>
                                                <input class="date-range form-control" type="date" name="check_out_date" min="{{ date('Y-m-d') }}" value="{{ request('check_out_date') }}">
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
                                                        <option value="single" {{ request('room_type') == 'single' ? 'selected' : '' }}>
                                                            Single</option>
                                                        <option value="double" {{ request('room_type') == 'double' ? 'selected' : '' }}>
                                                            Double</option>
                                                        <option value="triple" {{ request('room_type') == 'triple' ? 'selected' : '' }}>
                                                            Triple</option>
                                                        <option value="quad" {{ request('room_type') == 'quad' ? 'selected' : '' }}>Quad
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

                        {{-- Visa --}}
                        <div class="tab-pane fade" id="visa" role="tabpanel" aria-labelledby="visa-tab">
                            <div class="contact-form-action">
                                <form id="visa-search-form" class="row align-items-center" onsubmit="return redirectToVisaDetails()">
                                    <div class="col-lg-6 pe-0">
                                        <div class="input-box">
                                            <label class="label-text">COUNTRY</label>
                                            <div class="form-group select2-container-wrapper">
                                                <div class="select-contain w-auto">
                                                    <select class="select-contain-select" name="country" id="country-select" required>
                                                        <option value="" selected>Select destination</option>
                                                        @foreach ($visa_country_name as $country)
                                                            <option value="{{ $country }}">{{ $country }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 pe-0">
                                        <div class="input-box">
                                            <label class="label-text">VISA TYPE</label>
                                            <div class="form-group select-contain select2-container-wrapper w-auto">
                                                <select class="select-contain-select" name="visa_type" id="visa-type-select" required>
                                                    <option value="" selected>Select type</option>
                                                    @foreach ($visa_type as $type)
                                                        <option value="{{ $type }}">{{ ucfirst($type) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn-box pt-3">
                                        <button type="submit" class="theme-btn">Search Now</button>
                                    </div>
                                    <div class="col-lg-12 text-center">
                                        <div class="error-message mt-2 text-danger" id="error-message"></div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <svg class="hero-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
            <path d="M0 10 0 0 A 90 59, 0, 0, 0, 100 0 L 100 10 Z"></path>
        </svg>

    </div>

</section>

<script>
    function redirectToVisaDetails() {
        const country = document.getElementById('country-select').value.trim();
        const visaType = document.getElementById('visa-type-select').value.trim();

        const countrySlug = country.toLowerCase().replace(/\s+/g, '-');
        const visaTypeSlug = visaType.toLowerCase().replace(/\s+/g, '-');

        const url = `/visa/${countrySlug}-${visaTypeSlug}`;
        fetch(url, {
                method: 'HEAD'
            })
            .then(response => {
                if (response.ok) {
                    window.location.href = url;
                } else {
                    document.getElementById('error-message').innerHTML = `Visa not available in ${visaType} type for ${country}. Please choose a different type.`;
                }
            })
            .catch(error => console.error('Error:', error));

        return false; // Prevent form submission
    }
</script>

<script>
    $(document).ready(function() {
        // Trigger search on keyup
        $('#search_hotel_home').on('keyup', function() {
            let text = $(this).val().trim();

            if (text.length > 0) {
                $.ajax({
                    url: "{{ url('/get-search-hotel/') }}",
                    type: "POST",
                    data: {
                        search: text,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(result) {
                        renderHotelList(result);
                    },
                    error: function() {
                        console.error("Error fetching hotel suggestions");
                    }
                });
            } else {
                $('#searchHotelsHome').hide().empty();
            }
        });

        // Function to render the hotel list
        function renderHotelList(data) {
            let $dropdown = $('#searchHotelsHome');
            $dropdown.empty().show();

            if (data.length === 0) {
                $dropdown.append('<li class="text-muted">No results found</li>');
                return;
            }

            $.each(data, function(index, item) {
                let displayText = item.name || item.city || 'Unknown';
                let listItem = $('<li class="hotel_city dropdown-item"></li>').text(displayText);

                // Set the input value on click
                listItem.on('click', function() {
                    $('#search_hotel_home').val(displayText);
                    $dropdown.hide();
                });

                $dropdown.append(listItem);
            });
        }

        // Hide the dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.form-group').length) {
                $('#searchHotelsHome').hide();
            }
        });
    });
</script>

<<<<<<< HEAD
<script>
    $(document).ready(function() {
        // Trigger search on keyup
        $('#flying-from').on('keyup', function() {
            let text = $(this).val().trim();
            if (text.length > 0) {
                $.ajax({
                    url: "{{ route('frontend.flight.search') }}",
                    type: "get",
=======

<script>
    $(document).ready(function() {
        // Trigger search on keyup
        $('#search_hotel_home').on('keyup', function() {
            let text = $(this).val().trim();

            if (text.length > 0) {
                $.ajax({
                    url: "{{ url('/get-search-hotel/') }}",
                    type: "POST",
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
                    data: {
                        search: text,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(result) {
                        renderHotelList(result);
                    },
                    error: function() {
                        console.error("Error fetching hotel suggestions");
                    }
                });
            } else {
<<<<<<< HEAD
                $('#flyingFromDropdown').empty().hide();
=======
                $('#searchHotelsHome').hide().empty();
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
            }
        });

        // Function to render the hotel list
        function renderHotelList(data) {
<<<<<<< HEAD
            let $dropdown = $('#flyingFromDropdown');
            $dropdown.empty().show();

            if (data.length === 0) {
                $dropdown.hide();
                return;
            }

            $.each(data, function(index, item) {
                let displayText = item.name;
                let listItem = $('<li class="hotel_city dropdown-item"></li>').text(displayText);

                // Set the input value on click
                listItem.on('click', function() {
                    $('#flying-from').val(displayText);
                    $dropdown.hide();
                });

                $dropdown.append(listItem);
            });
        }

        // Hide the dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.form-group').length) {
                $('#flyingFromDropdown').hide();
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Trigger search on keyup
        $('#flying-to').on('keyup', function() {
            let text = $(this).val().trim();
            if (text.length > 0) {
                $.ajax({
                    url: "{{ route('frontend.flight.search') }}",
                    type: "get",
                    data: {
                        search: text,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(result) {
                        renderHotelList(result);
                    },
                    error: function() {
                        console.error("Error fetching hotel suggestions");
                    }
                });
            } else {
                $('#flyingToDropdown').empty().hide();
            }
        });

        // Function to render the hotel list
        function renderHotelList(data) {
            let $dropdown = $('#flyingToDropdown');
            $dropdown.empty().show();

            if (data.length === 0) {
                $dropdown.hide();
                return;
            }

            $.each(data, function(index, item) {
                let displayText = item.name;
                let listItem = $('<li class="hotel_city dropdown-item"></li>').text(displayText);

                // Set the input value on click
                listItem.on('click', function() {
                    $('#flying-to').val(displayText);
                    $dropdown.hide();
                });

                $dropdown.append(listItem);
            });
        }

        // Hide the dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.form-group').length) {
                $('#flyingToDropdown').hide();
=======
            let $dropdown = $('#searchHotelsHome');
            $dropdown.empty().show();

            if (data.length === 0) {
                $dropdown.append('<li class="text-muted">No results found</li>');
                return;
            }

            $.each(data, function(index, item) {
                let displayText = item.name || item.city || 'Unknown';
                let listItem = $('<li class="hotel_city dropdown-item"></li>').text(displayText);

                // Set the input value on click
                listItem.on('click', function() {
                    $('#search_hotel_home').val(displayText);
                    $dropdown.hide();
                });

                $dropdown.append(listItem);
            });
        }

        // Hide the dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.form-group').length) {
                $('#searchHotelsHome').hide();
            }
        });
    });
</script>



<script>
    $(document).ready(function() {
        // Function to fetch countries from the server
        function fetchCountries(query, callback) {
            if (query.length > 0) {
                $.ajax({
                    url: "{{ url('/countries/search') }}", // Endpoint for country search
                    type: "POST",
                    data: {
                        search: query,
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        callback(response);
                    },
                    error: function() {
                        console.error("Error fetching country suggestions");
                    },
                });
            } else {
                callback([]); // Return empty results if no query
            }
        }

        // Function to render country suggestions
        function renderDropdown($dropdown, data, inputId) {
            $dropdown.empty().show();

            if (data.length === 0) {
                $dropdown.append('<li class="dropdown-item text-muted">No results found</li>');
                return;
            }

            $.each(data, function(index, country) {
                let listItem = $('<li class="dropdown-item"></li>')
                    .text(country.name.common)
                    .on('click', function() {
                        $(`#${inputId}`).val(country.name.common);
                        $dropdown.hide();
                    });
                $dropdown.append(listItem);
            });
        }

        // Event handlers for Flying From and Flying To
        $('#flyingFrom').on('keyup', function() {
            let query = $(this).val().trim();
            let $dropdown = $('#flyingFromDropdown');

            fetchCountries(query, function(data) {
                renderDropdown($dropdown, data, 'flyingFrom');
            });
        });

        $('#flyingTo').on('keyup', function() {
            let query = $(this).val().trim();
            let $dropdown = $('#flyingToDropdown');

            fetchCountries(query, function(data) {
                renderDropdown($dropdown, data, 'flyingTo');
            });
        });

        // Hide dropdowns when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.form-group').length) {
                $('.dropdown-menu').hide();
>>>>>>> d5bce735b0918b67e3487d82381730d4169ce9ff
            }
        });
    });
</script>
