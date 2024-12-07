@extends('frontend.master')

@section('frontend_title', 'About Us | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    <section class="breadcrumb-area bread-bg-9">
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">About Us</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="breadcrumb-list text-end">
                            <ul class="list-items">
                                <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                <li>About Us</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bread-svg-box">
            <svg class="bread-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
                <polygon points="100 0 50 10 0 0 0 10 100 10"></polygon>
            </svg>
        </div>
    </section>

    {{-- ############### Start info-area ############### --}}
    <section class="info-area padding-top-100px padding-bottom-70px">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/img21.jpg') }}" alt="about-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title mb-2">Who We Are?</h3>
                            <p class="card-text">
                                Duis cursus lectus sed dui imperdiet, id pharetra nunc
                                ullamcorper donec luctus.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/img22.jpg') }}" alt="about-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title mb-2">What We Do?</h3>
                            <p class="card-text">
                                Duis cursus lectus sed dui imperdiet, id pharetra nunc
                                ullamcorper donec luctus.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 responsive-column">
                    <div class="card-item">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/img23.jpg') }}" alt="about-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title mb-2">Our Mission</h3>
                            <p class="card-text">
                                Duis cursus lectus sed dui imperdiet, id pharetra nunc
                                ullamcorper donec luctus.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ############### About Area ############### --}}
    <section class="about-area padding-bottom-90px overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="section-heading margin-bottom-40px">
                        <h2 class="sec__title">About Us</h2>
                        <h4 class="title font-size-16 line-height-26 pt-4 pb-2">
                            Since 2002, TRIZEN has been revolutionising the travel industry.
                            Metasearch for travel? No one was doing it. Until we did.
                        </h4>
                        <p class="sec__desc font-size-16 pb-3">
                            It is a long established fact that a reader will be distracted
                            by the readable content of a page when looking at its layout.
                            The point of using Lorem Ipsum is that it has a more-or-less
                            normal distribution of letters, as opposed to using 'Content
                            here, content here', making it look like readable English.
                        </p>
                        <p class="sec__desc font-size-16 pb-3">
                            Many desktop publishing packages and web page editors now use
                            Lorem Ipsum as their default model text, and a search for 'lorem
                            ipsum' will uncover many web sites still in their infancy.
                        </p>
                        <p class="sec__desc font-size-16">
                            Vivamus a mauris vel nunc tristique volutpat. Aenean eu faucibus
                            enim. Aenean blandit arcu lectus, in cursus elit porttitor non.
                            Curabitur risus eros,
                        </p>
                    </div>
                </div>
                <div class="col-lg-5 ms-auto">
                    <div class="image-box about-img-box">
                        <img src="{{ asset('/frontend/images/img24.jpg') }}" alt="about-img" class="img__item img__item-1" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ############### Our Team ############### --}}
    <section class="info-area padding-top-100px padding-bottom-60px text-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading">
                        <h2 class="sec__title">Our Dedicated Team</h2>
                    </div>
                </div>
            </div>
            <div class="row padding-top-100px">
                <div class="col-lg-4 responsive-column">
                    <div class="card-item team-card">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/team1.jpg') }}" alt="team-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">David Roberts</h3>
                            <p class="card-meta">Founder & Director</p>
                            <ul class="social-profile padding-top-20px pb-2">
                                <li>
                                    <a href="#"><i class="lab la-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 responsive-column">
                    <div class="card-item team-card">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/team2.jpg') }}" alt="team-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">Augusta Silva</h3>
                            <p class="card-meta">Chief Operating Officer</p>
                            <ul class="social-profile padding-top-20px pb-2">
                                <li>
                                    <a href="#"><i class="lab la-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 responsive-column">
                    <div class="card-item team-card">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/team3.jpg') }}" alt="team-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">Bernice Lucas</h3>
                            <p class="card-meta">Account Manager</p>
                            <ul class="social-profile padding-top-20px pb-2">
                                <li>
                                    <a href="#"><i class="lab la-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- end card-item -->
                </div>
                <div class="col-lg-4 responsive-column">
                    <div class="card-item team-card">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/team4.jpg') }}" alt="team-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">David Jackson</h3>
                            <p class="card-meta">Sales Support</p>
                            <ul class="social-profile padding-top-20px pb-2">
                                <li>
                                    <a href="#"><i class="lab la-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 responsive-column">
                    <div class="card-item team-card">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/team5.jpg') }}" alt="team-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">Kyle Martin</h3>
                            <p class="card-meta">Order Manager</p>
                            <ul class="social-profile padding-top-20px pb-2">
                                <li>
                                    <a href="#"><i class="lab la-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 responsive-column">
                    <div class="card-item team-card">
                        <div class="card-img">
                            <img src="{{ asset('/frontend/images/team6.jpg') }}" alt="team-img" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">Evan Porter</h3>
                            <p class="card-meta">Head of Design</p>
                            <ul class="social-profile padding-top-20px pb-2">
                                <li>
                                    <a href="#"><i class="lab la-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="lab la-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
