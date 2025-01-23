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
    </style>

    <section class="breadcrumb-area bread-bg-7 py-0" style="background-image:  url({{ asset('/frontend/images/umrah_hajj.jpg') }});">
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-btn">
                            <div class="btn-box">

                            </div>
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
                                        Required Documents for Umrah Hajj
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
                                                <span class="font-size-13">Saudi Arabia</span>
                                            </div>
                                            <div class="section-block"></div>
                                            <div class="single-feature-titles my-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Visa Type
                                                </h3>
                                                <span class="font-size-13"> Umrah</span>
                                            </div>
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Maximum Stay
                                                </h3>
                                                <span class="font-size-13">90 days</span>
                                            </div>
                                        </div>


                                        <div class="col-lg-6 responsive-column">
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-16">
                                                    Processing Time
                                                </h3>
                                                <span class="font-size-13">1 to 2 working weeks (from the date of submission)</span>
                                            </div>
                                            <div class="section-block"></div>
                                            <div class="single-feature-titles my-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Processing Fee (without airport transfer)
                                                </h3>
                                                <span class="font-size-13">Between 6,364 and 15,692 Taka</span>
                                            </div>
                                            <div class="single-feature-titles mb-3">
                                                <h3 class="title font-size-15 font-weight-medium">
                                                    Processing Fee (with airport transfer)
                                                </h3>
                                                <span class="font-size-13">Between 120,000 and 325,000 Taka</span>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                {{-- <div class="section-block"></div>

                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <a href="#!" class="theme-btn w-100 text-center">
                                                Download Document
                                            </a>
                                        </div>
                                    </div>
                                </div> --}}

                                <div class="section-block"></div>

                                <div class="single-content-item padding-top-40px padding-bottom-40px">
                                    <h3 class="title font-size-20">Visa Information</h3>
                                    <p class="py-3">
                                    <h2>Important Notes</h2>
                                    <ul>
                                        <li>It is advisable to refrain from booking flight tickets until the visa confirmation letter has been received.</li>
                                        <li>GoZayaan cannot guarantee visa approval, as it depends solely on the embassy.</li>
                                        <li>The applicant is advised to provide accurate documents and share only true information. Do not hide any information.</li>
                                        <li>Visa processing times may vary and are determined by the embassy. GoZayaan has no authority over the visa application process.</li>
                                        <li>It is your responsibility to follow visa terms and depart on time. Any overstay penalties are solely the applicant’s responsibility.</li>
                                        <li>The applicant's passport must have at least seven (7) months' validity before applying for a visa. The applicant is responsible for ensuring this.</li>
                                        <li>GoZayaan cannot be held accountable for any issues arising from visa refusal or rejection.</li>
                                        <li>Emergency modifications or cancellations may incur extra charges.</li>
                                        <li>GoZayaan is not liable for losses or damages due to visa denials, travel plan changes, or unforeseen circumstances.</li>
                                        <li>For individual submissions, GoZayaan only handles the paperwork. Applicants must attend embassy interviews independently if required.</li>
                                        <li>If traveling with children, ensure they have the necessary travel documents, including passports and visas, as required by the destination country.</li>
                                        <li>If the applicant's visa is denied, GoZayaan may assist with understanding the reasons and appeal options.</li>
                                        <li>GoZayaan reserves the right to modify these terms and conditions without prior notice.</li>
                                        <li>Visa fees and charges are non-refundable.</li>
                                    </ul>
                                </div>

                                <div class="documents">
                                    <h2>List of Documents Needed</h2>

                                    <h3>Documents Needed for Job Holders</h3>
                                    <ul>
                                        <li>A passport valid for at least seven (7) months, along with the old passport (if applicable).</li>
                                        <li>Two recent photographs taken within the last 3 months (white background, photo size 35 mm x 45 mm, matt paper).</li>
                                        <li>Bank statements for the last six months with a bank solvency certificate (minimum balance BDT 60,000 for each applicant).</li>
                                        <li>Visiting card.</li>
                                        <li>No Objection Certificate (NOC) from the employer.</li>
                                        <li>Copy of office/organization ID card.</li>
                                        <li>Occupational verification document (BMDC certificate for doctors, BAR Council Certificate for advocates).</li>
                                    </ul>

                                    <h3>Documents Needed for Business Owners</h3>
                                    <ul>
                                        <li>A passport valid for at least seven (7) months, along with the old passport (if applicable).</li>
                                        <li>Two recent photographs taken within the last 3 months (white background, photo size 35 mm x 45 mm, matt paper).</li>
                                        <li>Bank statements for the last six months with a bank solvency certificate (minimum balance BDT 60,000 for each applicant).</li>
                                        <li>Copy of public notarized & updated trade license (translated into English).</li>
                                        <li>Memorandum for Limited Company.</li>
                                        <li>Blank page of the office pad.</li>
                                    </ul>

                                    <h3>Documents Needed for Students</h3>
                                    <ul>
                                        <li>A passport valid for at least seven (7) months, along with the old passport (if applicable).</li>
                                        <li>Two recent photographs taken within the last 3 months (white background, photo size 35 mm x 45 mm, matt paper).</li>
                                        <li>Bank statements for the last six months with a bank solvency certificate (minimum balance BDT 60,000 for each applicant).</li>
                                        <li>Copy of student ID card.</li>
                                        <li>Birth certificate (for children and infants).</li>
                                        <li>Parent/guardian’s bank statement and supporting documents (for students).</li>
                                    </ul>

                                    <h3>Documents Needed for Other Relations</h3>
                                    <ul>
                                        <li>A passport valid for at least seven (7) months, along with the old passport (if applicable).</li>
                                        <li>Two recent photographs taken within the last 3 months (white background, photo size 35 mm x 45 mm, matt paper).</li>
                                        <li>Bank statements for the last six months with a bank solvency certificate (minimum balance BDT 60,000 for each applicant).</li>
                                        <li>e-TIN/TIN certificate (if required by the embassy).</li>
                                        <li>Marriage certificate copy (for family applications only).</li>
                                    </ul>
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

                                                <form method="post" action="javascript:void(0);">

                                                    @csrf

                                                    {{-- <input type="hidden" name="visa_id" value="{{ $visa->id }}"> --}}

                                                    <div class="input-box">
                                                        <label class="label-text">Name</label>
                                                        <div class="form-group">
                                                            <span class="la la-user form-icon"></span>
                                                            <input class="form-control" type="text" name="user_name" placeholder="Enter your name" value="{{ auth()->check() ? auth()->user()->name : '' }}" />
                                                        </div>
                                                    </div>

                                                    <div class="input-box">
                                                        <label class="label-text">Phone Number</label>
                                                        <div class="form-group">
                                                            <span class="la la-phone form-icon"></span>
                                                            <input class="form-control" type="text" name="user_phone" placeholder="Enter your phone number" value="{{ auth()->check() ? auth()->user()->phone : '' }}" />
                                                        </div>
                                                    </div>

                                                    <div class="input-box">
                                                        <label class="label-text">Email</label>
                                                        <div class="form-group">
                                                            <span class="la la-envelope-o form-icon"></span>
                                                            <input class="form-control" type="email" name="user_email" placeholder="Enter your email" value="{{ auth()->check() ? auth()->user()->email : '' }}" />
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
                                    You can visit our Experience Center for a free Visa consultation with our travel experts
                                    and get started on your application.
                                </p>
                                <div class="sidebar-list pt-3">
                                    <ul class="list-items">
                                        <li>
                                            <i class="la la-map-marker icon-element me-2"></i>
                                            <a href="#">Level 1, 131-135 Queen Street, Melbourne VIC 3000</a>
                                        </li>
                                        <li>
                                            <i class="la la-phone icon-element me-2"></i>
                                            <a href="#">+ 61 23 8093 3400</a>
                                        </li>
                                        <li>
                                            <i class="la la-envelope icon-element me-2"></i>
                                            <a href="mailto:info@trizen.com">info@trizen.com</a>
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
