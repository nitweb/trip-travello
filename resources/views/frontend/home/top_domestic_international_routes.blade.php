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
    padding-left: 60px; /* Add spacing to avoid overlapping the image */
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

</style>

<section class="deal padding-top-60px padding-bottom-80px">

    <div class="container">

        <div class="row align-items-center">
            <div class="col-lg-2"></div>
            <div class="col-lg-8">
                <div class="section-heading text-center">
                    <h2 class="sec__title">Top Domestic & International Routes</h2>
                    <p class="sec__desc pt-3">
                        Make your next trip unforgettable with ShareTrip! From business class to economy class flights on international trips or domestic ones, choose from hundreds of airlines
                    </p>
                </div>
            </div>
            <div class="col-lg-2"></div>
        </div>

        <div class="row padding-top-50px">
            <div class="col-lg-12">
                <div class="flight-filter-tab text-center">
                    <div class="section-tab section-tab-3">
                        <ul class="nav nav-tabs justify-content-center" id="myTab4" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link active" id="domestic-tab" data-bs-toggle="tab" href="#domestic" role="tab" aria-controls="domestic" aria-selected="false">
                                    Domestic
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="international-tab" data-bs-toggle="tab" href="#international" role="tab" aria-controls="international" aria-selected="false">
                                    International
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>


                <div class="popular-round-trip-wrap padding-top-40px">
                    <div class="tab-content" id="myTabContent4">

                        <div class="tab-pane fade show active" id="domestic" role="tabpanel" aria-labelledby="domestic-tab">
                            <div class="row">

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img2.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Cox's Bazar</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳740</span>
                                            </div>
                                            <a href="{{ route('frontend.flight.details') }}" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img3.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Jashore</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳140</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img4.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Chattogram</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳340</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="tab-pane fade" id="international" role="tabpanel" aria-labelledby="international-tab">
                            <div class="row">

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img2.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Agartala</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳740</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img3.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Hyderabad</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳140</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img4.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Madinah</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳340</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img5.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Colombo</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳740</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img6.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Neryungri</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳140</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 responsive-column">
                                    <div class="deal-card">
                                        <div class="image-container">
                                            <img src="{{ asset('/frontend/images/airline-img7.png') }}" alt="air-line-img"
                                                class="airline-logo" />
                                        </div>
                                        <div class="deal-title d-flex justify-content-between align-items-start mt-1 mb-4">
                                            <div class="route-info">
                                                <h3 class="deal__title">
                                                    <span class="airport-code">Dhaka</span>
                                                    <i class="la la-exchange mx-2"></i>
                                                    <span class="airport-code">Bangkok</span>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="deal-action-box d-flex justify-content-between align-items-center">
                                            <div class="price-box">
                                                <span class="price__from me-1">From</span><span class="price__num">৳340</span>
                                            </div>
                                            <a href="#!" class="btn-text">See details<i class="la la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
