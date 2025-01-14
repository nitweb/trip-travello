<section class="deal padding-top-60px padding-bottom-80px">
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
            slidesPerView: 3,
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
</script>
