@extends('frontend.master')

@section('frontend_title', 'Home | Trip Travello')

@section('frontend_content')

    {{-- ############### News Ticker ############### --}}
    <div class="acme-news-ticker">
        <div class="acme-news-ticker-label">Breaking News:</div>
        <div class="acme-news-ticker-box">
            <ul class="my-news-ticker">
                @foreach ($news_ticker as $item)
                    <li><a href="{{ $item->ticker_link }}">{{ $item->ticker_title }}</a></li>
                @endforeach
            </ul>
        </div>
        {{-- <div class="acme-news-ticker-controls acme-news-ticker-horizontal-controls">
            <button class="acme-news-ticker-pause"></button>
        </div> --}}
    </div>

    <div style="margin: 25px 0"></div>

    {{-- ############### Hero Wrapper ############### --}}
    @include('frontend.home.hero_wrapper')

    {{-- ############### Exclusive Offers ############### --}}
    @include('frontend.home.exclusive_offers')

    {{-- ############### Most Popular Destinations ############### --}}
    @include('frontend.home.most_popular_destinations')

    {{-- ############### Visa Area ############### --}}
    @include('frontend.home.visa_area')

    <div class="section-block"></div>

    {{-- ############### Hotel Area ############### --}}
    @include('frontend.home.hotel_area')

    {{-- ############### Search Top Airlines ############### --}}
    {{-- @include('frontend.home.search_top_airlines') --}}

@endsection
