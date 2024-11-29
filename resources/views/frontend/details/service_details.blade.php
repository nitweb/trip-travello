@extends('frontend.master')

@section('frontend_title', $service->title . ' | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5)), url({{ asset($service->serviceDetail->service_banner_image) }});">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="display-4 text-white mb-4 wow fadeInDown" data-wow-delay="0.1s">{{ $service->title }}</h1>
        </div>
    </div>
    <!-- Header End -->


    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row g-5">

                <div class="col-md-8 wow fadeInLeft" data-wow-delay="0.2">
                    <div class="section-title text-start custom_blog_details_left">
                        <img src="{{ asset($service->serviceDetail->service_image) }}" alt="Blog Image" class="img-fluid mb-4">
                        <h3 class="display-6 mb-3">{{ $service->title }}</h3>
                        <div class="row g-4 mb-5">
                            <div class="custom_description" style="text-align: justify;">
                                <p>{!! $service->serviceDetail->long_description !!}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 wow fadeInRight" data-wow-delay="0.4s">
                    <div class="sidebar">
                        <div class="sidebar_search widget">
                            <form>
                                <div class="form-floating">
                                    <input type="text" class="form-control bg-transparent" id="search" placeholder="Search..." name="search">
                                    <label for="search">Search...</label>
                                </div>
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                        <div class="sidebar_posts widget">
                            <h4 class="text-dark mb-4">Our Services</h4>
                            @php
                                $services_sidebar = App\Models\Service::where('status', 'active')->latest()->take(4)->get();
                            @endphp
                            @foreach ($services_sidebar as $item)
                                <div class="sidebar_post_item">
                                    <div class="sidebar_post_item_image">
                                        <a href="{{ route('frontend.service.details', $item->slug) }}"><img src="{{ asset($item->serviceDetail->service_image) }}" alt="image" class="img-fluid"></a>
                                    </div>
                                    <div class="sidebar_post_item_content">
                                        <h6><a href="{{ route('frontend.service.details', $item->slug) }}" class="text-dark">{{ $item->title }}</a></h6>
                                        <span>{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="sidebar_posts widget">
                            <h4 class="text-dark mb-4">Recent Blog</h4>
                            @php
                                $blog_sidebar = App\Models\Blog::where('status', 'active')->latest()->take(4)->get();
                            @endphp
                            @foreach ($blog_sidebar as $item)
                                <div class="sidebar_post_item">
                                    <div class="sidebar_post_item_image">
                                        <a href="{{ route('frontend.blog.details', $item->slug) }}"><img src="{{ asset($item->blogDetail->blog_image) }}" alt="image" class="img-fluid"></a>
                                    </div>
                                    <div class="sidebar_post_item_content">
                                        <h6><a href="{{ route('frontend.blog.details', $item->slug) }}" class="text-dark">{{ $item->title }}</a></h6>
                                        <span>{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
