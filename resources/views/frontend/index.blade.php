@extends('frontend.master')

@section('frontend_title', 'Home | Trip Travello')

@section('frontend_content')

    {{-- ############### Hero Wrapper ############### --}}
    @include('frontend.home.hero_wrapper')

    {{-- ############### Exclusive Offers ############### --}}
    @include('frontend.home.exclusive_offers')

    {{-- ############### Explore Bangladesh ############### --}}
    {{-- @include('frontend.home.explore_bangladesh') --}}

    {{-- ############### Search Top Airlines ############### --}}
    {{-- @include('frontend.home.search_top_airlines') --}}

    {{-- ############### Most Popular Destinations ############### --}}
    @include('frontend.home.most_popular_destinations')

    {{-- ############### Top Domestic & International Routes ############### --}}
    {{-- @include('frontend.home.top_domestic_international_routes') --}}

    {{-- ############### Visa Area ############### --}}
    @include('frontend.home.visa_area')

    <div class="section-block"></div>

    {{-- ############### Round Trip ############### --}}
    {{-- @include('frontend.home.round_trip') --}}

    {{-- ############### Hotel Area ############### --}}
    @include('frontend.home.hotel_area')

    {{-- ############### Destination Area ############### --}}
    {{-- @include('frontend.home.destination_area') --}}

    {{-- ############### Car Area ############### --}}
    {{-- @include('frontend.home.car_area') --}}

    {{-- ############### Testimonial Area ############### --}}
    {{-- @include('frontend.home.testimonial_area') --}}

    {{-- ############### CTA Area ############### --}}
    {{-- @include('frontend.home.cta_area') --}}

    {{-- ############### Blog Area ############### --}}
    {{-- @include('frontend.home.blog_area') --}}

    {{-- ############### Mobile Area ############### --}}
    {{-- @include('frontend.home.mobile_area') --}}

    {{-- ############### Client Logo ############### --}}
    {{-- @include('frontend.home.client_logo') --}}

@endsection
