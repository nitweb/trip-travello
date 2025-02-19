<section class="testimonial-area section-bg section-padding">

    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center mb-0">
                    <h2 class="sec__title">Exclusive Offers</h2>
                </div>
            </div>
        </div>


        <div class="row padding-top-50px">
            <div class="col-lg-12">
                <div class="testimonial-carousel-2 carousel-action slide">

                    @foreach ($exclusive_offers as $item)
                        <div class="custom_exclusive_offers_image">
                           <a href="{{ $item->offer_link }}"> <img src="{{ asset($item->offer_image) }}" alt=""></a>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

    </div>

</section>
