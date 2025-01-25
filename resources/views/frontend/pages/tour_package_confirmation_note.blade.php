@extends('frontend.master')

@section('frontend_title', 'Tour Package Confirmation | Trip Travello')

@section('frontend_content')

    <section class="error-area section--padding text-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto">

                    <div class="section-heading padding-top-35px">
                        <h2 class="sec__title mb-0">Thank you for your booking.</h2>
                        <p class="sec__desc pt-3">
                            We will send you a confirmation email shortly.
                        </p>
                    </div>

                    <div class="btn-box padding-top-30px">
                        <a href="{{ route('frontend.index') }}" class="theme-btn"><i class="la la-reply me-1"></i> Back to
                            Home</a>
                    </div>

                </div>
                <!-- end col-lg-7 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>

@endsection
