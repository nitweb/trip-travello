@extends('frontend.master')

@section('frontend_title', "Hotels in $city | Trip Travello")

@section('frontend_content')

    @php $bc = breadcrumb('hotels_available'); @endphp
    <section class="breadcrumb-area bread-bg-7" {!! breadcrumbStyle($bc) !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">Hotels in {{ $city }}</h2>
                                @if ($bc && $bc->subtitle)
                                    <p class="sec__desc text-white pt-2">{{ $bc->subtitle }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="breadcrumb-list text-end">
                            <ul class="list-items">
                                <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                <li>Hotels</li>
                                <li>{{ $city }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="card-area section--padding">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="filter-wrap margin-bottom-30px">
                        <div class="filter-top d-flex align-items-center justify-content-between pb-4">
                            <div>
                                <h3 class="title font-size-24">{{ count($hotels) }} Hotels found in {{ $city }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                @if (count($hotels) > 0)
                    @foreach ($hotels as $hotel)
                        <div class="col-lg-4 responsive-column">
                            <div class="card-item">
                                <div class="card-img">
                                    <a href="{{ route('frontend.hotel.details', $hotel->slug) }}" class="d-block">
                                        <img src="{{ asset($hotel->image) }}" alt="hotel-img" />
                                    </a>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-title">
                                        <a href="{{ route('frontend.hotel.details', $hotel->slug) }}">{{ $hotel->name }}</a>
                                    </h3>
                                    <p class="card-meta">{{ $hotel->address }}</p>
                                    <div class="card-rating">
                                        <span class="badge text-white">{{ $hotel->stars }}</span>
                                        <span class="review__text">Stars</span>
                                    </div>
                                    <div class="card-price d-flex align-items-center justify-content-between">
                                        <p>
                                            <span class="price__from">From</span>
                                            @php $minPrice = $hotel->rooms->where('is_available', true)->min('price_per_night'); @endphp
                                            @if (is_null($minPrice))
                                                <span class="price__num">N/A</span>
                                            @else
                                                <span class="price__num">৳{{ $hotel->discount_price ? $minPrice - ($minPrice * $hotel->discount_price) / 100 : $minPrice }}</span>
                                                <span class="price__text">Per night</span>
                                            @endif
                                        </p>
                                        <a href="{{ route('frontend.hotel.details', $hotel->slug) }}" class="btn-text">See
                                            details<i class="la la-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-md-12 text-center">
                        <p class="text-danger">No hotels found in {{ $city }}!</p>
                    </div>
                @endif
            </div>

        </div>
    </section>

@endsection
