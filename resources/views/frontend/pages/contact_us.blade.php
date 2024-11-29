@extends('frontend.master')

@section('frontend_title', 'Contact Us | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('frontend/img/cover_contact_us.jpg') }});">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">Contact Us</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item active text-custom-color">Contact</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Contact Start -->
    <div class="container-fluid">

        <div class="container py-5">

            <div class="row pb-5 g-4 align-items-center">
                <div class="col-md-3 contact-form wow fadeInUp" data-wow-delay="0.1s">
                    <div class="d-flex flex-column align-items-center text-center mb-4">
                        <div class="bg-primary d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; border-radius: 50px;">
                            <i class="fa fa-map-marker-alt fa-2x text-white"></i>
                        </div>
                        <h4 class="text-dark">Addresses</h4>
                        <p class="mb-0 text-dark">Rupayan Karim Tower (5th Floor: A-5), 80 Kakrail VIP Road, Dhaka-1000, Bangladesh</p>
                    </div>
                </div>
                <div class="col-md-3 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="d-flex flex-column align-items-center text-center mb-4">
                        <div class="bg-primary d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; border-radius: 50px;">
                            <i class="fa fa-phone-alt fa-2x text-white"></i>
                        </div>
                        <h4 class="text-dark">Mobile</h4>
                        <p class="mb-0 text-dark">+880 1914 284705</p>
                        <p class="mb-0 text-dark">+880 1886 284705</p>
                    </div>
                </div>
                <div class="col-md-3 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="bg-primary d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; border-radius: 50px;">
                            <i class="fa fa-envelope-open fa-2x text-white"></i>
                        </div>
                        <h4 class="text-dark">Email</h4>
                        <p class="mb-0 text-dark">ceo@mazamanca.com</p>
                        <p class="mb-0 text-dark">mdanwaruzzamanfca@gmail.com</p>
                    </div>
                </div>
                <div class="col-md-3 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="bg-primary d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; border-radius: 50px;">
                            <i class="fa fa-globe fa-2x text-white"></i>
                        </div>
                        <h4 class="text-dark">Website</h4>
                        <p class="mb-0 text-dark">www.mazamanca.com</p>
                    </div>
                </div>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-md-6 contact-form wow fadeInLeft" data-wow-delay="0.1s">
                    <h2 class="display-5 text-dark mb-2">Get in Touch</h2>
                    <p class="mb-4 text-dark">
                        We are available 24/7, so feel free to send us a message or give us a call anytime. We would be happy to help you with any questions or concerns you may have.
                    </p>
                    <form action="{{ route('admin.contact.store') }}" method="post">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control bg-transparent border border-primary" id="name" placeholder="Your Name" name="name" required>
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control bg-transparent border border-primary" id="email" placeholder="Your Email" name="email" required>
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="phone" class="form-control bg-transparent border border-primary" id="phone" placeholder="Phone" name="phone" required>
                                    <label for="phone">Your Phone</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control bg-transparent border border-primary" id="subject" placeholder="Subject" name="subject" required>
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <textarea class="form-control bg-transparent border border-primary" placeholder="Leave a message here" id="message" style="height: 210px" name="message" required></textarea>
                                    <label for="message">Your Message</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button class="btn btn-primary text-white w-100 py-3">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6 wow fadeInRight" data-wow-delay="0.3s">
                    <div class="rounded h-100">
                        <iframe class="rounded w-100" style="height: 500px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.29233967672!2d90.40825112523291!3d23.736952389292696!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8f36137a1a9%3A0x1b5098fda066a818!2sRupayan%20Karim%20Tower%2C%20Kakrail%20Footover%20Bridge%2C%20Dhaka%201205!5e0!3m2!1sen!2sbd!4v1728478375497!5m2!1sen!2sbd" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    title: 'Success!',
                    text: 'Your message has been sent successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    timer: 3000
                });
            @endif
        })
    </script>

@endsection
