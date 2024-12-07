<header class="header-area">

    <div class="header-menu-wrapper padding-right-100px padding-left-100px">
        <div class="container-fluid">
            <div class="row">

                <div class="col-lg-12">
                    <div class="menu-wrapper">
                        <a href="#" class="down-button"><i class="la la-angle-down"></i></a>

                        <div class="logo">
                            <a href="{{ route('frontend.index') }}"><img src="{{ asset('/frontend/images/logo.png') }}" width="150" alt="logo" /></a>
                            <div class="menu-toggler">
                                <i class="la la-bars"></i>
                                <i class="la la-times"></i>
                            </div>
                        </div>

                        <div class="main-menu-content">
                            <nav>
                                <ul>
                                    <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                    <li><a href="{{ route('frontend.about.us') }}">About Us</a></li>
                                    <li><a href="{{ route('frontend.flight') }}">Flight</a></li>
                                    <li><a href="{{ route('frontend.hotel') }}">Hotel</a></li>
                                    <li>
                                        <a href="#">Visa <i class="la la-angle-down"></i></a>
                                        <ul class="dropdown-menu-item">
                                            <li><a href="{{ route('frontend.visa.tourist') }}">Tourist Visa</a></li>
                                            <li><a href="{{ route('frontend.visa.student') }}">Student Visa</a></li>
                                            <li><a href="{{ route('frontend.visa.work.permit') }}">Work Permit Visa</a></li>
                                            <li><a href="{{ route('frontend.visa.medical') }}">Medical Visa</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ route('frontend.blog') }}">News</a></li>
                                    <li><a href="{{ route('frontend.contact.us') }}">Contact Us</a></li>
                                </ul>
                            </nav>
                        </div>
                        <div class="nav-btn">
                            <a href="#" class="theme-btn theme-btn-small theme-btn-transparent me-1" data-bs-toggle="modal" data-bs-target="#signupPopupForm">Sign Up</a>
                            <a href="#" class="theme-btn theme-btn-small" data-bs-toggle="modal" data-bs-target="#loginPopupForm">Login</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</header>
