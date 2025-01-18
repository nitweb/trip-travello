<section class="hotel-area section-bg section-padding overflow-hidden padding-right-100px padding-left-100px">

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
                            <div class="card-item mb-0">
                                <div class="card-img">
                                    <a href="{{ route('frontend.hotel.details', $item->slug) }}" class="d-block">
                                        <img src="{{ asset($item->image) }}" alt="hotel-img" />
                                    </a>
                                    {{-- <span class="badge">Bestseller</span>
                                    <div class="add-to-wishlist icon-element" data-bs-toggle="tooltip" data-placement="top" title="Bookmark">
                                        <i class="la la-heart-o"></i>
                                    </div> --}}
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
                                        <a href="{{ route('frontend.hotel.details', $item->slug) }}" class="theme-btn theme-btn-small theme-btn-transparent">See details<i class="la la-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
