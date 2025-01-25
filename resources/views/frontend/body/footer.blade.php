<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<section class="footer-area section-bg padding-top-100px padding-bottom-30px">

    <div class="container">
        <div class="row">

            <div class="col-lg-3 responsive-column">
                <div class="footer-item">
                    <div class="footer-logo">
                        <a href="{{ route('frontend.index') }}" class="foot__logo"><img src="{{ asset('/frontend/images/logo.png') }}" width="150" alt="logo" /></a>
                    </div>
                    {{-- <p class="footer__desc">
                        Morbi convallis bibendum urna ut viverra. Maecenas consequat
                    </p> --}}
                    <ul class="list-items pt-3">
                        <li><i class="fa-solid fa-location-dot"></i> 586/3 (Ground Floor), Shatabdi Haque Tower,Bagum Rokeya Sharani, Shewarapara ,Dhaka1216. <br> (Beside Metrorail No. 318 Pillar)</li>
                        <li><i class="fa-solid fa-phone-volume"></i> <a href="tel:+8801731955666">01731-955666</a></li>
                        <li><i class="fa-solid fa-envelope"></i> <a href="mailto:info@triptravello.com">info@triptravello.com</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 responsive-column">
                <div class="footer-item">
                    <h4 class="title curve-shape pb-3 margin-bottom-20px" data-text="curvs">
                        Company
                    </h4>
                    <ul class="list-items list--items">
                        <li><a href="{{ route('frontend.about.us') }}">About Us</a></li>
                        <li><a href="{{ route('frontend.about.us') }}">Our Team</a></li>
                        <li><a href="{{ route('frontend.flight') }}">Flight</a></li>
                        <li><a href="{{ route('frontend.hotel') }}">Hotel</a></li>
                        <li><a href="{{ route('frontend.visa') }}">Visa</a></li>
                        <li><a href="{{ route('frontend.contact.us') }}">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 responsive-column">
                <div class="footer-item">
                    <h4 class="title curve-shape pb-3 margin-bottom-20px" data-text="curvs">
                        Other Links
                    </h4>
                    <ul class="list-items list--items">
                        <li><a href="{{ route('frontend.about.us') }}">Our Mission</a></li>
                        <li><a href="{{ route('frontend.visa') }}">Tourist Visa</a></li>
                        <li><a href="{{ route('frontend.visa') }}">Student Visa</a></li>
                        <li><a href="{{ route('frontend.visa') }}">Work Permit Visa</a></li>
                        <li><a href="{{ route('frontend.visa') }}">Medical Visa</a></li>
                        <li><a href="{{ route('frontend.user.register') }}">Create an Account</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 responsive-column">
                <div class="footer-item">
                    <h4 class="title curve-shape pb-3 margin-bottom-20px" data-text="curvs">
                        Subscribe now
                    </h4>
                    <p class="footer__desc pb-3">
                        Subscribe for latest updates & promotions
                    </p>
                    <div class="contact-form-action">
                        <form action="#">
                            <div class="input-box">
                                <label class="label-text">Enter email address</label>
                                <div class="form-group mb-0">
                                    <span class="la la-envelope form-icon"></span>
                                    <input class="form-control" type="email" name="email" placeholder="Email address" />
                                    <button class="theme-btn theme-btn-small submit-btn" type="submit">
                                        Go
                                    </button>
                                    <span class="font-size-14 pt-1"><i class="la la-lock me-1"></i>Your information is safe
                                        with us.</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <div class="row align-items-center">

            <div class="col-lg-8">
                <div class="term-box footer-item">
                    <ul class="list-items list--items d-flex align-items-center">
                        <li><a>Terms & Conditions</a></li>
                        <li><a>Privacy Policy</a></li>
                        <li><a>Help Center</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="footer-social-box text-end">
                    <ul class="social-profile">
                        <li>
                            <a href="https://www.facebook.com/triptravello1/" target="_blank"><i class="lab la-facebook-f"></i></a>
                        </li>
                        <li>
                            <a><i class="lab la-twitter"></i></a>
                        </li>
                        <li>
                            <a><i class="lab la-instagram"></i></a>
                        </li>
                        <li>
                            <a><i class="lab la-linkedin-in"></i></a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <div class="section-block mt-4"></div>

    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <div class="copy-right padding-top-30px">
                    <p class="copy__desc">
                        &copy; Copyright Trip Travello <span id="get-year"></span> . Developed with
                        <span class="la la-heart"></span> by
                        <a href="https://nebulaitbd.com/" target="_blank">Nebula IT</a>
                    </p>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="copy-right-content d-flex align-items-center justify-content-end padding-top-30px">
                    <h3 class="title font-size-15 pe-2">We Accept</h3>
                    <img src="{{ asset('/frontend/images/payment-img.png') }}" alt="" />
                </div>
            </div>

        </div>
    </div>

</section>
