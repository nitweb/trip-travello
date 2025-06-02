<section class="hotel-area section-padding overflow-hidden padding-right-100px padding-left-100px section-bg">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center">
                    <h2 class="sec__title line-height-55">
                        Most Popular Destinations
                    </h2>
                    {{-- <p class="sec__desc pt-3">
                        Expand your travel horizons with new facets! Explore the world by choosing your ideal travel
                        destinations in Dhaka, Chittagong, Sylhet, and more with Trip Travello.
                    </p> --}}
                </div>
            </div>
        </div>

        <div class="row padding-top-50px">
            <div class="col-lg-12">
                <div class="hotel-card-wrap">
                    <div class="hotel-card-carousel carousel-action">
                        @foreach ($hotelsByCity as $city)
                            <div class="card-item mb-0">
                                <div class="card-img">
                                    <a href="{{ route('frontend.hotels.available', ['city' => $city->city]) }}" class="d-block">
                                        <img src="{{ $city->hotel_image ? asset($city->hotel_image) : asset('/frontend/images/placeholder_city_image.jpg') }}" alt="{{ $city->city }}" />
                                    </a>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-title">
                                        <a href="{{ route('frontend.hotels.available', ['city' => $city->city]) }}">{{ $city->city }}</a>
                                    </h3>
                                    <p class="card-meta">{{ $city->hotel_count }} Hotels Available</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('.hotel-card-carousel').slick({
            dots: true,
            arrows: true,
            infinite: true,
            speed: 800,
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                    }
                }
            ]
        });
    });
</script>




















{{-- <section class="deal padding-top-60px padding-bottom-80px">
    <div class="container">

        <div class="row align-items-center">
            <div class="col-lg-2"></div>
            <div class="col-lg-8">
                <div class="section-heading text-center">
                    <h2 class="sec__title">Most Popular Destinations</h2>
                    <p class="sec__desc pt-3">
                        Expand your travel horizons with new facets! Explore the world by choosing your ideal travel
                        destinations in Dhaka, Chittagong, Sylhet, and more with Trip Travello.
                    </p>
                </div>
            </div>
            <div class="col-lg-2"></div>
        </div>

        <div class="slider-container">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    @foreach ($hotelsByCity as $city)
                        <div class="swiper-slide">
                            <a href="{{ route('frontend.hotels.available', ['city' => $city->city]) }}">
                                <img src="{{ $city->hotel_image ? asset($city->hotel_image) : asset('/frontend/images/placeholder_city_image.jpg') }}" alt="{{ $city->city }}" class="img-fluid">
                                <div class="slide-info text-center">
                                    <h3>{{ $city->city }}</h3>
                                    <p>{{ $city->hotel_count }} Hotels Available</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>

    </div>

</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper('.swiper-container', {
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            slidesPerView: 1,
            spaceBetween: 20,
            centeredSlides: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            breakpoints: {
                640: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                },
            },
        });
    });
</script> --}}
