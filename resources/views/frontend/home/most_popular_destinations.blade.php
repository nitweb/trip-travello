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
                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <a href="{{ route('frontend.explore.bangladesh') }}">
                            <img src="{{ asset('/frontend/images/most_popular_destinations_01.jpg') }}" alt="Dhaka">
                            <div class="slide-info">
                                <h3>Dhaka</h3>
                                <p>4,351 Hotels Available</p>
                            </div>
                        </a>
                    </div>
                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <a href="{{ route('frontend.explore.bangladesh') }}">
                            <img src="{{ asset('/frontend/images/most_popular_destinations_02.jpg') }}" alt="Bangkok">
                            <div class="slide-info">
                                <h3>Chittagong</h3>
                                <p>4,351 Hotels Available</p>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="{{ route('frontend.explore.bangladesh') }}">
                            <img src="{{ asset('/frontend/images/most_popular_destinations_03.jpg') }}" alt="Bangkok">
                            <div class="slide-info">
                                <h3>Sylhet</h3>
                                <p>4,351 Hotels Available</p>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="{{ route('frontend.explore.bangladesh') }}">
                            <img src="{{ asset('/frontend/images/most_popular_destinations_04.jpg') }}" alt="Bangkok">
                            <div class="slide-info">
                                <h3>Gazipur</h3>
                                <p>4,351 Hotels Available</p>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="{{ route('frontend.explore.bangladesh') }}">
                            <img src="{{ asset('/frontend/images/most_popular_destinations_05.jpg') }}" alt="Bangkok">
                            <div class="slide-info">
                                <h3>Rajshahi</h3>
                                <p>4,351 Hotels Available</p>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="{{ route('frontend.explore.bangladesh') }}">
                            <img src="{{ asset('/frontend/images/most_popular_destinations_06.jpg') }}" alt="Bangkok">
                            <div class="slide-info">
                                <h3>Barisal</h3>
                                <p>4,351 Hotels Available</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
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
            slidesPerView: 3,
            spaceBetween: 30,
            centeredSlides: true,
            autoplay: {
                delay: 5000,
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
                    slidesPerView: 4
                },
            },
        });
    });
</script>
