@extends('frontend.master')

@section('frontend_title', 'Privacy Policy | Trip Travello')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    @php $bc = breadcrumb('privacy_policy'); @endphp
    <section class="breadcrumb-area" {!! breadcrumbStyle($bc, '/frontend/images/bread-bg8.jpg') !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'Privacy Policy' }}</h2>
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
                                <li>{{ $bc->title ?? 'Privacy Policy' }}</li>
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


    {{-- ############### About Area ############### --}}
    <section class="about-area overflow-hidden">
        <div class="container">
            <div class="row">

                <div class="col-lg-12">
                    <div class="section-heading margin-bottom-40px mt-5 mb-5">
                        <div style="text-align: justify;">
                            <p>Welcome to TripTravello! By using our website and services, you agree to the following terms and conditions. Please read them carefully before proceeding.</p>
                            <br>
                            <h4>1. Acceptance of Terms</h4>
                            <p>By accessing or using TripTravello’s website and services, you acknowledge that you have read, understood, and agree to be bound by these Terms & Conditions. If you do not agree, please do not use our services.</p>
                            <br>
                            <h4>2. Services Provided</h4>
                            <p>TripTravello offers travel-related services, including flight bookings, hotel reservations, and visa assistance for student, tourist, medical, and work permits. All services are subject to availability and specific terms applicable to each service provider.</p>
                            <br>
                            <h4>3. User Responsibilities</h4>
                            <ul>
                                <li>You must provide accurate and complete information when booking any service.</li>
                                <li>You are responsible for ensuring that you meet all travel and visa requirements.</li>
                                <li>Misuse of our services or providing false information may result in cancellation without a refund.</li>
                            </ul>
                            <br>
                            <h4>4. Bookings & Payments</h4>
                            <ul>
                                <li>All bookings must be made through our official website or authorized channels.</li>
                                <li>Prices are subject to change based on availability and market conditions.</li>
                                <li>Payments must be made in full at the time of booking unless stated otherwise.</li>
                                <li>Cancellation and refund policies vary by service provider and will be communicated at the time of booking.</li>
                            </ul>
                            <br>
                            <h4>5. Visa Assistance</h4>
                            <ul>
                                <li>TripTravello provides guidance on visa applications but does not guarantee approval.</li>
                                <li>Visa processing times and requirements depend on government authorities.</li>
                                <li>Any visa rejection is solely the discretion of the relevant embassy, and no refunds will be provided in such cases.</li>
                            </ul>
                            <br>
                            <h4>6. Cancellations & Refunds</h4>
                            <ul>
                                <li>Cancellations must be made in accordance with the cancellation policy provided at the time of booking.</li>
                                <li>Refunds, if applicable, will be processed based on service provider terms.</li>
                                <li>Processing fees may apply to cancellations and modifications.</li>
                            </ul>
                            <br>
                            <h4>7. Limitation of Liability</h4>
                            <p>TripTravello acts as an intermediary between customers and service providers (airlines, hotels, visa agencies). We are not responsible for delays, cancellations, or issues arising from third-party services. Our liability is limited to the amount paid for the service in question.</p>
                            <br>
                            <h2>8. Privacy Policy</h2>
                            <p>Your personal information is handled according to our Privacy Policy. By using our services, you consent to the collection and use of your data as described therein.</p>
                            <br>
                            <h4>Privacy Policy</h4>
                            <p><em>Last Updated: [Insert Date]</em></p>
                            <br>
                            <h4>1. Information We Collect</h4>
                            <ul>
                                <li>Personal information such as name, email, phone number, and address when booking services.</li>
                                <li>Payment information processed through secure third-party payment gateways.</li>
                                <li>Cookies and usage data to improve user experience.</li>
                            </ul>
                            <br>
                            <h4>2. How We Use Your Information</h4>
                            <ul>
                                <li>To process bookings and provide requested services.</li>
                                <li>To improve our website and customer experience.</li>
                                <li>To send promotional and service-related communications.</li>
                            </ul>
                            <br>
                            <h4>3. Data Protection</h4>
                            <p>We implement industry-standard security measures to protect your personal data from unauthorized access, disclosure, or alteration.</p>
                            <br>
                            <h4>4. Sharing of Information</h4>
                            <p>We do not sell or share your personal information with third parties except where necessary to provide services or comply with legal obligations.</p>
                            <br>
                            <h4>5. Cookies</h4>
                            <p>Our website uses cookies to enhance user experience. You can manage cookie preferences through your browser settings.</p>
                            <br>
                            <h4>6. Changes to Privacy Policy</h4>
                            <p>TripTravello reserves the right to update this Privacy Policy at any time. Continued use of our services constitutes acceptance of the revised policy.</p>
                            <br>
                            <h4>7. Contact Information</h4>
                            <p>If you have any questions about this Privacy Policy, please contact us at [Insert Contact Information].</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
