<div class="main-sidebar sidebar-style-2">

    <aside id="sidebar-wrapper">

        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}">
                <img alt="image" src="{{ asset('/favicon.svg') }}" class="header-logo" />
                <span class="logo-name">Trip Travello</span>
            </a>
        </div>

        <ul class="sidebar-menu">

            <li class="menu-header">Main</li>

            <li class="dropdown {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    <i data-feather="monitor"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.news_ticker.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>News Ticker</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.news_ticker.list') }}">News Ticker List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.banner_video.list') || request()->routeIs('admin.banner_video.edit') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Banner Video</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link {{ request()->routeIs('admin.banner_video.edit') ? 'active' : '' }}" href="{{ route('admin.banner_video.edit', 1) }}">Edit Banner Video</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.exclusive_offers.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Exclusive Offers</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.exclusive_offers.list') }}">Exclusive Offers List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.about-us.list') || request()->routeIs('admin.who-we-are.list') || request()->routeIs('admin.what-we-do.list') || request()->routeIs('admin.our-mission.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>About Us</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.about-us.list') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.about-us.list') }}">About Us</a></li>
                    <li class="{{ request()->routeIs('admin.who-we-are.list') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.who-we-are.list') }}">Who We Are?</a></li>
                    <li class="{{ request()->routeIs('admin.what-we-do.list') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.what-we-do.list') }}">What We Do?</a></li>
                    <li class="{{ request()->routeIs('admin.our-mission.list') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.our-mission.list') }}">Our Mission</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.our-team.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Our Team</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.our-team.list') }}">Our Team List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.visa.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Flights</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.flight_booking.list') }}">Flight List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.hotel.list') || request()->routeIs('admin.hotel-room.list') || request()->routeIs('admin.hotel-booking.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Hotels</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link {{ request()->routeIs('admin.hotel.list') ? 'active' : '' }}" href="{{ route('admin.hotel.list') }}">Hotel List</a></li>
                    <li><a class="nav-link {{ request()->routeIs('admin.hotel-room.list') ? 'active' : '' }}" href="{{ route('admin.hotel-room.list') }}">Hotel Room List</a></li>
                    <li><a class="nav-link {{ request()->routeIs('admin.hotel-booking.list') ? 'active' : '' }}" href="{{ route('admin.hotel-booking.list') }}">Hotel Booking List</a></li>
                </ul>
            </li>

            @php
                $airlinesActive = request()->routeIs('admin.airlines.list') || request()->routeIs('admin.airlines.add');
            @endphp
            <li class="dropdown {{ $airlinesActive ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Airlines</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link {{ request()->routeIs('admin.airlines.list') ? 'active' : '' }}" href="{{ route('admin.airlines.list') }}">Airlines List</a></li>
                    <li><a class="nav-link {{ request()->routeIs('admin.airlines.add') ? 'active' : '' }}" href="{{ route('admin.airlines.add') }}">Airline Add</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.visa.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Visa</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.visa.list') }}">Visa List</a></li>
                    <li><a class="nav-link" href="{{ route('admin.visa.confirmation.list') }}">Visa Confirmation List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.visa.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Umrah Hajj</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.umrah.hajj.edit', umrahHajj()->id) }}">Umrah Hajj List</a></li>
                    <li><a class="nav-link" href="{{ route('admin.umrah.hajj.confirmation.list') }}">Umrah Hajj Confirmation List</a></li>
                </ul>
            </li>

            @php
                $tourActive = request()->routeIs('admin.tour.package.list') || request()->routeIs('admin.tour_gallery.list') || request()->routeIs('admin.tour.package.confirmation.list');
            @endphp
            <li class="dropdown {{ $tourActive ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Tour Package</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link {{ request()->routeIs('admin.tour.package.list') ? 'active' : '' }}" href="{{ route('admin.tour.package.list') }}">Package List</a></li>
                    <li><a class="nav-link {{ request()->routeIs('admin.tour_gallery.list') ? 'active' : '' }}" href="{{ route('admin.tour_gallery.list') }}">Gallery List</a></li>
                    <li><a class="nav-link {{ request()->routeIs('admin.tour.package.confirmation.list') ? 'active' : '' }}" href="{{ route('admin.tour.package.confirmation.list') }}">Confirmation List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.contact.list') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Contact</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.contact.list') }}">Contact Message List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.setting.font-awesome') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Settings</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.setting.edit', siteSetting()->id) }}">Site Setting</a></li>
                    <li><a class="nav-link" href="{{ route('admin.popup_image.list') }}">Popup Image</a></li>
                    <li><a class="nav-link" href="{{ route('admin.breadcrumb.list') }}">Breadcrumb</a></li>
                    <li><a class="nav-link" href="{{ route('admin.setting.font-awesome') }}">FontAwesome List</a></li>
                </ul>
            </li>

        </ul>

    </aside>

</div>
