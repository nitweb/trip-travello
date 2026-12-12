@extends('frontend.master')

@section('frontend_title', "Hotels in $city | Trip Travello")

@section('frontend_content')

    @php
        $dates = ['check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString()];

        $list = $hotels->map(function ($hotel) {
            $available = $hotel->rooms->where('is_available', true);
            $base = $available->min('price_per_night');

            return [
                'hotel' => $hotel,
                'free' => (int) $available->sum('quantity'),
                'base' => $base,
                'price' => is_null($base) ? 0 : round($base * (100 - $hotel->discountPercent()) / 100, 2),
            ];
        });

        $maxPrice = (int) ceil($list->max('price') ?: 0);
    @endphp

    <section class="tt-bar">
        <div class="container">
            <form class="row g-3 align-items-end" id="tt-search">
                <div class="col-lg-4">
                    <label for="tt-city">Destination</label>
                    <select id="tt-city" class="tt-input">
                        @foreach ($cities as $name)
                            <option value="{{ route('frontend.hotels.available', ['city' => $name]) }}" {{ strcasecmp($name, $city) === 0 ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-6">
                    <label for="tt-in">Check-in</label>
                    <input type="date" id="tt-in" name="check_in" class="tt-input" value="{{ $dates['check_in'] }}" min="{{ today()->toDateString() }}">
                </div>
                <div class="col-lg-3 col-6">
                    <label for="tt-out">Check-out</label>
                    <input type="date" id="tt-out" name="check_out" class="tt-input" value="{{ $dates['check_out'] }}" min="{{ $checkIn->copy()->addDay()->toDateString() }}">
                </div>
                <div class="col-lg-2">
                    <button type="submit" class="tt-btn w-100"><i class="la la-search"></i> Search</button>
                </div>
            </form>
        </div>
    </section>

    <section class="tt-page">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
                <div><a href="{{ route('frontend.index') }}">Home</a> / <strong>{{ $city }}</strong></div>
                <div class="tt-chips">
                    <span class="tt-chip"><i class="la la-map-marker"></i> {{ $city }}</span>
                    <span class="tt-chip">{{ $checkIn->format('d M') }}</span>
                    <span class="tt-chip">{{ $checkOut->format('d M') }}</span>
                    <span class="tt-chip"><i class="la la-moon"></i> {{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }}</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3">
                    <div class="tt-card p-3">
                        <div class="d-flex justify-content-between">
                            <strong>FILTERS</strong>
                            <button type="button" class="tt-outline" id="tt-reset">Reset all</button>
                        </div>
                        <div class="tt-title">Availability</div>
                        <label class="d-block"><input type="checkbox" id="tt-available"> Available only</label>
                        <div class="tt-title">Price per night</div>
                        <input type="range" id="tt-price" class="w-100" min="0" max="{{ $maxPrice }}" value="{{ $maxPrice }}">
                        <div class="d-flex justify-content-between"><small>৳0</small><strong>৳<span id="tt-price-value">{{ number_format($maxPrice) }}</span></strong></div>
                        <div class="tt-title">Hotel stars</div>
                        @foreach ($hotels->pluck('stars')->filter()->unique()->sortDesc() as $star)
                            <label class="d-flex justify-content-between">
                                <span><input type="checkbox" class="tt-star" value="{{ $star }}"> {{ $star }} Star</span>
                                <span class="tt-chip">{{ $hotels->where('stars', $star)->count() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div><strong id="tt-count">{{ $hotels->count() }}</strong> properties in {{ $city }}</div>
                        <select id="tt-sort" class="tt-input w-auto" aria-label="Sort by">
                            <option value="recommended">Recommended</option>
                            <option value="low">Price: Low to High</option>
                            <option value="high">Price: High to Low</option>
                            <option value="stars">Stars</option>
                        </select>
                    </div>

                    <div id="tt-list">
                        @foreach ($list as $index => $row)
                            @php
                                $hotel = $row['hotel'];
                                $photos = $hotel->photos();
                                $url = route('frontend.hotel.details', ['slug' => $hotel->slug] + $dates);
                            @endphp
                            <article class="tt-card tt-item mb-3 overflow-hidden" data-index="{{ $index }}" data-price="{{ $row['price'] }}" data-stars="{{ $hotel->stars }}" data-free="{{ $row['free'] }}">
                                <div class="row g-0">
                                    <div class="col-md-4 position-relative tt-photos">
                                        @foreach ($photos as $photo)
                                            <a href="{{ asset($photo) }}" data-fancybox="hotel-{{ $hotel->id }}" class="tt-photo {{ $loop->first ? 'active' : '' }}">
                                                <img src="{{ asset($photo) }}" alt="{{ $hotel->name }}" loading="lazy">
                                            </a>
                                        @endforeach
                                        @if ($hotel->discountPercent() > 0)
                                            <span class="tt-badge tt-off">{{ $hotel->discountPercent() }}% OFF</span>
                                        @endif
                                        @if ($row['free'])
                                            <span class="tt-badge tt-free">{{ $row['free'] }} {{ \Illuminate\Support\Str::plural('room', $row['free']) }} free</span>
                                        @endif
                                    </div>
                                    <div class="col-md-5 p-3">
                                        <h3 class="font-size-20 font-weight-bold mb-1"><a href="{{ $url }}">{{ $hotel->name }}</a></h3>
                                        <div class="mb-1"><i class="la la-map-marker"></i> {{ $hotel->address }}</div>
                                        <div class="tt-stars mb-2">{{ str_repeat('★', (int) $hotel->stars) }}</div>
                                        <div class="tt-chips mb-3">
                                            @foreach (array_slice($hotel->amenityList(), 0, 4) as $amenity)
                                                <span class="tt-chip"><i class="la la-check"></i> {{ $amenity }}</span>
                                            @endforeach
                                        </div>
                                        <button type="button" class="tt-outline" data-modal="tt-hotel-{{ $hotel->id }}" data-title="{{ $hotel->name }}" data-open="policies"><i class="la la-clock"></i> Check-in/out &amp; Cancellation</button>
                                        <template id="tt-hotel-{{ $hotel->id }}">
                                            @include('frontend.booking.policies')
                                        </template>
                                    </div>
                                    <div class="col-md-3 p-3 d-flex flex-column justify-content-between text-md-end">
                                        <div class="{{ $row['free'] ? 'text-success' : 'text-danger' }} font-weight-bold">{{ $row['free'] ? 'Available' : 'Not available' }}</div>
                                        <div class="my-2">
                                            @if ($row['free'])
                                                @if ($hotel->discountPercent() > 0)
                                                    <div class="tt-old">৳{{ number_format($row['base']) }}</div>
                                                @endif
                                                <div class="tt-price">৳{{ number_format($row['price']) }}</div>
                                                <small>per night</small>
                                            @endif
                                        </div>
                                        <a href="{{ $url }}" class="tt-btn">Book Now <i class="la la-arrow-right"></i></a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="tt-card p-4 text-center" id="tt-empty" {{ $hotels->count() ? 'hidden' : '' }}>No hotels found.</div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .tt-photos { min-height: 220px; }
        .tt-photo { position: absolute; inset: 0; opacity: 0; pointer-events: none; transition: opacity .5s; }
        .tt-photo.active { opacity: 1; pointer-events: auto; }
        .tt-photo img { width: 100%; height: 100%; object-fit: cover; }
    </style>

    @include('frontend.booking.assets')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const list = document.getElementById('tt-list');
            const items = Array.from(list.children);
            const price = document.getElementById('tt-price');
            const available = document.getElementById('tt-available');
            const sort = document.getElementById('tt-sort');
            const stars = Array.from(document.querySelectorAll('.tt-star'));

            function apply() {
                const selected = stars.filter(el => el.checked).map(el => el.value);
                let count = 0;

                items.slice().sort((a, b) => {
                    if (sort.value === 'low') return a.dataset.price - b.dataset.price;
                    if (sort.value === 'high') return b.dataset.price - a.dataset.price;
                    if (sort.value === 'stars') return b.dataset.stars - a.dataset.stars;
                    return a.dataset.index - b.dataset.index;
                }).forEach(item => {
                    const show = Number(item.dataset.price) <= Number(price.value) &&
                        (!available.checked || Number(item.dataset.free) > 0) &&
                        (!selected.length || selected.includes(item.dataset.stars));

                    item.hidden = !show;
                    count += show ? 1 : 0;
                    list.appendChild(item);
                });

                document.getElementById('tt-count').textContent = count;
                document.getElementById('tt-empty').hidden = count > 0;
                document.getElementById('tt-price-value').textContent = Number(price.value).toLocaleString('en-US');
            }

            [price, available, sort, ...stars].forEach(el => el.addEventListener('input', apply));

            document.getElementById('tt-reset').addEventListener('click', () => {
                price.value = price.max;
                available.checked = false;
                stars.forEach(el => el.checked = false);
                sort.value = 'recommended';
                apply();
            });

            document.getElementById('tt-search').addEventListener('submit', event => {
                event.preventDefault();
                const dates = new URLSearchParams(new FormData(event.target));
                window.location = document.getElementById('tt-city').value + '?' + dates;
            });

            // Card photo slider, 3s
            setInterval(() => {
                document.querySelectorAll('.tt-photos').forEach(box => {
                    const photos = box.querySelectorAll('.tt-photo');
                    if (photos.length < 2) return;

                    const current = Array.from(photos).findIndex(el => el.classList.contains('active'));
                    photos[current].classList.remove('active');
                    photos[(current + 1) % photos.length].classList.add('active');
                });
            }, 3000);
        });
    </script>

@endsection
