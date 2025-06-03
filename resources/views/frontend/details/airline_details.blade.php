@extends('frontend.master')

@section('frontend_title', $airline->airline_name . ' | Trip Travello')

@section('frontend_content')

    <style>
        /* Main Card Styling */
        .deal-card {
            background: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
            position: relative;
        }

        /* Image Styling */
        .image-container {
            position: absolute;
            top: 15px;
            left: 15px;
        }

        .airline-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Title Section */
        .deal-title {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-left: 60px;
            /* Add spacing to avoid overlapping the image */
            margin-bottom: 10px;
        }

        .route-info .deal__title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }

        .route-info .airport-code {
            font-size: 18px;
            font-weight: bold;
            color: #d32f2f;
        }

        .route-info .airport-details {
            font-size: 14px;
            color: #757575;
            margin: 5px 0 0;
        }

        .date-info .date {
            font-size: 14px;
            color: #757575;
        }

        /* Action Section */
        .deal-action-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e6e6e6;
            padding-top: 10px;
            margin-top: 10px;
        }

        .price-box .price__num {
            font-size: 20px;
            font-weight: bold;
            color: #ff5722;
        }

        .trip-type {
            font-size: 14px;
            font-weight: bold;
            color: #009688;
        }

        .about-section {
            /* max-width: 900px; */
            margin: 0 auto;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            line-height: 1.8;
            color: #333;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .about-section h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: bold;
            color: #2c3e50;
        }

        .about-section h3 {
            font-size: 20px;
            margin-top: 30px;
            margin-bottom: 10px;
            font-weight: bold;
            color: #34495e;
        }

        .about-section p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .about-section p br {
            margin-top: 10px;
        }
    </style>


    <section class="info-area info-bg padding-top-90px padding-bottom-70px">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading text-center">
                        <h2 class="sec__title">Why fly Trip Travello?</h2>
                    </div>
                    <!-- end section-heading -->
                </div>
                <!-- end col-lg-12 -->
            </div>
            <!-- end row -->
            <div class="row padding-top-60px">
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb text-color-2">
                            <i class="la la-briefcase"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">Bags fly free</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb-2 text-color-3">
                            <i class="la la-exchange"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">No change fees</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb-3 text-color-4">
                            <i class="la la-wifi"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">Gate to gate WiFi</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column">
                    <div class="icon-box icon-layout-2 d-flex">
                        <div class="info-icon flex-shrink-0 bg-rgb-4 text-color-5">
                            <i class="la la-plane"></i>
                        </div>
                        <!-- end info-icon-->
                        <div class="info-content">
                            <h4 class="info__title">Fly in comfort</h4>
                            <p class="info__desc">
                                Vestibulum a blandit ex, in tempor. Phasellus dolor
                            </p>
                        </div>
                        <!-- end info-content -->
                    </div>
                    <!-- end icon-box -->
                </div>
                <!-- end col-lg-3 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>

    <section class="padding-bottom-80px">

        <div class="container">

            <div>
                <h2 style="text-align: center; font-size: 28px; margin-bottom: 20px; font-weight: bold; color: #2c3e50;">About {{ $airline->airline_name }}</h2>
                <div class="text-justify">
                    {!! $airline->airline_description !!}
                </div>
            </div>


        </div>

    </section>

    {{-- <section class="faq-area section--padding">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <div class="section-heading text-center">
                        <h2 class="sec__title">Frequently Asked Questions</h2>
                        <p class="sec__desc pt-3">
                            Trip Travello Flights offers a variety of options at the cheapest prices on domestic &
                            international routes. Choose the best from the top airlines on triptravello.com
                        </p>
                    </div>
                </div>
                <div class="col-lg-2"></div>
            </div>

            <div class="row padding-top-60px">

                <div class="col-lg-2"></div>

                <div class="col-lg-8">
                    <div class="accordion accordion-item" id="accordionExample">

                        <div class="card">
                            <div class="card-header" id="faqHeadingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne" aria-expanded="true" aria-controls="faqCollapseOne">
                                        <span>To which destinations does Biman Bangladesh Airlines fly?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseOne" class="collapse show" aria-labelledby="faqHeadingOne" data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        Biman Bangladesh Airlines flies directly to 16 international and eight domestic
                                        destinations, including Dhaka, Saidpur, Cox's Bazar, Chittagong and Sylhet.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingTwo">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                                        <span>Why use ShareTrip to book Biman Bangladesh Airlines flights?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseTwo" class="collapse" aria-labelledby="faqHeadingTwo" data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        We are the approved agent for Biman Bangladesh Airlines, and we find you the best
                                        rates/flights. With us, you will get the lowest fares and the best suitable options
                                        for your trip without worrying about any hidden fees.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingThree">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree" aria-expanded="false" aria-controls="faqCollapseThree">
                                        <span>What is my allowance for checked baggage?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseThree" class="collapse" aria-labelledby="faqHeadingThree" data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p><strong>Free Baggage Allowance For Business Class:</strong> Two pieces of bags having
                                        a maximum weight of 30 KGs.</p>

                                    <p>The sum of 3 dimensions such as length, breadth, and heights must not exceed 158
                                        centimetres or 62 inches for an individual piece.</p>

                                    <p>&nbsp;</p>

                                    <p><strong>Free Baggage Allowance For Economy Class:</strong> Two pieces of bags having
                                        a maximum weight of 20 KGs.</p>

                                    <p>The sum of 3 dimensions such as length, breadth and heights must not exceed 158
                                        centimetres or 62 inches for an individual piece.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingFour">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour" aria-expanded="false" aria-controls="faqCollapseFour">
                                        <span>What is my allowance for an infant's checked baggage?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseFour" class="collapse" aria-labelledby="faqHeadingFour" data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p><strong>Free Baggage Allowance:</strong> Per piece is limited to 10 KGs.</p>

                                    <p>The sum of 3 dimensions such as length, breadth and heights must not exceed 115
                                        centimetres or 45 inches for an individual piece.</p>

                                    <p>Moreover, one collapsible infant car seat or carrycot is subject to space
                                        availability.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingFive">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFive" aria-expanded="false" aria-controls="faqCollapseFive">
                                        <span>How will my baggage allowance be calculated?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseFive" class="collapse" aria-labelledby="faqHeadingFive" data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        Your baggage allowance is calculated by piece or weight based on the flight route.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="faqHeadingSix">
                                <h2 class="mb-0">
                                    <button class="btn btn-link d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseSix" aria-expanded="false" aria-controls="faqCollapseSix">
                                        <span>Can I cancel my booking?</span>
                                        <i class="la la-minus"></i>
                                        <i class="la la-plus"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="faqCollapseSix" class="collapse" aria-labelledby="faqHeadingSix" data-bs-parent="#accordionExample">
                                <div class="card-body">
                                    <p>
                                        According to the Biman Bangladesh Airlines Cancellation Policy, any passenger may
                                        cancel a booked flight within the first 24 hours of purchase on any Biman Bangladesh
                                        Airlines ticket. To learn more from Biman Bangladesh Airlines Refund Policy.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-2"></div>

            </div>

        </div>
    </section> --}}


    <section class="deal padding-top-60px padding-bottom-80px about-section">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <div class="section-heading text-center">
                        <h2 class="sec__title">Similar Airlines</h2>
                    </div>
                </div>
                <div class="col-lg-2"></div>
            </div>

            <div class="row padding-top-50px">

                @foreach ($similar_airlines as $item)
                    <div class="col-lg-3 responsive-column">
                        <div class="deal-list">
                            <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                                <img class="img-fluid custom_search_top_airlines_image" src="{{ asset($item->airline_logo) }}" alt="">
                                <h5 class="title">
                                    <a href="{{ route('frontend.airline.details', $item->airline_slug) }}">{{ $item->airline_name }}</a>
                                </h5>
                                <span class="font-weight-bold font-size-18 ms-auto">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M9.13954 17.5049C8.83821 17.1844 8.83821 16.6648 9.13954 16.3443L13.2236 12.0006L9.13954 7.6569C8.83821 7.33641 8.83821 6.81679 9.13954 6.4963C9.44087 6.17581 9.92942 6.17581 10.2308 6.4963L14.8604 11.4203C15.1617 11.7408 15.1617 12.2604 14.8604 12.5809L10.2308 17.5049C9.92942 17.8254 9.44087 17.8254 9.13954 17.5049Z" fill="#9BA6B2"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M14.8604 12.5809C15.1617 12.2604 15.1617 11.7408 14.8604 11.4203L10.2308 6.4963C9.92942 6.17581 9.44087 6.17581 9.13954 6.4963C8.83821 6.81679 8.83821 7.33641 9.13954 7.6569L13.2236 12.0006L9.13954 16.3443C8.83821 16.6648 8.83821 17.1844 9.13954 17.5049C9.44087 17.8254 9.92942 17.8254 10.2308 17.5049L14.8604 12.5809ZM12.8792 12.0006L8.9625 16.1663C8.568 16.5859 8.568 17.2633 8.9625 17.6829C9.36079 18.1065 10.0095 18.1065 10.4078 17.6829L15.0374 12.7589C15.4319 12.3393 15.4319 11.6619 15.0374 11.2423L10.4078 6.31832C10.0095 5.89471 9.36079 5.89471 8.9625 6.31832C8.568 6.73791 8.568 7.41529 8.9625 7.83488L12.8792 12.0006Z" fill="#9BA6B2"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>

    </section>

@endsection
