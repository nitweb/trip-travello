@extends('backend.admin.master')

@section('admin_title', $title)

@section('admin_content')
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-lg-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="{{ $customer->avatar_url }}" alt="{{ $customer->name }}" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover; border: 1px solid #e3e6ea;">
                                <h5 class="mb-1">{{ $customer->name }}</h5>
                                @if ($customer->status == 'active')
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><strong>Phone:</strong> {{ $customer->phone ?? '-' }}</li>
                                <li class="list-group-item"><strong>Email:</strong> {{ $customer->email }}</li>
                                <li class="list-group-item"><strong>Address:</strong> {{ $customer->address ?? '-' }}</li>
                                <li class="list-group-item"><strong>Registered:</strong> {{ optional($customer->created_at)->format('d M Y, h:i A') }}</li>
                                <li class="list-group-item"><strong>Flight Bookings:</strong> {{ $customer->flightBookings->count() }}</li>
                                <li class="list-group-item"><strong>Hotel Bookings:</strong> {{ $customer->hotelBookings->count() }}</li>
                            </ul>
                            <div class="card-body">
                                <a href="{{ route('admin.customer.list') }}" class="btn btn-outline-dark w-100"><i class="fas fa-arrow-left"></i> Back to Customers</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-8">
                        <div class="card">
                            <div class="card-header"><h4>Flight Bookings</h4></div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>From</th>
                                                <th>To</th>
                                                <th>Departing</th>
                                                <th>Returning</th>
                                                <th>Passengers</th>
                                                <th>Coach</th>
                                                <th>Status</th>
                                                <th>Booked</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($customer->flightBookings as $item)
                                                <tr>
                                                    <td>{{ $item->flying_from }}</td>
                                                    <td>{{ $item->flying_to }}</td>
                                                    <td>{{ $item->departing }}</td>
                                                    <td>{{ $item->returning ?? '-' }}</td>
                                                    <td>{{ $item->passengers }}</td>
                                                    <td>{{ ucfirst($item->coach) }}</td>
                                                    <td>{{ $item->status }}</td>
                                                    <td>{{ optional($item->created_at)->format('d M Y') }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="8" class="text-center text-muted">No flight bookings</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header"><h4>Hotel Bookings</h4></div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Hotel</th>
                                                <th>Room</th>
                                                <th>Check In</th>
                                                <th>Check Out</th>
                                                <th>Persons</th>
                                                <th>Total Price</th>
                                                <th>Status</th>
                                                <th>Booked</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($customer->hotelBookings as $item)
                                                <tr>
                                                    <td>{{ $item->hotel->name ?? '-' }}</td>
                                                    <td>{{ $item->room->room_type ?? '-' }}</td>
                                                    <td>{{ $item->check_in_date }}</td>
                                                    <td>{{ $item->check_out_date }}</td>
                                                    <td>{{ $item->adults + $item->children + $item->infants }}</td>
                                                    <td>{{ $item->total_price }}</td>
                                                    <td>{{ $item->status }}</td>
                                                    <td>{{ optional($item->created_at)->format('d M Y') }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="8" class="text-center text-muted">No hotel bookings</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
