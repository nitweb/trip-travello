<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<section class="footer-area section-bg padding-top-100px padding-bottom-30px">

    <div class="container">
        <div class="row">

            <div class="col-lg-3 responsive-column">
                <div class="footer-item">
                    <div class="footer-logo">
                        <a href="{{ route('frontend.index') }}" class="foot__logo"><img src="{{ asset(siteSetting()->footer_logo) }}" width="150" alt="Footer Logo" /></a>
                    </div>
                    <div class="footer__desc mt-3" style="text-align: justify;">
                        {{ siteSetting()->footer_text }}
                    </div>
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
                        Contact Information
                    </h4>
                    <ul class="list-items">
                        <li><i class="fa-solid fa-location-dot"></i> {{ siteSetting()->site_address }}</li>
                        <li><i class="fa-solid fa-phone-volume"></i> <a href="tel:{{ siteSetting()->site_phone }}">{{ siteSetting()->site_phone }}</a></li>
                        @if (!empty(siteSetting()->site_phone_alter))
                            <li><i class="fa-solid fa-phone-volume"></i> <a href="tel:{{ siteSetting()->site_phone_alter }}">{{ siteSetting()->site_phone_alter }}</a></li>
                        @endif
                        <li><i class="fa-solid fa-envelope"></i> <a href="mailto:{{ siteSetting()->site_email }}">{{ siteSetting()->site_email }}</a></li>
                    </ul>
                </div>
            </div>

        </div>

        <div class="row align-items-center">

            <div class="col-lg-8">
                <div class="term-box footer-item">
                    <ul class="list-items list--items d-flex align-items-center">
                        <li><a href="{{ route('frontend.terms.conditions') }}">Terms & Conditions</a></li>
                        <li><a href="{{ route('frontend.privacy.policy') }}">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="footer-social-box text-end">
                    <ul class="social-profile">
                        <li>
                            <a href="{{ siteSetting()->facebook }}" target="_blank;"><i class="fa-brands fa-facebook-f"></i></a>
                        </li>
                        <li>
                            <a href="{{ siteSetting()->youtube }}" target="_blank;"><i class="fa-brands fa-youtube"></i></a>
                        </li>
                        <li>
                            <a href="{{ siteSetting()->linkedin }}" target="_blank;"><i class="fa-brands fa-tiktok"></i></a>
                        </li>
                        <li>
                            <a href="{{ siteSetting()->instagram }}" target="_blank;"><i class="fa-brands fa-instagram"></i></a>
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
                        <a href="https://web.nebulaitbd.com/" target="_blank">Nebula IT</a>.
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
