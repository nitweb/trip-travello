<div class="container-fluid feature bg-light">

    <div class="container py-5">

        <div class="section-title mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="sub-style">
                <h4 class="sub-title px-3 mb-0">Services</h4>
            </div>
        </div>

        @if (count($services) > 0)
            <div class="row g-5 justify-content-center">
                @foreach ($services as $item)
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp d-flex" data-wow-delay="0.1s">
                    <div class="feature-item">
                        <div class="feature-icon mb-4">
                            <div class="p-3 d-inline-flex bg-white rounded">
                                <i class="{{ $item->serviceDetail->icon }} fa-4x text-primary"></i>
                            </div>
                        </div>
                        <div class="feature-content">
                            <a href="{{ route('frontend.service.details', $item->slug) }}">
                                <h5 class="mb-4">{{ $item->title }}</h5>
                            </a>
                            <p class="mb-4">{{ Str::limit($item->serviceDetail->short_description, 120) }}</p>
                            <a href="{{ route('frontend.service.details', $item->slug) }}" class="btn btn-primary rounded-pill text-white py-2 px-4 custom_service_btn">Read More</a>
                        </div>
                    </div>
                </div>
                @endforeach

                {{-- <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <a href="{{ route('frontend.services.list') }}" class="btn btn-primary rounded-pill text-white py-3 px-5">View All Services</a>
                </div> --}}
            </div>
        @else
            <p class="text-center text-secondary">No services found!</p>
        @endif

    </div>

</div>
