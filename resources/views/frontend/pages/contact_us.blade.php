@extends('frontend.master')

@section('frontend_title', 'Contact Us | Trip Travello')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    @php $bc = breadcrumb('contact_us'); @endphp
    <section class="breadcrumb-area bread-bg-5" {!! breadcrumbStyle($bc) !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'Contact Us' }}</h2>
                                @if ($bc && $bc->subtitle)
                                    <p class="sec__desc text-white pt-2">{{ $bc->subtitle }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="breadcrumb-list text-end">
                            <ul class="list-items">
                                <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                <li>{{ $bc->title ?? 'Contact Us' }}</li>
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
        <!-- end bread-svg -->
    </section>

    {{-- ############### Contact Area ############### --}}
    <section class="contact-area section--padding">
        <div class="container">
            <div class="row">

                <div class="col-lg-8">

                    <div class="form-box">

                        <div class="form-title-wrap">
                            <h3 class="title">We'd love to hear from you</h3>
                            <p class="font-size-15">
                                Send us a message, and we'll respond as soon as possible
                            </p>
                        </div>

                        <div class="form-content">
                            <div class="contact-form-action">

                                <div id="contact-success-message" class="alert alert-success" role="alert">
                                    Thank You! Your message has been sent.
                                </div>

                                <form method="post" action="{{ route('admin.contact.store') }}" class="row">

                                    @csrf

                                    <div class="col-lg-6 responsive-column">
                                        <div class="input-box">
                                            <label class="label-text">Your Name</label>
                                            <div class="form-group">
                                                <span class="la la-user form-icon"></span>
                                                <input class="form-control" type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 responsive-column">
                                        <div class="input-box">
                                            <label class="label-text">Your Email (Optional)</label>
                                            <div class="form-group">
                                                <span class="la la-envelope-o form-icon"></span>
                                                <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="Email address" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 responsive-column">
                                        <div class="input-box">
                                            <label class="label-text">Your Phone</label>
                                            <div class="form-group">
                                                <span class="la la-user form-icon"></span>
                                                <input class="form-control" type="text" name="phone" value="{{ old('phone') }}" placeholder="Your phone" required />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 responsive-column">
                                        <div class="input-box">
                                            <label class="label-text">Your Subject</label>
                                            <div class="form-group">
                                                <span class="la la-envelope-o form-icon"></span>
                                                <input class="form-control" type="text" name="subject" value="{{ old('subject') }}" placeholder="Your subject" required />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="input-box">
                                            <label class="label-text">Message</label>
                                            <div class="form-group">
                                                <span class="la la-pencil form-icon"></span>
                                                <textarea class="message-control form-control" name="message" placeholder="Write message" required>{{ old('message') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="btn-box">
                                            <button id="send-message-btn" type="submit" class="theme-btn">
                                                Send Message
                                            </button>
                                        </div>
                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-lg-4">
                    <div class="form-box">
                        <div class="form-title-wrap">
                            <h3 class="title">Contact Us</h3>
                        </div>
                        <!-- form-title-wrap -->
                        <div class="form-content">
                            <div class="address-book">
                                <ul class="list-items contact-address">
                                    <li>
                                        <i class="la la-map-marker icon-element"></i>
                                        <h5 class="title font-size-16 pb-1">Address</h5>
                                        <p class="map__desc">
                                            {{ siteSetting()->site_address }}
                                        </p>
                                    </li>
                                    <li>
                                        <i class="la la-phone icon-element"></i>
                                        <h5 class="title font-size-16 pb-1">Phone</h5>
                                        {{-- <p class="map__desc">Telephone: 2800 256 508</p> --}}
                                        <p class="map__desc">Mobile: <a href="tel:{{ siteSetting()->site_phone }}">{{ siteSetting()->site_phone }}</a></p>
                                        @if (!empty(siteSetting()->site_phone_alter))
                                            <p class="map__desc">Mobile-alt: <a href="tel:{{ siteSetting()->site_phone_alter }}">{{ siteSetting()->site_phone_alter }}</a></p>
                                        @endif
                                    </li>
                                    <li>
                                        <i class="la la-envelope-o icon-element"></i>
                                        <h5 class="title font-size-16 pb-1">Email</h5>
                                        <p class="map__desc"><a href="mailto:{{ siteSetting()->site_email }}">{{ siteSetting()->site_email }}</a></p>
                                    </li>
                                </ul>
                                <ul class="social-profile text-center">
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
                        <!-- end form-content -->
                    </div>
                    <!-- end form-box -->
                </div>

            </div>

        </div>

    </section>

    {{-- ############### MAP AREA ############### --}}
    <section class="map-area padding-bottom-100px">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.863768798294!2d90.37100538107265!3d23.787865032294146!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c73543d7169f%3A0xf9ed8814d119a070!2sShameem%20Sharani%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1739883202808!5m2!1sen!2sbd" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- end map-container -->
                </div>
                <!-- end col-lg-12 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.24/sweetalert2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.24/sweetalert2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    title: 'Success!',
                    text: 'Your message has been sent successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    timer: 4000
                });
            @endif
        })
    </script>

@endsection
