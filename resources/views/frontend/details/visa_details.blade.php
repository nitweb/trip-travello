@extends('frontend.master')

@section('frontend_title', 'Visa Details | Trip Travello')

@section('frontend_content')

    <section class="breadcrumb-area bread-bg-7 py-0"
        style="background-image:  url({{ asset('frontend/images/visa_cover.jpg') }});">
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-btn">
                            <div class="btn-box">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="car-detail-area padding-bottom-90px">

        {{-- <div class="single-content-navbar-wrap menu section-bg" id="single-content-navbar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="single-content-nav" id="single-content-nav">
                            <ul>
                                <li>
                                    <a data-scroll="description" href="#description" class="scroll-link active">Visa Details</a>
                                </li>
                                <li>
                                    <a data-scroll="faq" href="#faq" class="scroll-link">Faqs</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="single-content-box">

            <div class="container">

                <div class="row">

                    <div class="col-lg-8">

                        <div class="single-content-wrap padding-top-60px">

                            <div id="description" class="page-scroll">

                                <div class="single-content-item pb-4">
                                    <h3 class="title font-size-26">
                                        Required Documents for Singapore Visa
                                    </h3>
                                </div>

                                <div class="section-block"></div>

                                <div class="single-content-item py-4">

                                    <div class="row">

                                        <div class="col-lg-6 responsive-column">
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-16">
                                                    Country Name
                                                </h3>
                                                <span class="font-size-13">Singapore</span>
                                            </div>
                                            <div class="section-block"></div>
                                            <div class="single-feature-titles my-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Visa Type
                                                </h3>
                                                <span class="font-size-13">Tourist</span>
                                            </div>
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Maximum Stay
                                                </h3>
                                                <span class="font-size-13">30 days</span>
                                            </div>
                                        </div>


                                        <div class="col-lg-6 responsive-column">
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-16">
                                                    Processing Time
                                                </h3>
                                                <span class="font-size-13">3 days</span>
                                            </div>
                                            <div class="section-block"></div>
                                            <div class="single-feature-titles my-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Processing Fee (without airport transfer)
                                                </h3>
                                                <span class="font-size-13">৳100</span>
                                            </div>
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Processing Fee (with airport transfer)
                                                </h3>
                                                <span class="font-size-13">৳200</span>
                                            </div>
                                        </div>

                                    </div>

                                </div>


                                <div class="section-block"></div>

                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <h3 class="title font-size-20">Visa Information</h3>
                                    <p class="py-3">
                                        Per consequat adolescens ex, cu nibh commune temporibus
                                        vim, ad sumo viris eloquentiam sed. Mea appareat
                                        omittantur eloquentiam ad, nam ei quas oportere
                                        democritum. Prima causae admodum id est, ei timeam
                                        inimicus sed. Sit an meis aliquam, cetero inermis vel ut.
                                        An sit illum euismod facilisis, tamquam vulputate
                                        pertinacia eum at.
                                    </p>
                                    <p>
                                        Cum et probo menandri. Officiis consulatu pro et, ne sea
                                        sale invidunt, sed ut sint blandit efficiendi. Atomorum
                                        explicari eu qui, est enim quaerendum te. Quo harum viris
                                        id. Per ne quando dolore evertitur, pro ad cibo commune.
                                    </p>
                                </div>

                                <div class="section-block"></div>

                            </div>

                            {{-- <div id="faq" class="page-scroll">
                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <h3 class="title font-size-20">Faqs</h3>
                                    <div class="accordion accordion-item padding-top-30px" id="accordionExample2">
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingFour">
                                                <h2 class="mb-0">
                                                    <button
                                                        class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#faqCollapseFour" aria-expanded="true"
                                                        aria-controls="faqCollapseFour">
                                                        <span class="ms-3">What do I need to hire a car?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseFour" class="collapse show" aria-labelledby="faqHeadingFour"
                                                data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingFive">
                                                <h2 class="mb-0">
                                                    <button
                                                        class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#faqCollapseFive" aria-expanded="false"
                                                        aria-controls="faqCollapseFive">
                                                        <span class="ms-3">How old do I have to be to rent a car?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseFive" class="collapse" aria-labelledby="faqHeadingFive"
                                                data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingSix">
                                                <h2 class="mb-0">
                                                    <button
                                                        class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#faqCollapseSix" aria-expanded="false"
                                                        aria-controls="faqCollapseSix">
                                                        <span class="ms-3">Can I book a hire car for someone else?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseSix" class="collapse" aria-labelledby="faqHeadingSix"
                                                data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                        <div class="card">
                                            <div class="card-header" id="faqHeadingSeven">
                                                <h2 class="mb-0">
                                                    <button
                                                        class="btn btn-link d-flex align-items-center justify-content-end flex-row-reverse font-size-16"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#faqCollapseSeven" aria-expanded="false"
                                                        aria-controls="faqCollapseSeven">
                                                        <span class="ms-3">How do I find the cheapest car hire
                                                            deal?</span>
                                                        <i class="la la-minus"></i>
                                                        <i class="la la-plus"></i>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="faqCollapseSeven" class="collapse" aria-labelledby="faqHeadingSeven"
                                                data-bs-parent="#accordionExample2">
                                                <div class="card-body d-flex">
                                                    <p>
                                                        Mea appareat omittantur eloquentiam ad, nam ei
                                                        quas oportere democritum. Prima causae admodum id
                                                        est, ei timeam inimicus sed. Sit an meis aliquam,
                                                        cetero inermis vel ut. An sit illum euismod
                                                        facilisis Nullam id dolor id nibh ultricies
                                                        vehicula ut id elit.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div> --}}

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="sidebar single-content-sidebar mb-0">

                            <div class="sidebar-widget single-content-widget">
                                <h3 class="title stroke-shape">Request Visa Assistance</h3>
                                <p class="font-size-14 line-height-24">
                                    Pleases share your contact information. Our team will get in touch with you shortly.
                                </p>
                                <div class="enquiry-forum mt-3">
                                    <div class="form-box">
                                        <div class="form-content">
                                            <div class="contact-form-action">
                                                <form method="post">
                                                    <div class="input-box">
                                                        <label class="label-text">Name</label>
                                                        <div class="form-group">
                                                            <span class="la la-user form-icon"></span>
                                                            <input class="form-control" type="text" name="text"
                                                                placeholder="Enter your name" />
                                                        </div>
                                                    </div>
                                                    <div class="input-box">
                                                        <label class="label-text">Phone Number</label>
                                                        <div class="form-group">
                                                            <span class="la la-phone form-icon"></span>
                                                            <input class="form-control" type="text" name="text"
                                                                placeholder="Enter your phone number" />
                                                        </div>
                                                    </div>
                                                    <div class="input-box">
                                                        <label class="label-text">Email</label>
                                                        <div class="form-group">
                                                            <span class="la la-envelope-o form-icon"></span>
                                                            <input class="form-control" type="email" name="email"
                                                                placeholder="Enter your email" />
                                                        </div>
                                                    </div>
                                                    <div class="btn-box">
                                                        <button type="button" class="theme-btn w-100 text-center">
                                                            Submit
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sidebar-widget single-content-widget">
                                <h3 class="title stroke-shape">Get a Question?</h3>
                                <p class="font-size-14 line-height-24">
                                    You can visit our Experience Center for a free Visa consultation with our travel experts
                                    and get started on your application.
                                </p>
                                <div class="sidebar-list pt-3">
                                    <ul class="list-items">
                                        <li>
                                            <i class="la la-map-marker icon-element me-2"></i>
                                            <a href="#">Level 1, 131-135 Queen Street, Melbourne VIC 3000</a>
                                        </li>
                                        <li>
                                            <i class="la la-phone icon-element me-2"></i>
                                            <a href="#">+ 61 23 8093 3400</a>
                                        </li>
                                        <li>
                                            <i class="la la-envelope icon-element me-2"></i>
                                            <a href="mailto:info@trizen.com">info@trizen.com</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
