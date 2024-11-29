@extends('frontend.master')

@section('frontend_title', 'Privacy Policy | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('frontend/img/cover_privacy_policy.jpg') }});">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">Privacy Policy</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item active text-custom-color">Privacy Policy</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Services Start -->
    <div class="container-fluid service">
        <div class="container py-5">
            <div class="row g-4 justify-content-center">
                <div class="custom_description">
                    <p>At Mohammad A Zaman - Chartered Accountants, we are committed to protecting your privacy. This Privacy Policy explains how we collect, use, and disclose personal information when you use our website.</p>

                    <h5>Information We Collect</h5>
                    <p>We collect personal information that you voluntarily provide to us when you register on our website, place an order, or interact with our services. This may include your name, email address, phone number, and payment information.</p>

                    <h5>How We Use Your Information</h5>
                    <p>We use the information we collect for the following purposes:</p>
                    <ul>
                        <li>To provide, operate, and maintain our services.</li>
                        <li>To process transactions and manage customer orders.</li>
                        <li>To send you updates, marketing communications, or customer service messages.</li>
                        <li>To improve and personalize your experience on our website.</li>
                    </ul>

                    <h5>Information Sharing and Disclosure</h5>
                    <p>We do not share your personal information with third parties except in the following cases:</p>
                    <ul>
                        <li>When required by law, or to comply with a legal obligation.</li>
                        <li>To trusted service providers who assist us in operating our business, subject to confidentiality agreements.</li>
                    </ul>

                    <h5>Data Security</h5>
                    <p>We take appropriate security measures to protect your personal information from unauthorized access, disclosure, alteration, or destruction.</p>

                    <h5>Cookies</h5>
                    <p>Our website may use cookies to improve user experience. You have the option to accept or decline cookies through your browser settings.</p>

                    <h5>Your Rights</h5>
                    <p>You have the right to access, update, or delete your personal information. To exercise these rights, please contact us at ceo@mazamanca.com.</p>

                    <h5>Changes to This Privacy Policy</h5>
                    <p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with an updated revision date.</p>

                    <h5>Contact Us</h5>
                    <p>If you have any questions about this Privacy Policy, please contact us at ceo@mazamanca.com.</p>

                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

@endsection
