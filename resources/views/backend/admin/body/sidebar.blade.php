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

            <li class="dropdown {{ request()->routeIs('admin.customer.*') ? 'active' : '' }}">
                <a href="{{ route('admin.customer.list') }}" class="nav-link">
                    <i data-feather="users"></i>
                    <span>Customers</span>
                </a>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.news_ticker.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>News Ticker</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.news_ticker.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.news_ticker.list') }}">News Ticker List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.banner_video.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Banner Video</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.banner_video.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.banner_video.edit', 1) }}">Edit Banner Video</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.exclusive_offers.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Exclusive Offers</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.exclusive_offers.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.exclusive_offers.list') }}">Exclusive Offers List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.about-us.*', 'admin.who-we-are.*', 'admin.what-we-do.*', 'admin.our-mission.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>About Us</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.about-us.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.about-us.list') }}">About Us</a></li>
                    <li class="{{ request()->routeIs('admin.who-we-are.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.who-we-are.list') }}">Who We Are?</a></li>
                    <li class="{{ request()->routeIs('admin.what-we-do.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.what-we-do.list') }}">What We Do?</a></li>
                    <li class="{{ request()->routeIs('admin.our-mission.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.our-mission.list') }}">Our Mission</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.our-team.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Our Team</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.our-team.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.our-team.list') }}">Our Team List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.flight_booking.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Flights</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.flight_booking.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.flight_booking.list') }}">Flight List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.hotel.*', 'admin.hotel-room.*', 'admin.hotel-booking.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Hotels</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.hotel.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.hotel.list') }}">Hotel List</a></li>
                    <li class="{{ request()->routeIs('admin.hotel-room.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.hotel-room.list') }}">Hotel Room List</a></li>
                    <li class="{{ request()->routeIs('admin.hotel-booking.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.hotel-booking.list') }}">Hotel Booking List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.airlines.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Airlines</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.airlines.list', 'admin.airlines.edit') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.airlines.list') }}">Airlines List</a></li>
                    <li class="{{ request()->routeIs('admin.airlines.add') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.airlines.add') }}">Airline Add</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.visa.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Visa</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.visa.list', 'admin.visa.add', 'admin.visa.edit') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.visa.list') }}">Visa List</a></li>
                    <li class="{{ request()->routeIs('admin.visa.confirmation.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.visa.confirmation.list') }}">Visa Confirmation List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.umrah.hajj.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Umrah Hajj</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.umrah.hajj.edit') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.umrah.hajj.edit', umrahHajj()->id) }}">Umrah Hajj List</a></li>
                    <li class="{{ request()->routeIs('admin.umrah.hajj.confirmation.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.umrah.hajj.confirmation.list') }}">Umrah Hajj Confirmation List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.tour.package.*', 'admin.tour_gallery.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Tour Package</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.tour.package.list', 'admin.tour.package.add', 'admin.tour.package.edit') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.tour.package.list') }}">Package List</a></li>
                    <li class="{{ request()->routeIs('admin.tour_gallery.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.tour_gallery.list') }}">Gallery List</a></li>
                    <li class="{{ request()->routeIs('admin.tour.package.confirmation.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.tour.package.confirmation.list') }}">Confirmation List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Contact</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.contact.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.contact.list') }}">Contact Message List</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.setting.*', 'admin.popup_image.*', 'admin.breadcrumb.*') ? 'active' : '' }}">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="list"></i>
                    <span>Settings</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('admin.setting.edit') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.setting.edit', siteSetting()->id) }}">Site Setting</a></li>
                    <li class="{{ request()->routeIs('admin.popup_image.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.popup_image.list') }}">Popup Image</a></li>
                    <li class="{{ request()->routeIs('admin.breadcrumb.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.breadcrumb.list') }}">Breadcrumb</a></li>
                    <li class="{{ request()->routeIs('admin.setting.font-awesome', 'admin.setting.search-icons') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.setting.font-awesome') }}">FontAwesome List</a></li>
                </ul>
            </li>

            <li class="{{ request()->routeIs('admin.cache.*') ? 'active' : '' }}">
                <a href="{{ route('admin.cache.index') }}" class="nav-link">
                    <i data-feather="refresh-cw"></i>
                    <span>Clear Cache</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                <a href="{{ route('admin.analytics.index') }}" class="nav-link">
                    <i data-feather="bar-chart-2"></i>
                    <span>Site Analytics</span>
                </a>
            </li>

        </ul>

    </aside>

</div>
