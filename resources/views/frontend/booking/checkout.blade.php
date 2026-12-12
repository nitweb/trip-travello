@extends('frontend.master')

@section('frontend_title', 'Checkout | Trip Travello')

@section('frontend_content')

    <section class="tt-page">
        <div class="container">
            <h1 class="font-size-28 font-weight-bold mb-4">Confirm Hotel Booking</h1>
            <form method="post" action="{{ route('frontend.hotel.checkout.confirm') }}" class="row g-4">
                @csrf
                <div class="col-lg-7">
                    <div class="tt-card p-4">
                        <h3 class="font-size-20 font-weight-bold mb-3">Your Personal Information</h3>
                        @foreach (['Name' => Auth::user()->name, 'Email' => Auth::user()->email, 'Phone' => Auth::user()->phone, 'Address' => Auth::user()->address] as $label => $value)
                            <div class="mb-3">
                                <label class="d-block">{{ $label }}</label>
                                <input type="text" class="tt-input" value="{{ $value }}" readonly>
                            </div>
                        @endforeach
                        <button type="submit" class="tt-btn w-100">Confirm Booking</button>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="tt-card p-4">
                        <img src="{{ asset($hotel->photos()[0]) }}" alt="{{ $hotel->name }}" class="w-100 rounded mb-3">
                        <h3 class="font-size-20 font-weight-bold">{{ $hotel->name }}</h3>
                        <p>{{ $hotel->address }}</p>
                        <div class="tt-grid my-3">
                            <div><small>Check-in</small>{{ $checkIn->format('d M Y') }}</div>
                            <div><small>Check-out</small>{{ $checkOut->format('d M Y') }}</div>
                        </div>
                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between border-top py-2">
                                <div>
                                    <strong>{{ $item['room']->title() }} × {{ $item['qty'] }}</strong>
                                    <small class="d-block">{{ $item['persons'] }} person(s) · {{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }}</small>
                                </div>
                                <strong>৳{{ number_format($item['total']) }}</strong>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between border-top pt-3">
                            <strong>Total Price</strong>
                            <span class="tt-price">৳{{ number_format($total) }}</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    @include('frontend.booking.assets')

@endsection
