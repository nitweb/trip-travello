<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('frontend_title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    {{-- Google Web Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Font Awesome CSS --}}
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    {{-- Bootstrap Icons CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    {{-- Animate CSS --}}
    <link href="{{ asset('/frontend/lib/animate/animate.min.css') }}" rel="stylesheet">
    {{-- Owl Carousel CSS --}}
    <link href="{{ asset('/frontend/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    {{-- Bootstrap CSS --}}
    <link href="{{ asset('/frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    {{-- Style CSS --}}
    <link href="{{ asset('/frontend/css/style.css') }}" rel="stylesheet">
    {{-- Custom CSS --}}
    <link href="{{ asset('/frontend/css/custom.css') }}" rel="stylesheet">
    {{-- Favicon --}}
    <link rel='shortcut icon' type='image/x-icon' href='{{ asset('/frontend/img/favicon.svg') }}' />
</head>

<body>

    {{-- ############### Spinner Start ############### --}}
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    {{-- ############### HEADER SECTION ############### --}}
    @include('frontend.body.header')

    {{-- ############### INDEX SECTION ############### --}}
    @yield('frontend_content')

    {{-- ############### FOOTER SECTION ############### --}}
    @include('frontend.body.footer')


    <!-- Consultation Popup -->
    <div id="consult-popup" class="consult-popup end-0 shadow-lg">
        <div class="consult-header p-2" onclick="toggleConsultPopup()">
            <span>Want to consult us?</span>
            <button class="btn-close text-white">
                <span class="toggle_icon_up" style="display: none;"><i class="fas fa-chevron-up"></i></span>
                <span class="toggle_icon_down" style="display: inline;"><i class="fas fa-chevron-down"></i></span>
            </button>
        </div>
        <div class="consult-body bg-light p-3" style="display: block;">
            <form action="{{ route('admin.contact.store') }}" method="post">
                @csrf
                <div class="mb-2">
                    <label for="message" class="form-label">Message *</label>
                    <textarea id="message" class="form-control" rows="2" name="message" required></textarea>
                </div>
                <div class="mb-2">
                    <label for="email" class="form-label">Email ID *</label>
                    <input type="email" id="email" class="form-control" name="email" required>
                </div>
                <div class="mb-2">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" class="form-control" name="phone">
                </div>
                <button type="submit" class="btn btn-primary text-white">Submit</button>
            </form>
            <p class="mt-3"><i class="fas fa-phone-alt me-2 text-primary"></i> <a href="https://wa.me/8801914284705" class="text-dark" target="_blank">+880 1914 284705</a></p>
            <p><i class="fas fa-envelope me-2 text-primary"></i> <a href="mailto:mdanwaruzzamanfca@gmail.com" class="text-dark">mdanwaruzzamanfca@gmail.com</a></p>
            <p><i class="fa fa-map-marker-alt me-2 text-primary"></i> Rupayan Karim Tower (5th Floor: A-5),</p>
            <p>80 Kakrail VIP Road, Dhaka-1000, Bangladesh.</p>
        </div>
    </div>

    <!-- WhatsApp Chat Button -->
    <a href="https://wa.me/8801914284705" class="whatsapp-chat" target="_blank" title="Chat with us on WhatsApp" style="
            position: fixed; 
            bottom: 80px; 
            right: 20px; 
            background-color: #25d366; 
            color: white; 
            padding: 10px 15px; 
            border-radius: 50%; 
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1); 
            font-size: 24px;
            z-index: 9999;
            ">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Facebook Messenger Chat Plugin -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v12.0" nonce="1yxsM0Z3"></script>
    <div class="fb-customerchat" attribution="setup_tool" page_id="YOUR_PAGE_ID">
    </div>


    <script>
        function toggleConsultPopup() {
            const body = document.querySelector('.consult-body');
            const toggleIconUp = document.querySelector('.toggle_icon_up');
            const toggleIconDown = document.querySelector('.toggle_icon_down');

            if (body.style.display === 'block') {
                // Close the content, show chevron up
                toggleIconUp.style.display = 'inline';
                toggleIconDown.style.display = 'none';
                body.style.display = 'none';
            } else {
                // Open the content, show chevron down
                toggleIconUp.style.display = 'none';
                toggleIconDown.style.display = 'inline';
                body.style.display = 'block';
            }
        }
    </script>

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


    {{-- Sweetalert JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Jquery JS --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    {{-- Bootrstrap Bundle JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Wow JS --}}
    <script src="{{ asset('/frontend/lib/wow/wow.min.js') }}"></script>
    {{-- Easing JS --}}
    <script src="{{ asset('/frontend/lib/easing/easing.min.js') }}"></script>
    {{-- Waypoints JS --}}
    <script src="{{ asset('/frontend/lib/waypoints/waypoints.min.js') }}"></script>
    {{-- Owl Carousel JS --}}
    <script src="{{ asset('/frontend/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    {{-- Main JS --}}
    <script src="{{ asset('/frontend/js/main.js') }}"></script>

</body>

</html>
