@extends('frontend.master')

@section('frontend_title', $hotel->name . ' | Trip Travello')

@section('frontend_content')

    @php
        $discount = $hotel->discountPercent();
        $photos = $hotel->cover_image ? array_merge([$hotel->cover_image], $hotel->photos()) : $hotel->photos();
        $free = $hotel->rooms->where('is_available', true)->sum('quantity');
    @endphp

    <section class="tt-hero">
        @foreach ($photos as $photo)
            <img src="{{ asset($photo) }}" alt="{{ $hotel->name }}" class="{{ $loop->first ? 'active' : '' }}">
        @endforeach
        <div class="tt-hero-text">
            <div class="container">
                <h1 class="text-white font-size-35 font-weight-bold">{{ $hotel->name }}</h1>
                <div class="mb-2"><i class="la la-map-marker"></i> {{ $hotel->address }} <span class="tt-stars ms-2">{{ str_repeat('★', (int) $hotel->stars) }}</span></div>
                <div class="tt-chips">
                    @foreach ($hotel->amenityList() as $amenity)
                        <span class="tt-chip text-dark"><i class="la la-check"></i> {{ $amenity }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="tt-bar">
        <div class="container">
            <form class="row g-3 align-items-end" action="{{ route('frontend.hotel.details', $hotel->slug) }}">
                <div class="col-lg-5 col-6">
                    <label for="tt-in">Check-in</label>
                    <input type="date" id="tt-in" name="check_in" class="tt-input" value="{{ $checkIn->toDateString() }}" min="{{ today()->toDateString() }}">
                </div>
                <div class="col-lg-5 col-6">
                    <label for="tt-out">Check-out</label>
                    <input type="date" id="tt-out" name="check_out" class="tt-input" value="{{ $checkOut->toDateString() }}" min="{{ $checkIn->copy()->addDay()->toDateString() }}">
                </div>
                <div class="col-lg-2">
                    <button type="submit" class="tt-btn w-100"><i class="la la-refresh"></i> Update</button>
                </div>
            </form>
        </div>
    </section>

    <section class="tt-page">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="font-size-22 font-weight-bold">Available Rooms at {{ $hotel->name }}</h2>
                        <span class="tt-chip">{{ $free }} available</span>
                    </div>

                    @forelse ($hotel->rooms as $room)
                        @php
                            $price = $room->nightlyPrice($discount);
                            $image = asset($room->image ?: $hotel->photos()[0]);
                        @endphp
                        <article class="tt-card mb-3 overflow-hidden tt-room" data-id="{{ $room->id }}" data-name="{{ $room->title() }}" data-price="{{ $price }}" data-capacity="{{ $room->capacity }}" data-extra="{{ (float) $room->extra_person_price }}" data-max="{{ $room->maxPersons() }}">
                            <div class="row g-0">
                                <div class="col-md-3 position-relative">
                                    <a href="{{ $image }}" data-fancybox="rooms" data-caption="{{ $room->title() }}">
                                        <img src="{{ $image }}" alt="{{ $room->title() }}" class="tt-room-img">
                                    </a>
                                    @if ($discount > 0)
                                        <span class="tt-badge tt-off">{{ $discount }}% OFF</span>
                                    @endif
                                </div>
                                <div class="col-md-6 p-3">
                                    <h3 class="font-size-18 font-weight-bold mb-2">{{ $room->title() }}</h3>
                                    <div class="tt-chips mb-2">
                                        <span class="tt-chip">{{ ucwords($room->room_type) }}</span>
                                        <span class="tt-chip"><i class="la la-users"></i> {{ $room->capacity }} Adults</span>
                                        @if ($room->max_extra_guests)
                                            <span class="tt-chip">+{{ $room->max_extra_guests }} extra allowed</span>
                                        @endif
                                        @if ($room->breakfast_included)
                                            <span class="tt-chip"><i class="la la-coffee"></i> Breakfast</span>
                                        @endif
                                    </div>
                                    <div class="tt-chips">
                                        @foreach (array_slice($room->facilityList(), 0, 5) as $facility)
                                            <span class="tt-chip"><i class="la la-check"></i> {{ $facility }}</span>
                                        @endforeach
                                        @if (count($room->facilityList()) > 5)
                                            <span class="tt-chip">+{{ count($room->facilityList()) - 5 }} more</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3 p-3 text-md-end">
                                    @if ($discount > 0)
                                        <div class="tt-old">৳{{ number_format($room->price_per_night) }}</div>
                                    @endif
                                    <div class="tt-price">৳{{ number_format($price) }}</div>
                                    <small class="d-block mb-2">per night</small>
                                    <span class="tt-chip">{{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }}: ৳{{ number_format($price * $nights) }}</span>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between gap-2 p-3 border-top">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach (['room' => 'Room Info', 'hotel' => 'Resort Info', 'policies' => 'Policies'] as $key => $label)
                                        <button type="button" class="tt-outline" data-modal="tt-room-{{ $room->id }}" data-title="Room Details" data-open="{{ $key }}">{{ $label }}</button>
                                    @endforeach
                                </div>
                                <button type="button" class="tt-btn tt-select" {{ $room->is_available ? '' : 'disabled' }}>{{ $room->is_available ? '+ Select Room' : 'Not Available' }}</button>
                            </div>

                            <div class="tt-pick p-3 border-top" hidden>
                                <div class="d-flex flex-wrap gap-3">
                                    <label class="m-0"><i class="la la-users"></i> Persons
                                        <select class="tt-input tt-persons w-auto ms-1"></select>
                                    </label>
                                    <label class="m-0"><i class="la la-layer-group"></i> Qty
                                        <select class="tt-input tt-qty w-auto ms-1">
                                            @for ($i = 1; $i <= max((int) $room->quantity, 1); $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </label>
                                </div>
                                <strong>Total: ৳<span class="tt-room-total"></span> / night</strong>
                                <button type="button" class="tt-btn tt-add">Add to Cart</button>
                            </div>

                            <template id="tt-room-{{ $room->id }}">
                                <div class="tt-tabs">
                                    <button type="button" data-tab="room">Room Info</button>
                                    <button type="button" data-tab="hotel">Resort Info</button>
                                    <button type="button" data-tab="policies">Policies</button>
                                </div>
                                <div class="tt-pane" data-pane="room">
                                    <div class="tt-rate">
                                        <div><small>RATE PER NIGHT</small>
                                            <div class="font-size-28 font-weight-bold">৳{{ number_format($price) }}</div>
                                        </div>
                                        @if ($room->max_extra_guests)
                                            <div class="text-end"><small>EXTRA PERSON</small>
                                                <div class="font-weight-bold">+৳{{ number_format($room->extra_person_price) }} / person</div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="tt-title">Key Details</div>
                                    <div class="tt-grid">
                                        <div><small>Room type</small>{{ ucwords($room->room_type) }}</div>
                                        <div><small>Base capacity</small>{{ $room->capacity }} Adults</div>
                                        <div><small>Extra guests</small>{{ $room->max_extra_guests ? 'Up to ' . $room->max_extra_guests : 'Not allowed' }}</div>
                                        <div><small>Breakfast</small>{{ $room->breakfast_included ? 'Included' : 'Not included' }}</div>
                                        <div><small>Check-in</small>{{ $hotel->check_in_time ?: 'N/A' }}</div>
                                        <div><small>Check-out</small>{{ $hotel->check_out_time ?: 'N/A' }}</div>
                                    </div>
                                    @if ($room->facilityList())
                                        <div class="tt-title">Room Facilities</div>
                                        <div class="tt-chips">
                                            @foreach ($room->facilityList() as $facility)
                                                <span class="tt-chip"><i class="la la-check-circle"></i> {{ $facility }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="tt-pane" data-pane="hotel">
                                    <div class="tt-title">About</div>
                                    {!! $hotel->description !!}
                                </div>
                                <div class="tt-pane" data-pane="policies">
                                    @include('frontend.booking.policies')
                                </div>
                            </template>
                        </article>
                    @empty
                        <div class="tt-card p-4 text-center">No rooms added yet.</div>
                    @endforelse
                </div>

                <div class="col-lg-4">
                    <form method="post" action="{{ route('frontend.hotel.checkout.store') }}" class="tt-card tt-cart overflow-hidden">
                        @csrf
                        <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">
                        <input type="hidden" name="check_in" value="{{ $checkIn->toDateString() }}">
                        <input type="hidden" name="check_out" value="{{ $checkOut->toDateString() }}">
                        <div class="tt-head"><span><i class="la la-shopping-cart"></i> Your Selection</span><span class="tt-chip text-dark" id="tt-cart-count">0</span></div>
                        <div class="p-3">
                            <div class="tt-grid mb-3">
                                <div><small>Check-in</small>{{ $checkIn->format('d M Y') }}</div>
                                <div><small>Check-out</small>{{ $checkOut->format('d M Y') }}</div>
                            </div>
                            <div id="tt-cart-items"></div>
                            <p class="text-center py-3" id="tt-cart-empty">Select a room to start your booking</p>
                            <div class="d-flex justify-content-between border-top py-3">
                                <span>Subtotal ({{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }})</span>
                                <strong class="tt-price">৳<span id="tt-subtotal">0</span></strong>
                            </div>
                            <button type="submit" class="tt-btn w-100" id="tt-checkout" disabled>Proceed to Checkout</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <style>
        .tt-hero { position: relative; height: 340px; background: #0d233e; }
        .tt-hero > img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity .8s; }
        .tt-hero > img.active { opacity: 1; }
        .tt-hero-text { position: absolute; inset: auto 0 0; padding: 60px 0 20px; color: #fff; background: linear-gradient(transparent, rgba(13, 35, 62, .9)); }
        .tt-room-img { width: 100%; height: 100%; min-height: 180px; object-fit: cover; }
        .tt-pick { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; background: #f8fafd; }
        .tt-pick[hidden] { display: none; }
        .tt-cart { position: sticky; top: 90px; }
    </style>

    @include('frontend.booking.assets')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nights = {{ $nights }};
            const items = document.getElementById('tt-cart-items');
            const cart = new Map();
            const money = value => value.toLocaleString('en-US');

            function render() {
                let total = 0;
                items.innerHTML = '';

                cart.forEach((item, id) => {
                    total += item.price * nights;

                    const row = document.createElement('div');
                    row.className = 'd-flex justify-content-between align-items-center border-top py-2';
                    row.innerHTML = '<div><strong></strong><small class="d-block"></small></div>' +
                        '<div><span class="me-2"></span><button type="button" class="tt-outline" aria-label="Remove">&times;</button></div>' +
                        '<input type="hidden">';
                    row.querySelector('strong').textContent = item.name;
                    row.querySelector('small').textContent = item.qty + ' room(s), ' + item.persons + ' person(s)';
                    row.querySelector('span').textContent = '৳' + money(item.price * nights);

                    const input = row.querySelector('input');
                    input.name = `rooms[${id}][persons]`;
                    input.value = item.persons;

                    const qtyInput = input.cloneNode();
                    qtyInput.name = `rooms[${id}][qty]`;
                    qtyInput.value = item.qty;
                    row.appendChild(qtyInput);

                    row.querySelector('button').addEventListener('click', () => {
                        cart.delete(id);
                        render();
                    });

                    items.appendChild(row);
                });

                document.getElementById('tt-cart-count').textContent = cart.size;
                document.getElementById('tt-subtotal').textContent = money(total);
                document.getElementById('tt-cart-empty').hidden = cart.size > 0;
                document.getElementById('tt-checkout').disabled = !cart.size;

                document.querySelectorAll('.tt-room').forEach(room => {
                    room.querySelector('.tt-add').textContent = cart.has(room.dataset.id) ? 'Update Cart' : 'Add to Cart';
                });
            }

            document.querySelectorAll('.tt-room').forEach(room => {
                const pick = room.querySelector('.tt-pick');
                const persons = room.querySelector('.tt-persons');
                const qty = room.querySelector('.tt-qty');
                const price = () => room.dataset.price * qty.value +
                    Math.max(persons.value - room.dataset.capacity * qty.value, 0) * room.dataset.extra;
                const update = () => room.querySelector('.tt-room-total').textContent = money(price());

                // Persons range follows the selected quantity
                function fillPersons() {
                    const base = room.dataset.capacity * qty.value;
                    persons.innerHTML = '';

                    for (let i = base; i <= room.dataset.max * qty.value; i++) {
                        persons.add(new Option(i, i));
                    }

                    update();
                }

                fillPersons();
                qty.addEventListener('change', fillPersons);
                persons.addEventListener('change', update);
                room.querySelector('.tt-select').addEventListener('click', () => {
                    pick.hidden = !pick.hidden;
                    update();
                });
                room.querySelector('.tt-add').addEventListener('click', () => {
                    cart.set(room.dataset.id, {
                        name: room.dataset.name,
                        persons: persons.value,
                        qty: qty.value,
                        price: price()
                    });
                    render();
                });
            });

            // Hero slider, 3s
            const slides = document.querySelectorAll('.tt-hero > img');
            let slide = 0;

            if (slides.length > 1) {
                setInterval(() => {
                    slides[slide].classList.remove('active');
                    slide = (slide + 1) % slides.length;
                    slides[slide].classList.add('active');
                }, 3000);
            }
        });
    </script>

@endsection
