<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="TechyDevs" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>@yield('frontend_title')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('/favicon.svg') }}" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&amp;display=swap" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Murecho:wght@100..900&display=swap" rel="stylesheet">

    <!-- Template CSS Files -->
    <link rel="stylesheet" href="{{ asset('/frontend/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/line-awesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/jquery.fancybox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/daterangepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/animated-headline.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('/frontend/css/flag-icon.min.css') }}" />
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link href=" https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.min.css " rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/frontend/css/style.css') }}" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Parsley CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/parsleyjs/src/parsley.css">
    <!-- Parsley JS -->
    <script src="https://cdn.jsdelivr.net/npm/parsleyjs/dist/parsley.min.js"></script>
    <!-- Crisp Chat: own launcher shows instantly, Crisp loads in background -->
    <link rel="preconnect" href="https://client.crisp.chat" crossorigin>
    <link rel="preload" href="https://client.crisp.chat/l.js" as="script">
    <script>
        window.$crisp = [];
        window.CRISP_WEBSITE_ID = "e6eff259-18f7-4f6a-8894-436ebb272d42";
        // Hide Crisp default launcher; our button is used instead
        $crisp.push(["do", "chat:hide"]);
        $crisp.push(["on", "chat:opened", function() {
            var b = document.getElementById('tt-chat-btn');
            if (b) { b.classList.remove('is-loading'); b.style.display = 'none'; }
        }]);
        $crisp.push(["on", "chat:closed", function() {
            $crisp.push(["do", "chat:hide"]);
            var b = document.getElementById('tt-chat-btn');
            if (b) b.style.display = '';
        }]);
        $crisp.push(["on", "session:loaded", function() {
            var b = document.getElementById('tt-chat-btn');
            if (b) b.classList.remove('is-loading');
        }]);
        function ttOpenChat() {
            var b = document.getElementById('tt-chat-btn');
            if (b && !window.$crisp.is) b.classList.add('is-loading');
            $crisp.push(["do", "chat:show"]);
            $crisp.push(["do", "chat:open"]);
        }
    </script>
    <script src="https://client.crisp.chat/l.js" async></script>
    <style>
        #tt-chat-btn {
            position: fixed;
            right: 24px;
            bottom: 80px;
            z-index: 2147483000;
            width: 54px;
            height: 54px;
            border: 0;
            border-radius: 50%;
            background: #1972f5;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .25);
            cursor: pointer;
            transition: transform .2s;
        }
        #tt-chat-btn:hover { transform: scale(1.06); }
        #tt-chat-btn svg { width: 26px; height: 26px; }
        #tt-chat-btn.is-loading svg { animation: ttChatPulse 1s infinite; }
        @keyframes ttChatPulse { 50% { opacity: .4; } }
        @media (max-width: 575px) {
            #tt-chat-btn { right: 15px; bottom: 70px; width: 50px; height: 50px; }
        }
    </style>
</head>

