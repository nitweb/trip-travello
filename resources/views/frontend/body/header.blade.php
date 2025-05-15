<header class="header-area">
    <div class="header-top-bar padding-right-100px padding-left-100px d-lg-none">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="header-top-content">
                        <div class="header-left">
                            <ul class="list-items">
                                <li>
                                    <a href="tel:+8801731955666"><i class="la la-phone me-1"></i>+880 1731 955666</a>
                                </li>
                                <li>
                                    <a href="mailto:info@triptravello.com"><i class="la la-envelope me-1"></i>info@triptravello.com</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="header-top-content">
                        <div class="header-right d-flex align-items-center justify-content-end">
                            <div class="header-right-action">
                                @auth
                                    <div class="dropdown d-flex align-items-center">
                                        <a href="#" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                            <span style="background-image: url({{ asset(auth()->user()->thumbnail) }}); background-size: cover; background-position: center; display: inline-block; width: 40px; height: 40px; border-radius: 50%;"></span>
                                            <span class="ms-2">{{ auth()->user()->name }}</span>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('user.profile') }}">Profile Dashboard</a></li>
                                            <li>
                                                <form action="{{ route('user.logout') }}" method="POST" class="userLogout">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">Logout</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                @else
                                    <a href="#" class="theme-btn theme-btn-small theme-btn-transparent me-1" data-bs-toggle="modal" data-bs-target="#signupPopupForm">Sign Up</a>
                                    <a href="#" class="theme-btn theme-btn-small" data-bs-toggle="modal" data-bs-target="#loginPopupForm">Login</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-menu-wrapper padding-right-100px padding-left-100px">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="menu-wrapper container">
                        <a href="#" class="down-button"><i class="la la-angle-down"></i></a>

                        <div class="logo">
                            <a href="{{ route('frontend.index') }}"><img src="{{ asset(siteSetting()->header_logo) }}" width="150" alt="Header Logo" /></a>
                            <div class="menu-toggler">
                                <i class="la la-bars"></i>
                                <i class="la la-times"></i>
                            </div>
                        </div>

                        <div class="main-menu-content">
                            <nav>
                                <ul>
                                    <li class="{{ request()->routeIs('frontend.index') ? 'active' : '' }}"><a href="{{ route('frontend.index') }}">Home</a></li>
                                    <li class="{{ request()->routeIs('frontend.about.us') || request()->routeIs('frontend.team.list') ? 'active' : '' }}">
                                        <a href="{{ route('frontend.about.us') }}">About Us</a>
                                        <ul class="dropdown-menu-item">
                                            <li><a href="{{ route('frontend.about.us') }}">About Us</a></li>
                                            <li><a href="{{ route('frontend.team.list') }}">Our Team</a></li>
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('frontend.flight') ? 'active' : '' }}"><a href="{{ route('frontend.flight') }}">Flight</a></li>
                                    <li class="{{ request()->routeIs('frontend.hotel') ? 'active' : '' }}"><a href="{{ route('frontend.hotel') }}">Hotel</a></li>
                                    <li class="{{ request()->routeIs('frontend.visa') ? 'active' : '' }}">
                                        <a href="{{ route('frontend.visa') }}">Visa</a>
                                        <ul class="dropdown-menu-item">
                                            <li><a href="{{ route('frontend.visa') }}">Tourist Visa</a></li>
                                            <li><a href="{{ route('frontend.visa') }}">Student Visa</a></li>
                                            <li><a href="{{ route('frontend.visa') }}">Work Permit Visa</a></li>
                                            <li><a href="{{ route('frontend.visa') }}">Medical Visa</a></li>
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('frontend.umrah.hajj') ? 'active' : '' }}">
                                        <a href="{{ route('frontend.umrah.hajj') }}">Umrah Hajj</a>
                                    </li>
                                    <li class="{{ request()->routeIs('frontend.tour.package') ? 'active' : '' }}">
                                        <a href="{{ route('frontend.tour.package') }}">Tour Package</a>
                                    </li>
                                    <li class="{{ request()->routeIs('frontend.contact.us') ? 'active' : '' }}"><a href="{{ route('frontend.contact.us') }}">Contact Us</a></li>
                                </ul>
                            </nav>
                        </div>

                        <div class="nav-btn">
                            @auth
                                <div class="dropdown d-flex align-items-center">
                                    <a href="#" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span style="background-image: url({{ asset(auth()->user()->thumbnail) }}); background-size: cover; background-position: center; display: inline-block; width: 40px; height: 40px; border-radius: 50%;"></span>
                                        <span class="ms-2">{{ auth()->user()->name }}</span>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('user.profile') }}">Profile Dashboard</a></li>
                                        <li>
                                            <form action="{{ route('user.logout') }}" method="POST" class="userLogout">
                                                @csrf
                                                <button type="submit" class="dropdown-item">Logout</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @else
                                <a href="#" class="theme-btn theme-btn-small theme-btn-transparent me-1" data-bs-toggle="modal" data-bs-target="#signupPopupForm">Sign Up</a>
                                <a href="#" class="theme-btn theme-btn-small theme-btn-transparent" data-bs-toggle="modal" data-bs-target="#loginPopupForm">Login</a>
                            @endauth
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>
