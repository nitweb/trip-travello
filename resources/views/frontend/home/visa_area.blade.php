<section class="car-area section-padding section-bg">
    <div class="container">
        <!-- Section Title -->
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center">
                    <h2 class="sec__title">Recommended Visa Type</h2>
                </div>
            </div>
        </div>
        <!-- Visa Items -->
        <div class="row padding-top-50px">
            <div class="col-md-3">
                <div class="card-item car-card mb-4">
                    <div class="card-img">
                        <a class="d-block" href="{{ route('frontend.visa') }}">
                            <img src="{{ asset('/frontend/images/visa_tourist.jpg') }}" class="img-fluid" alt="Tourist Visa" style="height: 200px;">
                        </a>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><a href="{{ route('frontend.visa') }}">Tourist Visa</a></h3>
                        <p class="card-meta mt-2" style="text-align: justify;">For those seeking a visa for tourism purposes, we offer a range of tourist visas that facilitate travel for individuals and families.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-item car-card mb-4">
                    <div class="card-img">
                        <a class="d-block" href="{{ route('frontend.visa') }}">
                            <img src="{{ asset('/frontend/images/visa_student.jpeg') }}" class="img-fluid" alt="Student Visa" style="height: 200px;">
                        </a>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><a href="{{ route('frontend.visa') }}">Student Visa</a></h3>
                        <p class="card-meta mt-2" style="text-align: justify;">For those seeking a visa for education purposes, we offer a range of student visas to facilitate travel to educational institutions globally.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-item car-card mb-4">
                    <div class="card-img">
                        <a class="d-block" href="{{ route('frontend.visa') }}">
                            <img src="{{ asset('/frontend/images/visa_work.jpg') }}" class="img-fluid" alt="Work Visa" style="height: 200px;">
                        </a>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><a href="{{ route('frontend.visa') }}">Work Permit Visa</a></h3>
                        <p class="card-meta mt-2" style="text-align: justify;">For those seeking a visa for work purposes, we offer work permit visas designed to facilitate international business and employment.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-item car-card mb-4">
                    <div class="card-img">
                        <a class="d-block" href="{{ route('frontend.visa') }}">
                            <img src="{{ asset('/frontend/images/visa_medical.jpg') }}" class="img-fluid" alt="Medical Visa" style="height: 200px;">
                        </a>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><a href="{{ route('frontend.visa') }}">Medical Visa</a></h3>
                        <p class="card-meta mt-2" style="text-align: justify;">For those seeking medical treatment abroad, we offer a range of medical visas designed to facilitate travel for health purposes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
