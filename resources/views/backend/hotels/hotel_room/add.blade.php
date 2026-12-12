@extends('backend.admin.master')

@section('admin_title', $title )

@section('admin_content')

    <div class="main-content">

        <section class="section">

            <div class="section-body">

                <div class="row">

                    <div class="col-12">

                        <div class="card">

                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ $title }}</h4>
                                <h4>
                                    <a href="{{ URL::previous() }}" class="btn btn-sm btn-dark"> <i class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>

                            <div class="card-body">

                                @include('widgets.errors')

                                <form id="form" action="{{ route('admin.hotel-room.store') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Hotel</label>
                                            <select class="form-control selectric" name="hotel_id">
                                                <option value="">- SELECT HOTEL -</option>
                                                @foreach ($hotels as $hotel)
                                                    <option value="{{ $hotel->id }}" {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Room Type</label>
                                            <select class="form-control selectric" name="room_type">
                                                <option value="">- SELECT TYPE -</option>
                                                <option value="single" {{ old('room_type') == 'single' ? 'selected' : '' }}>Single</option>
                                                <option value="double" {{ old('room_type') == 'double' ? 'selected' : '' }}>Double</option>
                                                <option value="triple" {{ old('room_type') == 'triple' ? 'selected' : '' }}>Triple</option>
                                                <option value="quad" {{ old('room_type') == 'quad' ? 'selected' : '' }}>Quad</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Capacity</label>
                                            <input type="number" min="1" class="form-control @error('capacity') is-invalid @enderror" name="capacity" value="{{ old('capacity') }}" data-parsley-required-message="Capacity is required*" required>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Price Per Night</label>
                                            <input type="text" class="form-control @error('price_per_night') is-invalid @enderror" name="price_per_night" value="{{ old('price_per_night') }}" data-parsley-required-message="Price Per Night is required*" required>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Is Available</label>
                                            <select class="form-control selectric" name="is_available">
                                                <option value="">- SELECT AVAILABILITY -</option>
                                                <option value="1" {{ old('is_available') == '1' ? 'selected' : '' }}>Available</option>
                                                <option value="0" {{ old('is_available') == '0' ? 'selected' : '' }}>Unavailable</option>
                                            </select>
                                        </div>
                                    </div>

                                    @include('backend.hotels.hotel_room.partials.booking_fields')

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label"></label>
                                            <button class="btn btn-primary">Create</button>
                                        </div>
                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
