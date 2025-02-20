<style>
    .custom_hotel_card {
        display: flex;
        flex-direction: column;
        height: 100%;
        flex: 1 1 calc(25% - 20px);
        /* Adjust width based on columns */
        min-height: 100%;
    }

    .custom_hotel_body {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .custom_hotel_img img {
        width: 100%;
        height: 200px;
        /* Fixed height for images */
        object-fit: cover;
    }

    .custom_hotel_title,
    .custom_hotel_meta,
    .custom_hotel_rating,
    .custom_hotel_price {
        flex-grow: 1;
        /* Ensures elements grow equally */
    }
</style>

<section class="hotel-area section-padding overflow-hidden padding-right-100px padding-left-100px">

    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center">
                    <h2 class="sec__title line-height-55">
                        Most Popular Hotel <br />
                        Destinations
                    </h2>
                </div>
            </div>
        </div>

        <div class="row padding-top-50px">

            <div class="col-lg-12">

                <div class="hotel-card-wrap">

                    <div class="hotel-card-carousel carousel-action">

                        @foreach ($hotel as $item)
                            @php
                                $availableRooms = $item->rooms->where('is_available', true);
                                $minPrice = $availableRooms->min('price_per_night');
                            @endphp

                            @if ($item->status == 'active' && $availableRooms->count() > 0)
                                <div class="card-item custom_hotel_card" style="height: 450px;">
                                    <div class="card-img custom_hotel_img">
                                        <a href="{{ route('frontend.hotel.details', $item->slug) }}" class="d-block">
                                            <img src="{{ asset($item->image) }}" alt="hotel-img" />
                                        </a>
                                    </div>
                                    <div class="card-body custom_hotel_body">
                                        <h3 class="card-title custom_hotel_title">
                                            <a href="{{ route('frontend.hotel.details', $item->slug) }}">{{ $item->name }}</a>
                                        </h3>
                                        <p class="card-meta custom_hotel_meta">{{ $item->address }}</p>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="card-rating custom_hotel_rating">
                                                <span class="badge text-white">{{ $item->stars }}</span>
                                                <span class="review__text">Stars</span>
                                            </div>
                                            @if ($item->discount_price)
                                                <div>
                                                    <div class="card-rating custom_hotel_rating">
                                                        <span class="badge">{{ $item->discount_price }}% discount</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-price custom_hotel_price d-flex align-items-center justify-content-between">
                                            <p>
                                                <span class="price__from">Starts from</span>
                                                @if ($item->discount_price)
                                                    <span class="price__num">৳ {{ $minPrice - ($minPrice * $item->discount_price) / 100 }}</span>
                                                    <span class="before-price">৳ {{ $minPrice }}</span>
                                                @else
                                                    <span class="price__num">৳ {{ $minPrice }}</span>
                                                @endif
                                                /per night
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        let maxHeight = 0;
        document.querySelectorAll('.custom_hotel_card').forEach(card => {
            maxHeight = Math.max(maxHeight, card.offsetHeight);
        });
        document.querySelectorAll('.custom_hotel_card').forEach(card => {
            card.style.height = maxHeight + "px";
        });
    });
</script>
