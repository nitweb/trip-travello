<!-- Navbar & Hero Start -->
<div class="container-fluid position-relative p-0">

    <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">

        <a href="{{ route('frontend.index') }}" class="navbar-brand p-0">
            <img src="{{ asset(siteSetting()->header_logo ? siteSetting()->header_logo : 'frontend/img/logo.png') }}" alt="Logo" width="250" height="150" loading="lazy">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">

            <div class="row">

                <div class="col-md-12">
                    <div class="custom_topbar">
                        <a href="mailto:ceo@mazamanca.com" class="text-dark" style="margin-left: 20px;"><i class="fas fa-envelope text-primary me-2"></i>ceo@mazamanca.com</a>
                        <a href="mailto:mdanwaruzzamanfca@gmail.com" class="text-dark me-4" style="margin-left: 20px;"><i class="fas fa-envelope text-primary me-2"></i>mdanwaruzzamanfca@gmail.com</a>
                        <a href="https://wa.me/+8801914284705" class="text-dark me-4" target="_blank"><i class="fas fa-phone-alt text-primary me-2"></i>+880 1914 284705</a>
                        <a href="{{ route('frontend.team.list') }}" class="text-dark me-4">Our Team</a>
                        <a href="{{ route('frontend.blog.list') }}" class="text-dark me-4">News and Articles</a>
                        <a href="{{ route('frontend.career.list') }}" class="text-dark me-4">Career</a>
                        {{-- <a href="#!" class="text-dark me-4">LMS</a> --}}
                        <a href="{{ route('frontend.contact-us') }}" class="text-dark me-4">Contact Us</a>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="navbar-nav ms-auto py-0">
                        <div class="nav-item dropdown">
                            <a href="{{ url('/') }}" class="nav-link {{ request()->routeIs('frontend.index') ? 'active' : '' }}">Home</a>
                        </div>

                        @php
                            $categories = App\Models\ServiceCategory::skip(1)->take(5)->get();
                        @endphp

                        @foreach ($categories as $category)
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">{{ $category->name }}</a>
                                <div class="dropdown-menu m-0" style="width: 350px; max-height: 300px; overflow-y: scroll; right: 0; overflow-x: scroll;">
                                    @php
                                        $services = App\Models\Service::where('status', 'active')
                                            ->where('category_id', $category->id)
                                            ->get();
                                    @endphp

                                    @foreach ($services as $item)
                                        <a href="{{ route('frontend.service.details', $item->slug) }}" class="dropdown-item">{{ $item->title ?? 'No Category' }}</strong></a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="col-md-12">
                    <div class="navbar-nav ms-auto py-0">
                        @php
                            $categories = App\Models\ServiceCategory::skip(6)->take(6)->get();
                        @endphp

                        @foreach ($categories as $category)
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">{{ $category->name }}</a>
                                <div class="dropdown-menu m-0" style="width: 410px; max-height: 300px; overflow-y: scroll; right: 0; overflow-x: scroll;">
                                    @php
                                        $services = App\Models\Service::where('status', 'active')
                                            ->where('category_id', $category->id)
                                            ->get();
                                    @endphp

                                    @foreach ($services as $item)
                                        <a href="{{ route('frontend.service.details', $item->slug) }}" class="dropdown-item">{{ $item->title ?? 'No Category' }}</strong></a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>

    </nav>

</div>
<!-- Navbar & Hero End -->