<body>

    {{-- Instant chat launcher (opens Crisp) --}}
    <button type="button" id="tt-chat-btn" onclick="ttOpenChat()" aria-label="Chat with us">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-6l-2 3-2-3H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/></svg>
    </button>

    {{-- ############### PRELOADER ############### --}}
    @include('frontend.body.preload')
    {{-- ############### End: PRELOADER ############### --}}

    {{-- ############### HEADER SECTION ############### --}}
    @include('frontend.body.header')
    {{-- ############### End: HEADER SECTION ############### --}}

    {{-- ############### INDEX SECTION ############### --}}
    @yield('frontend_content')
    {{-- ############### End: INDEX SECTION ############### --}}

    {{-- ############### FOOTER SECTION ############### --}}
    @include('frontend.body.footer')
    {{-- ############### End: FOOTER SECTION ############### --}}

    <!-- start back-to-top -->
    <button type="button" id="tt-back-to-top" aria-label="Back to top" title="Back to top">
        <svg class="tt-btt-ring" viewBox="0 0 48 48" aria-hidden="true">
            <circle class="tt-btt-track" cx="24" cy="24" r="21" />
            <circle class="tt-btt-progress" cx="24" cy="24" r="21" />
        </svg>
        <i class="la la-angle-up"></i>
    </button>
    <!-- end back-to-top -->

    {{-- ############### Sing Up ############### --}}
    <div class="modal-popup">
        <div class="modal fade" id="signupPopupForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title title" id="exampleModalLongTitle">
                                Sign Up
                            </h5>
                            <p class="font-size-14">Hello! Welcome Create a New Account</p>
                        </div>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="la la-close"></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="contact-form-action">

                            <form method="post" action="{{ route('user.registration.store') }}" class="row g-3 userRegistrationForm">

                                @csrf

                                <div class="col-md-6">
                                    <div class="input-box">
                                        <label class="label-text">Full Name</label>
                                        <div class="form-group">
                                            <span class="la la-user form-icon"></span>
                                            <input class="form-control" type="text" name="name" placeholder="Type your full name" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-box">
                                        <label class="label-text">Email Address</label>
                                        <div class="form-group">
                                            <span class="la la-envelope form-icon"></span>
                                            <input class="form-control" type="email" name="email" placeholder="Type your email" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-box">
                                        <label class="label-text">Phone Number</label>
                                        <div class="form-group">
                                            <span class="la la-user form-icon"></span>
                                            <input class="form-control" type="text" name="phone" placeholder="Type your phone number" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-box">
                                        <label class="label-text">Address</label>
                                        <div class="form-group">
                                            <span class="la la-map-marked form-icon"></span>
                                            <input class="form-control" type="text" name="address" placeholder="Type your address" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-box">
                                        <label class="label-text">Password</label>
                                        <div class="form-group">
                                            <span class="la la-lock form-icon"></span>
                                            <input class="form-control" type="password" name="password" placeholder="Type password" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-box">
                                        <label class="label-text">Repeat Password</label>
                                        <div class="form-group">
                                            <span class="la la-lock form-icon"></span>
                                            <input class="form-control" type="password" name="password_confirmation" placeholder="Type password again" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="btn-box pt-3 pb-4">
                                        <button type="submit" class="theme-btn w-100">
                                            Register Account
                                        </button>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ############### End: Sing Up ############### --}}

    {{-- ############### Login ############### --}}
    <div class="modal-popup">
        <div class="modal fade" id="loginPopupForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title title" id="exampleModalLongTitle2">
                                Login
                            </h5>
                            <p class="font-size-14">Hello! Welcome to your account</p>
                        </div>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="la la-close"></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="contact-form-action">

                            <form method="post" action="{{ route('hotel.booking.login') }}" class="row g-3 userLoginForm" data-parsley-validate>
                                @csrf

                                <div class="col-md-12">
                                    <div class="input-box">
                                        <label class="label-text">Phone</label>
                                        <div class="form-group">
                                            <span class="la la-phone form-icon"></span>
                                            <input class="form-control" type="text" name="phone" placeholder="Type your phone number" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="input-box">
                                        <label class="label-text">Password</label>
                                        <div class="form-group mb-2">
                                            <span class="la la-lock form-icon"></span>
                                            <input class="form-control" type="password" name="password" placeholder="Type your password" required />
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="custom-checkbox mb-0">
                                                <input type="checkbox" class="form-check-input" id="rememberchb" />
                                                <label for="rememberchb">Remember me</label>
                                            </div>
                                            <p class="forgot-password">
                                                <a href="recover.html">Forgot Password?</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="btn-box pt-3 pb-4">
                                        <button type="submit" class="theme-btn w-100">
                                            Login Account
                                        </button>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ############### End: Login ############### --}}

    <!-- Template JS Files -->
    <script src="{{ asset('/frontend/js/jquery-3.7.1.min.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ asset('/frontend/js/acmeticker.min.js') }}"></script>
    <script src="{{ asset('/frontend/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('/frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/frontend/js/select2.min.js') }}"></script>
    <script src="{{ asset('/frontend/js/moment.min.js') }}"></script>
    <script src="{{ asset('/frontend/js/daterangepicker.js') }}"></script>
    <script src="{{ asset('/frontend/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/frontend/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('/frontend/js/jquery.countTo.min.js') }}"></script>
    <script src="{{ asset('/frontend/js/animated-headline.js') }}"></script>
    <script src="{{ asset('/frontend/js/jquery.ripples-min.js') }}"></script>
    <script src="{{ asset('/frontend/js/quantity-input.js') }}"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.all.min.js "></script>
    <script src="{{ asset('/frontend/js/main.js') }}"></script>

    <script src="{{ asset('/frontend/js/customs/custom_sweet_alert.js') }}"></script>

    <script src="{{ asset('/frontend/js/customs/tour_package_gallery.js') }}"></script>

    <!--Start of Tawk.to Script-->
    {{-- <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/678b688c3a8427326070f461/1ihs90pd2';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script> --}}
    <!--End of Tawk.to Script-->


    @php
        $popup_image = App\Models\PopUpImage::first();
    @endphp

    <script type="text/javascript">
        $(document).ready(function() {
            if (!sessionStorage.getItem('popState')) {
                $('#imagePopup').modal('show');
                sessionStorage.setItem('popState', 'shown');
            }
        });
    </script>

    <style>
        .modal-lg,
        .modal-xl {
            --bs-modal-width: 1180px;
        }

        .custom_popup_image_content {
            height: 93vh;
            z-index: 999999;
        }

        .custom_popup_image_cross {
            position: absolute;
            top: 0px;
            right: -30px;
            border: 1px solid #000;
            font-size: 15px;
            padding: 5px;
        }

        .custom_popup_image_cross.btn-close {
            background: #fff var(--bs-btn-close-bg) center/1em auto no-repeat !important;
        }

        @media (max-width: 768px) {
            .custom_popup_image_content {
                height: auto;
            }

            .custom_popup_image_cross {
                top: -30px;
                right: 0px;
            }
        }
    </style>

    <!-- Image Popup Modal -->
    <div class="modal fade" id="imagePopup" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content custom_popup_image_content">
                <div class="modal-body position-relative" style="height: 100%;">
                    <button type="button" class="btn-close close custom_popup_image_cross" data-bs-dismiss="modal" aria-label="Close">
                        {{-- <span aria-hidden="true" class="la la-close"></span> --}}
                    </button>
                    <img src="{{ asset($popup_image->popup_image) }}" class="img-fluid w-100 h-100" alt="Popup Image">
                </div>
            </div>
        </div>
    </div>

    {{-- News Ticker --}}
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('.my-news-ticker').AcmeTicker({
                type: 'marquee',
                /*horizontal/horizontal/Marquee/type*/
                direction: 'left',
                /*up/down/left/right*/
                speed: 0.05,
                /*true/false/number*/
                /*For vertical/horizontal 600*/
                /*For marquee 0.05*/
                /*For typewriter 50*/
                controls: {
                    toggle: $('.acme-news-ticker-pause'),
                    /*Can be used for horizontal/horizontal/typewriter*/
                    /*not work for marquee*/
                }
            });
        })
    </script>

    <style>
        /* Search form card (Flight / Hotel / Visa) */
        .search-form-area {
            position: relative;
            z-index: 2;
        }

        .search-form-area .search-fields-container {
            background: #fff;
            border: 1px solid #eef0f4;
            border-top: 3px solid #d91213;
            border-radius: 12px;
            padding: 20px 24px 12px;
            margin-top: -45px;
            box-shadow: 0 15px 45px rgba(13, 35, 62, 0.12);
        }

        .search-fields-container.compact-search .label-text,
        .search-form-area .search-fields-container .label-text {
            font-size: 13px;
            font-weight: 600;
            color: #0d233e;
            margin-bottom: 4px;
        }

        .search-fields-container.compact-search .input-box,
        .search-form-area .search-fields-container .input-box {
            margin-bottom: 12px;
        }

        .search-fields-container.compact-search .form-control,
        .search-form-area .search-fields-container .form-control,
        .search-fields-container.compact-search .select-contain-select,
        .search-form-area .search-fields-container .select-contain-select {
            height: 42px;
            min-height: 42px;
            line-height: normal;
            padding-top: 0;
            padding-bottom: 0;
            font-size: 14px;
            border-radius: 6px;
        }

        .search-fields-container.compact-search .contact-form-action .form-group .form-icon,
        .search-form-area .search-fields-container .contact-form-action .form-group .form-icon {
            top: 12px;
            left: 14px;
            font-size: 16px;
            line-height: 18px;
        }

        .search-fields-container.compact-search .select-contain .dropdown-toggle,
        .search-form-area .search-fields-container .select-contain .dropdown-toggle {
            height: 42px;
            padding: 0 36px 0 16px;
            display: flex;
            align-items: center;
            border-radius: 6px;
        }

        .search-fields-container.compact-search .select-contain .dropdown-toggle::after,
        .search-form-area .search-fields-container .select-contain .dropdown-toggle::after {
            top: 50%;
            transform: translateY(-50%);
            right: 14px;
        }

        .search-fields-container.compact-search .select-contain,
        .search-form-area .search-fields-container .select-contain {
            height: 42px;
        }

        .search-fields-container.compact-search .theme-btn,
        .search-form-area .search-fields-container .theme-btn {
            height: 42px;
            line-height: 42px;
            padding: 0 26px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            box-shadow: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Select2 dropdowns: same height as inputs */
        .search-fields-container.compact-search .select2-container-wrapper .select2-container--default,
        .search-form-area .search-fields-container .select2-container-wrapper .select2-container--default,
        .search-fields-container.compact-search .select2-container--default,
        .search-form-area .search-fields-container .select2-container--default {
            height: 42px !important;
        }

        .search-fields-container.compact-search .select2-container-wrapper .select2-container--default .selection .select2-selection--single,
        .search-form-area .search-fields-container .select2-container-wrapper .select2-container--default .selection .select2-selection--single,
        .search-fields-container.compact-search .select2-container--default .selection .select2-selection--single,
        .search-form-area .search-fields-container .select2-container--default .selection .select2-selection--single {
            height: 42px !important;
            padding: 0 14px !important;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        .search-fields-container.compact-search .select2-container--default .select2-selection--single .select2-selection__rendered,
        .search-form-area .search-fields-container .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            padding: 0;
            font-size: 14px;
        }

        .search-fields-container.compact-search .select2-container--default .select2-selection--single .select2-selection__arrow,
        .search-form-area .search-fields-container .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            top: 0;
            right: 10px;
        }

        @media (max-width: 767px) {
            .search-form-area .search-fields-container {
                padding: 20px 16px;
                margin-top: -25px;
            }
        }

        /* ===== Global compact forms (all frontend forms) ===== */
        .contact-form-action .label-text {
            font-size: 13px;
            font-weight: 600;
            color: #0d233e;
            margin-bottom: 4px;
        }

        .contact-form-action .input-box {
            margin-bottom: 12px;
        }

        .contact-form-action input.form-control,
        .contact-form-action select.form-control {
            height: 42px;
            min-height: 42px;
            line-height: normal;
            padding-top: 0;
            padding-bottom: 0;
            font-size: 14px;
            border-radius: 6px;
        }

        .contact-form-action textarea.form-control {
            font-size: 14px;
            border-radius: 6px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .contact-form-action .form-group .form-icon {
            top: 12px;
            left: 14px;
            font-size: 16px;
            line-height: 18px;
        }

        .contact-form-action .select-contain {
            height: 42px;
        }

        .contact-form-action .select2-container-wrapper .select2-container--default,
        .contact-form-action .select2-container--default {
            height: 42px !important;
        }

        .contact-form-action .select2-container-wrapper .select2-container--default .selection .select2-selection--single,
        .contact-form-action .select2-container--default .selection .select2-selection--single {
            height: 42px !important;
            padding: 0 14px !important;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        .contact-form-action .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            padding: 0;
            font-size: 14px;
        }

        .contact-form-action .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            top: 0;
            right: 10px;
        }

        .contact-form-action .theme-btn {
            height: 42px;
            line-height: 42px;
            padding: 0 26px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            box-shadow: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Remove curve at bottom of breadcrumb cover */
        .bread-svg-box,
        .bread-svg {
            display: none !important;
        }

        /* Compact breadcrumb cover (1600x238) */
        .breadcrumb-area.bread-compact {
            min-height: 238px;
            padding: 0;
            display: flex;
            align-items: center;
        }

        .breadcrumb-area.bread-compact .breadcrumb-wrap {
            width: 100%;
        }

        /* Detail banner image (Hotel / Umrah Hajj) */
        .detail-banner-image {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(13, 35, 62, 0.12);
        }

        .detail-banner-image img {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            height: auto;
            max-height: 460px;
            object-fit: cover;
            object-position: center;
            transition: transform 0.4s ease;
        }

        .detail-banner-image a {
            cursor: zoom-in;
        }

        .detail-banner-image:hover img {
            transform: scale(1.02);
        }

        /* Back to top */
        #tt-back-to-top {
            position: fixed;
            right: 26px;
            bottom: 20px;
            z-index: 99998;
            width: 48px;
            height: 48px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #d91213;
            font-size: 20px;
            line-height: 48px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(13, 35, 62, 0.18);
            opacity: 0;
            visibility: hidden;
            transform: translateY(16px);
            transition: opacity 0.3s, visibility 0.3s, transform 0.3s, background-color 0.3s, color 0.3s;
        }

        #tt-back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #tt-back-to-top:hover {
            background: #d91213;
            color: #fff;
        }

        #tt-back-to-top i {
            position: relative;
            z-index: 1;
            transition: transform 0.3s;
        }

        #tt-back-to-top:hover i {
            transform: translateY(-3px);
        }

        #tt-back-to-top .tt-btt-ring {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
        }

        #tt-back-to-top .tt-btt-track {
            fill: none;
            stroke: rgba(217, 18, 19, 0.12);
            stroke-width: 3;
        }

        #tt-back-to-top .tt-btt-progress {
            fill: none;
            stroke: #d91213;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-dasharray: 131.95;
            stroke-dashoffset: 131.95;
            transition: stroke-dashoffset 0.1s linear;
        }

        #tt-back-to-top:hover .tt-btt-progress {
            stroke: #fff;
        }

        /* Crisp chat launcher: sits above back-to-top */
        #crisp-chatbox-button,
        #crisp-chatbox a[data-maximized="false"],
        .crisp-client .cc-1brb6 .cc-1m2mf,
        .crisp-client .cc-tlyw .cc-kxkl .cc-nsge {
            bottom: 80px !important;
        }

        @media (max-width: 575px) {
            #crisp-chatbox-button,
            #crisp-chatbox a[data-maximized="false"],
            .crisp-client .cc-1brb6 .cc-1m2mf,
            .crisp-client .cc-tlyw .cc-kxkl .cc-nsge {
                bottom: 70px !important;
            }
        }

        @media (max-width: 575px) {
            #tt-back-to-top {
                right: 20px;
                bottom: 14px;
                width: 44px;
                height: 44px;
                line-height: 44px;
            }
        }
    </style>

    <script>
        (function() {
            var btn = document.getElementById('tt-back-to-top');
            if (!btn) return;
            var ring = btn.querySelector('.tt-btt-progress');
            var len = 131.95;

            function onScroll() {
                var top = window.pageYOffset || document.documentElement.scrollTop;
                var max = document.documentElement.scrollHeight - window.innerHeight;
                btn.classList.toggle('show', top > 300);
                if (ring && max > 0) ring.style.strokeDashoffset = len - (len * Math.min(top / max, 1));
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            btn.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        })();
    </script>

</body>

</html>
