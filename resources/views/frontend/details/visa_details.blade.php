@extends('frontend.master')

@section('frontend_title', 'Visa Details | Trip Travello')

@section('frontend_content')

    <style>
        .page-scroll ul {
            list-style-type: disc;
            padding-left: 0;
        }

        .page-scroll li {
            margin: 10px 0;
        }

        .note,
        .documents {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .note ul,
        .documents ul {
            padding-left: 20px;
        }

        .note li,
        .documents li {
            margin: 5px 0;
        }
    
        @media (min-width: 992px) {
            .single-content-sidebar {
                margin-top: -35px;
            }
        }
    </style>

    <section class="breadcrumb-area bread-bg-7 bread-compact" style="background-size: cover; background-position: center; background-image: url({{ asset($visa != null ? $visa->cover_image : '') }});">
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">Visa Details</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="breadcrumb-list text-end">
                            <ul class="list-items">
                                <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                <li><a href="{{ route('frontend.visa') }}">Visa</a></li>
                                <li>Visa Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="car-detail-area padding-bottom-90px">

        <div class="single-content-box">

            <div class="container">

                <div class="row">

                    <div class="col-lg-8">

                        <div class="single-content-wrap padding-top-60px">

                            <div id="description" class="page-scroll">

                                <div class="single-content-item pb-4">
                                    <h3 class="title font-size-26">
                                        Required Documents for {{ $visa != null ? $visa->country_name : '' }} Visa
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
                                                <span class="font-size-13">{{ $visa != null ? $visa->country_name : '' }}</span>
                                            </div>
                                            <div class="section-block"></div>
                                            <div class="single-feature-titles my-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Visa Type
                                                </h3>
                                                <span class="font-size-13">{{ $visa != null ? ucfirst($visa->visa_type) : '' }}</span>
                                            </div>
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Maximum Stay
                                                </h3>
                                                <span class="font-size-13">{{ $visa != null ? $visa->maximum_stay : '' }}</span>
                                            </div>
                                            <div class="single-content-item" style="{{ $visa != null && empty($visa->document_upload) ? 'display: none' : '' }}">
                                                <div class="row">
                                                    <div class="col-lg-8">
                                                        <a href="{{ asset($visa != null ? $visa->document_upload : '#!') }}" class="theme-btn w-100 text-center" target="_blank">
                                                            Download Document
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <button onclick="printDocument('{{ asset($visa != null ? $visa->document_upload : '#!') }}')" class="theme-btn w-100 text-center" title="Print Document">
                                                            <i class="la la-print"></i>
                                                        </button>
                                                    </div>

                                                    <script>
                                                        function printDocument(url) {
                                                            var printWindow = window.open(url, '_blank');
                                                            printWindow.addEventListener('load', function() {
                                                                printWindow.print();
                                                            }, true);
                                                        }
                                                    </script>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-lg-6 responsive-column">
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-16">
                                                    Processing Time
                                                </h3>
                                                <span class="font-size-13">{{ $visa != null ? $visa->processing_time : '' }}</span>
                                            </div>
                                            <div class="section-block"></div>
                                            <div class="single-feature-titles my-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Processing Fee (without airport transfer)
                                                </h3>
                                                <span class="font-size-13">৳{{ $visa != null ? $visa->processing_fee_without_transfer : '' }}</span>
                                            </div>
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Processing Fee (with airport transfer)
                                                </h3>
                                                <span class="font-size-13">৳{{ $visa != null ? $visa->processing_fee_with_transfer : '' }}</span>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="section-block"></div>

                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <h3 class="title font-size-20">Visa Information</h3>
                                    <p class="py-3">
                                        {!! $visa != null ? $visa->visa_information : '' !!}
                                    </p>
                                </div>

                                <div class="section-block"></div>

                            </div>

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

                                                <form method="post" action="{{ route('frontend.visa.confirmation.store') }}">

                                                    @csrf

                                                    <input type="hidden" name="visa_id" value="{{ $visa->id }}">

                                                    <div class="input-box">
                                                        <label class="label-text">Name</label>
                                                        <div class="form-group">
                                                            <span class="la la-user form-icon"></span>
                                                            <input class="form-control" type="text" name="user_name" placeholder="Enter your name" value="{{ auth()->check() ? auth()->user()->name : '' }}" required />
                                                        </div>
                                                    </div>

                                                    <div class="input-box">
                                                        <label class="label-text">Phone Number</label>
                                                        <div class="form-group">
                                                            <span class="la la-phone form-icon"></span>
                                                            <input class="form-control" type="text" name="user_phone" placeholder="Enter your phone number" value="{{ auth()->check() ? auth()->user()->phone : '' }}" required />
                                                        </div>
                                                    </div>

                                                    <div class="input-box">
                                                        <label class="label-text">Email</label>
                                                        <div class="form-group">
                                                            <span class="la la-envelope-o form-icon"></span>
                                                            <input class="form-control" type="email" name="user_email" placeholder="Enter your email" value="{{ auth()->check() ? auth()->user()->email : '' }}" required />
                                                        </div>
                                                    </div>

                                                    <div class="btn-box">
                                                        <button type="submit" class="theme-btn w-100 text-center">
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
                                    Do not hesitate to give us a call. We are an expert team and we are happy to talk to you.
                                </p>
                                <div class="sidebar-list pt-3">
                                    <ul class="list-items">
                                        <li>
                                            <i class="la la-map-marker icon-element me-2"></i>
                                            <a>{{ siteSetting()->site_address }}</a>
                                        </li>
                                        <li>
                                            <i class="la la-phone icon-element me-2"></i>
                                            <a href="tel:{{ siteSetting()->site_phone }}">{{ siteSetting()->site_phone }}</a>
                                        </li>
                                        @if (!empty(siteSetting()->site_phone_alter))
                                            <li><i class="fa-solid fa-phone-volume"></i> <a href="tel:{{ siteSetting()->site_phone_alter }}">{{ siteSetting()->site_phone_alter }}</a></li>
                                        @endif
                                        <li>
                                            <i class="la la-envelope icon-element me-2"></i>
                                            <a href="mailto:{{ siteSetting()->site_email }}">{{ siteSetting()->site_email }}</a>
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
