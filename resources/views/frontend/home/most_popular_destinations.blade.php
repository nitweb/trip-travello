<section class="deal padding-top-60px padding-bottom-80px">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2"></div>
            <div class="col-lg-8">
                <div class="section-heading text-center">
                    <h2 class="sec__title">Most Popular Destinations</h2>
                    <p class="sec__desc pt-3">
                        Expand your travel horizons with new facets! Explore the world by choosing your ideal travel destinations in Asia, Europe, America, Australia, and more with ShareTrip.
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
                        <img src="{{ asset('/frontend/images/most_popular_destinations_01.jpeg') }}" alt="Kathmandu">
                        <div class="slide-info">
                            <h3>Kathmandu</h3>
                            <p>1,152 Hotels Available</p>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <img src="{{ asset('/frontend/images/most_popular_destinations_01.jpeg') }}" alt="Bangkok">
                        <div class="slide-info">
                            <h3>Bangkok</h3>
                            <p>4,351 Hotels Available</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('/frontend/images/most_popular_destinations_01.jpeg') }}" alt="Bangkok">
                        <div class="slide-info">
                            <h3>Bangkok</h3>
                            <p>4,351 Hotels Available</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('/frontend/images/most_popular_destinations_01.jpeg') }}" alt="Bangkok">
                        <div class="slide-info">
                            <h3>Bangkok</h3>
                            <p>4,351 Hotels Available</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('/frontend/images/most_popular_destinations_01.jpeg') }}" alt="Bangkok">
                        <div class="slide-info">
                            <h3>Bangkok</h3>
                            <p>4,351 Hotels Available</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('/frontend/images/most_popular_destinations_01.jpeg') }}" alt="Bangkok">
                        <div class="slide-info">
                            <h3>Bangkok</h3>
                            <p>4,351 Hotels Available</p>
                        </div>
                    </div>
                    <!-- Add more slides -->
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination"></div>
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
