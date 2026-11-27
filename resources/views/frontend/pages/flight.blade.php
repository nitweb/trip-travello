@extends('frontend.master')

@section('frontend_title', 'Flight | Trip Travello')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    @php $bc = breadcrumb('flight'); @endphp
    <section class="breadcrumb-area bread-bg-6" {!! breadcrumbStyle($bc) !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="search-result-content">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <div class="breadcrumb-content">
                                        <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'Flight Search Result' }}</h2>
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
                                            <li>{{ $bc->title ?? 'Flight Search Result' }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>


                            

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

    {{-- ############### Search Form (outside cover) ############### --}}
    <section class="search-form-area pt-0 pb-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="search-result-content">
                        <div class="search-fields-container">
                                <div class="contact-form-action">
                                    {{-- Flight Tab --}}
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
                                            {{-- <li class="nav-item">
                                        <a class="nav-link" id="multi-city-tab" data-bs-toggle="tab" href="#multi-city" role="tab" aria-controls="multi-city" aria-selected="false">
                                            Multi-city
                                        </a>
                                    </li> --}}
                                        </ul>
                                    </div>

                                    <div class="tab-content" id="myTabContent3">

                                        {{-- Flight One Way --}}
                                        <div class="tab-pane fade show active" id="one-way" role="tabpanel" aria-labelledby="one-way-tab">
                                            <div class="contact-form-action">

                                                <form class="row align-items-center" action="{{ route('frontend.flight-booking.store') }}" method="post" autocomplete="off">
                                                    @csrf

                                                    <div class="col-lg-6 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Flying from</label>
                                                            <div class="form-group position-relative">
                                                                <span class="la la-map-marker form-icon"></span>
                                                                <input class="form-control flying-from" type="text" name="flying_from" placeholder="City or airport" value="{{ old('flying_from') }}" required />
                                                                <ul class="dropdown-menu flyingFromDropdown" style="display: none; position: absolute; top: 100%; left: 0; width: 100%;"></ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="input-box">
                                                            <label class="label-text">Flying to</label>
                                                            <div class="form-group position-relative">
                                                                <span class="la la-map-marker form-icon"></span>
                                                                <input class="form-control flying-to" type="text" name="flying_to" placeholder="City or airport" value="{{ old('flying_to') }}" required />
                                                                <ul class="dropdown-menu flyingToDropdown" style="display: none; position: absolute; top: 100%; left: 0; width: 100%;"></ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Departing</label>
                                                            <div class="form-group">
                                                                <span class="la la-calendar form-icon"></span>
                                                                <input class="date-range form-control" type="date" name="departing" value="{{ old('departing') }}" required />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Passengers</label>
                                                            <div class="form-group">
                                                                <span class="la la-user form-icon"></span>
                                                                <input class="form-control" type="number" min="1" name="passengers" value="{{ old('passengers') }}" required />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Coach</label>
                                                            <div class="form-group select-contain select2-container-wrapper w-auto">
                                                                <select class="select-contain-select" name="coach" required>
                                                                    <option value="">Select Coach</option>
                                                                    <option value="economy" {{ old('coach') == 'economy' ? 'selected' : '' }}>Economy</option>
                                                                    <option value="business" {{ old('coach') == 'business' ? 'selected' : '' }}>Business</option>
                                                                    <option value="first_class" {{ old('coach') == 'first_class' ? 'selected' : '' }}>First class</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <button type="submit" class="theme-btn w-100 text-center margin-top-20px">Submit Now</button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>

                                        {{-- Flight Round-trip --}}
                                        <div class="tab-pane fade" id="round-trip" role="tabpanel" aria-labelledby="round-trip-tab">
                                            <div class="contact-form-action">

                                                <form class="row align-items-center" action="{{ route('frontend.flight-booking.store') }}" method="post" autocomplete="off">
                                                    @csrf

                                                    <div class="col-lg-6 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Flying from</label>
                                                            <div class="form-group position-relative">
                                                                <span class="la la-map-marker form-icon"></span>
                                                                <input class="form-control flying-from" type="text" name="flying_from" placeholder="City or airport" value="{{ old('flying_from') }}" required />
                                                                <ul class="dropdown-menu flyingFromDropdown" style="display: none; position: absolute; top: 100%; left: 0; width: 100%;"></ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="input-box">
                                                            <label class="label-text">Flying to</label>
                                                            <div class="form-group position-relative">
                                                                <span class="la la-map-marker form-icon"></span>
                                                                <input class="form-control flying-to" type="text" name="flying_to" placeholder="City or airport" value="{{ old('flying_to') }}" required />
                                                                <ul class="dropdown-menu flyingToDropdown" style="display: none; position: absolute; top: 100%; left: 0; width: 100%;"></ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Departing</label>
                                                            <div class="form-group">
                                                                <span class="la la-calendar form-icon"></span>
                                                                <input class="date-range form-control" type="date" name="departing" value="{{ old('departing') }}" required />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Returning</label>
                                                            <div class="form-group">
                                                                <span class="la la-calendar form-icon"></span>
                                                                <input class="date-range form-control" type="date" name="returning" value="{{ old('returning') }}" required />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Passengers</label>
                                                            <div class="form-group">
                                                                <span class="la la-user form-icon"></span>
                                                                <input class="form-control" type="number" min="1" name="passengers" value="{{ old('passengers') }}" required />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 pe-0">
                                                        <div class="input-box">
                                                            <label class="label-text">Coach</label>
                                                            <div class="form-group select-contain select2-container-wrapper w-auto">
                                                                <select class="select-contain-select" name="coach" required>
                                                                    <option value="">Select Coach</option>
                                                                    <option value="economy" {{ old('coach') == 'economy' ? 'selected' : '' }}>Economy</option>
                                                                    <option value="business" {{ old('coach') == 'business' ? 'selected' : '' }}>Business</option>
                                                                    <option value="first_class" {{ old('coach') == 'first_class' ? 'selected' : '' }}>First class</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <button type="submit" class="theme-btn w-100 text-center margin-top-20px">Submit Now</button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>

                                        {{-- Flight Multi-city --}}
                                        {{-- <div class="tab-pane fade multi-flight-wrap" id="multi-city" role="tabpanel" aria-labelledby="multi-city-tab">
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
                                </div> --}}

                                    </div>
                                </div>

                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ############### Exclusive Offers ############### --}}
    @include('frontend.home.exclusive_offers')

    {{-- ############### Search Top Airlines ############### --}}
    @include('frontend.home.search_top_airlines')

    <script>
        $(document).ready(function() {
            // Trigger search on keyup
            $('.flying-from').on('keyup', function() {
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
                    $('.flyingFromDropdown').empty().hide();
                }
            });

            // Function to render the hotel list
            function renderHotelList(data) {
                let $dropdown = $('.flyingFromDropdown');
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
                        $('.flying-from').val(displayText);
                        $dropdown.hide();
                    });

                    $dropdown.append(listItem);
                });
            }

            // Hide the dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.form-group').length) {
                    $('.flyingFromDropdown').hide();
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Trigger search on keyup
            $('.flying-to').on('keyup', function() {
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
                    $('.flyingToDropdown').empty().hide();
                }
            });

            // Function to render the hotel list
            function renderHotelList(data) {
                let $dropdown = $('.flyingToDropdown');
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
                        $('.flying-to').val(displayText);
                        $dropdown.hide();
                    });

                    $dropdown.append(listItem);
                });
            }

            // Hide the dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.form-group').length) {
                    $('.flyingToDropdown').hide();
                }
            });
        });
    </script>


@endsection
