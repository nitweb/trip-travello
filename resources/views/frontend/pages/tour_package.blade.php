@extends('frontend.master')

@section('frontend_title', 'Tour Package | Trip Travello')

@section('frontend_content')

    @php $bc = breadcrumb('tour_package'); @endphp
    <section class="breadcrumb-area bread-bg" {!! breadcrumbStyle($bc) !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'Tour Package' }}</h2>
                                @if ($bc && $bc->subtitle)
                                    <p class="sec__desc text-white pt-2">{{ $bc->subtitle }}</p>
                                @endif
                            </div>
                        </div>
                        <!-- end breadcrumb-content -->
                    </div>
                    <!-- end col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="breadcrumb-list text-end">
                            <ul class="list-items">
                                <li><a href="{{ route('frontend.index') }}">Home</a></li>
                                <li>{{ $bc->title ?? 'Tour Package' }}</li>
                            </ul>
                        </div>
                        <!-- end breadcrumb-list -->
                    </div>
                    <!-- end col-lg-6 -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end breadcrumb-wrap -->
        <div class="bread-svg-box">
            <svg class="bread-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
                <polygon points="100 0 50 10 0 0 0 10 100 10"></polygon>
            </svg>
        </div>
        <!-- end bread-svg -->
    </section>



    <section class="card-area section--padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="filter-wrap margin-bottom-30px">
                        <div class="filter-top d-flex align-items-center justify-content-between pb-4">
                            <div>
                                <h3 class="title font-size-24">{{ $tour_package->count() }} Tour Packages found</h3>
                            </div>
                        </div>
                    </div>
                    <!-- end filter-wrap -->
                </div>
                <!-- end col-lg-12 -->
            </div>
            <!-- end row -->
            <div class="row">

                @if (count($tour_package) > 0)
                    @foreach ($tour_package as $item)
                        <div class="col-lg-4 responsive-column">
                            <div class="card-item">
                                <div class="card-img">
                                    <a href="{{ route('frontend.tour.package.details', $item->slug) }}" class="d-block">
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->name }}"  class="img-fluid" style="height: 376px;"/>
                                    </a>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-title">
                                        <a href="{{ route('frontend.tour.package.details', $item->slug) }}">{{ $item->name }}</a>
                                    </h3>
                                    <p class="card-meta">{{ $item->address }}</p>
                                    <div class="card-price d-flex align-items-center justify-content-between">
                                        <p>
                                            <span class="price__from">Price</span>
                                            <span class="price__num">৳ {{ $item->total_price }}</span>
                                        </p>
                                        <span class="tour-hour"><i class="la la-clock-o me-1"></i>{{ $item->day }}</span>
                                    </div>
                                </div>
                            </div>
                            <!-- end card-item -->
                        </div>
                    @endforeach
                @else
                    <div class="col-md-12 text-center">
                        <p class="text-danger">No item found!</p>
                    </div>
                @endif

            </div>
        </div>
    </section>

@endsection
