@extends('frontend.master')

@section('frontend_title', 'Terms & Conditions | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('frontend/img/cover_terms_conditions.png') }});">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">Terms & Conditions</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item active text-custom-color">Terms & Conditions</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Services Start -->
    <div class="container-fluid service">
        <div class="container py-5">
            <div class="row g-4 justify-content-center">
                <div class="custom_description">
                    <p>Welcome to Mohammad A Zaman - Chartered Accountants! By accessing or using our website, you agree to comply with the following terms and conditions. Please read them carefully.</p>

                    <h5>Acceptance of Terms</h5>
                    <p>By accessing this website, you accept these Terms & Conditions in full. If you disagree with any part of these terms, you must not use our website.</p>

                    <h5>Use of the Website</h5>
                    <p>You agree to use this website only for lawful purposes and in a way that does not infringe the rights of, restrict, or inhibit anyone else's use of the website. Prohibited behavior includes harassing or causing distress or inconvenience to any other user, transmitting obscene or offensive content, or disrupting the normal flow of dialogue on the website.</p>

                    <h5>Intellectual Property</h5>
                    <p>All content on this website, including text, graphics, logos, images, and software, is the property of Mohammad A Zaman - Chartered Accountants or its content suppliers and is protected by applicable copyright, trademark, and other intellectual property laws. You may not reproduce, distribute, or modify any content from this website without our prior written consent.</p>

                    <h5>Limitation of Liability</h5>
                    <p>Mohammad A Zaman - Chartered Accountants will not be held liable for any damages arising from the use or inability to use this website, including but not limited to direct, indirect, incidental, punitive, and consequential damages. We do not warrant that the website will be error-free or that access will be continuous or uninterrupted.</p>

                    <h5>User Accounts</h5>
                    <p>If you create an account on our website, you are responsible for maintaining the confidentiality of your account and password and for restricting access to your computer. You agree to accept responsibility for all activities that occur under your account or password.</p>

                    <h5>Third-Party Links</h5>
                    <p>This website may contain links to third-party websites. We are not responsible for the content or privacy practices of such websites, and accessing any third-party links is at your own risk.</p>

                    <h5>Governing Law</h5>
                    <p>These Terms & Conditions are governed by and construed in accordance with the laws of Bangladesh, and you irrevocably submit to the exclusive jurisdiction of the courts in that location.</p>

                    <h5>Changes to These Terms</h5>
                    <p>We reserve the right to modify these Terms & Conditions at any time. Any changes will be posted on this page with an updated revision date. By continuing to use our website after any changes, you agree to the updated terms.</p>

                    <h5>Contact Information</h5>
                    <p>If you have any questions about these Terms & Conditions, please contact us at ceo@mazamanca.com.</p>

                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

@endsection
