<!-- Footer Start -->
<div class="container-fluid footer wow fadeIn" data-wow-delay="0.2s">
    <div class="container py-4">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <a href="{{ url('/') }}" class="navbar-brand p-0 pb-2 custom_logo">
                        <img src="{{ asset(siteSetting()->footer_logo ? siteSetting()->footer_logo : 'frontend/img/logo_footer.png') }}" alt="Logo" style="max-height: 80px; width: 90%;">
                    </a>
                    <p>{{ siteSetting()->footer_text }}</p>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-share fa-2x text-white me-2"></i>
                        <a class="btn-square btn btn-primary text-white rounded-circle mx-1" href="{{ siteSetting()->facebook }}" target="_blank;"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn-square btn btn-primary text-white rounded-circle mx-1" href="{{ siteSetting()->youtube }}" target="_blank;"><i class="fab fa-youtube"></i></a>
                        <a class="btn-square btn btn-primary text-white rounded-circle mx-1" href="{{ siteSetting()->linkedin }}" target="_blank;"><i class="fab fa-linkedin-in"></i></a>
                        <a class="btn-square btn btn-primary text-white rounded-circle mx-1" href="{{ siteSetting()->instagram }}" target="_blank;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-2">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Quick Links</h4>
                    <a href="{{ route('frontend.about-us') }}"><i class="fas fa-angle-right me-2"></i> About Us</a>
                    <a href="{{ route('frontend.contact-us') }}"><i class="fas fa-angle-right me-2"></i> Contact Us</a>
                    <a href="{{ route('frontend.privacy.policy') }}"><i class="fas fa-angle-right me-2"></i> Privacy Policy</a>
                    <a href="{{ route('frontend.terms.conditions') }}"><i class="fas fa-angle-right me-2"></i> Terms & Conditions</a>
                    <a href="{{ route('frontend.blog.list') }}"><i class="fas fa-angle-right me-2"></i> Our Blog & News</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Services</h4>
                    @php
                        $slider_footer = App\Models\Service::where('status', 'active')->latest()->take(5)->get();
                    @endphp
                    @foreach ($slider_footer as $item)
                        <a href="{{ route('frontend.service.details', $item->slug) }}"><i class="fas fa-angle-right me-2"></i> {{ $item->title }}</a>
                    @endforeach
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-4">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Contact Info</h4>
                    <a href="#!"><i class="fa fa-map-marker-alt me-2"></i> Rupayan Karim Tower (5th Floor: A-5), <br> <span style="margin-left: 25px;">80 Kakrail VIP Road,</span> Dhaka-1000, Bangladesh</a>
                    <a href="mailto:ceo@mazamanca.com"><i class="fas fa-envelope me-2"></i> ceo@mazamanca.com</a>
                    <a href="mailto:mdanwaruzzamanfca@gmail"><i class="fas fa-envelope me-2"></i> mdanwaruzzamanfca@gmail.com</a>
                    <a href="https://wa.me/8801914284705" target="_blank"><i class="fab fa-whatsapp me-2"></i> +880 1914 284705</a>
                    <a href="tel:+8801886284705" class="mb-3"><i class="fas fa-mobile-alt me-2"></i> +880 1886 284705</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start -->
<div class="container-fluid copyright py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-12 text-center text-md-start mb-md-0">
                <span class="text-white">
                    <a href="https://mazamanca.com/" target="_blank">
                        <i class="fas fa-copyright text-light me-2"></i>{{ siteSetting()->copyright }}
                    </a>, All Right Reserved.
                </span>
                <span class="text-white ms-5">
                    Developed By 
                    <a class="border-bottom" href="https://web.nebulaitbd.com/" target="_blank" style="text-decoration: none;">
                        Nebula IT
                    </a>
                </span>
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->
