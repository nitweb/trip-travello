@extends('frontend.master')

@section('frontend_title', 'Our Team | Trip Travello')

@section('frontend_content')

    {{-- ############### Breadcrumb Area ############### --}}
    @php $bc = breadcrumb('our_team'); @endphp
    <section class="breadcrumb-area bread-bg-5" {!! breadcrumbStyle($bc) !!}>
        <div class="breadcrumb-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="breadcrumb-content">
                            <div class="section-heading">
                                <h2 class="sec__title text-white">{{ $bc->title ?? 'Our Team' }}</h2>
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
                                <li>{{ $bc->title ?? 'Our Team' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bread-svg-box">
            <svg class="bread-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
                <polygon points="100 0 50 10 0 0 0 10 100 10"></polygon>
            </svg>
        </div>
        <!-- end bread-svg -->
    </section>

    {{-- ############### Our Team ############### --}}
    <section class="info-area padding-top-50px padding-bottom-60px text-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading">
                        <h2 class="sec__title">Our Dedicated Team</h2>
                    </div>
                </div>
            </div>
            <div class="row padding-top-100px">
                @foreach ($team as $item)
                    <div class="col-lg-4 responsive-column">
                        <div class="card-item team-card">
                            <div class="card-img">
                                <img src="{{ asset($item->team_image) }}" alt="team-img" />
                            </div>
                            <div class="card-body">
                                <h3 class="card-title">{{ $item->name }}</h3>
                                <p class="card-meta">{{ $item->designation }}</p>
                                <ul class="social-profile padding-top-20px pb-2">
                                    <li>
                                        <a href="#!"><i class="lab la-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#!"><i class="lab la-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#!"><i class="lab la-instagram"></i></a>
                                    </li>
                                    <li>
                                        <a href="#!"><i class="lab la-linkedin-in"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>


@endsection
