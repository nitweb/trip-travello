@extends('backend.admin.master')

@section('admin_title', $title . ' | Trip Travello')

@section('admin_content')

    <style>
        a:not([href]):not([tabindex]):hover {
            color: white !important;
        }
    </style>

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

                                <form id="form" action="{{ route('admin.hotel-booking.store') }}" method="post" data-parsley-validate>

                                    @csrf

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <!-- Toggle Button -->
                                            <p class="d-inline-flex gap-1 mt-3">
                                                <a class="btn btn-outline-primary" id="addNewUser" role="button">
                                                    Add New User
                                                </a>
                                            </p>

                                            <!-- Old User Section -->
                                            <div id="oldUser">
                                                <label class="col-form-label">User</label>
                                                <select class="form-control selectric" name="user_id">
                                                    <option value="">- SELECT USER -</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- New User Section -->
                                            <div id="newUser" style="display: none;">
                                                <div class="card card-body">
                                                    <div class="form-group row mb-4">
                                                        <div class="col-md-12">
                                                            <label class="col-form-label">User Name</label>
                                                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" data-parsley-required-message="User Name is required*" required>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-4">
                                                        <div class="col-md-12">
                                                            <label class="col-form-label">User Email</label>
                                                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" data-parsley-required-message="User Email is required*" required>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-4">
                                                        <div class="col-md-12">
                                                            <label class="col-form-label">User Phone</label>
                                                            <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" data-parsley-required-message="User Phone is required*" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="form-group row mb-4">
                                        <div class="col-md-6">
                                            <label class="col-form-label">Hotel</label>
                                            <select class="form-control selectric" id="hotel_id" name="hotel_id">
                                                <option value="" selected>- SELECT HOTEL -</option>
                                                @foreach ($hotel_names as $hotel)
                                                    <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="col-form-label">Room Type</label>
                                            <select class="form-control selectric room_id" id="room_id" name="room_id">
                                                <option value="">- SELECT ROOM TYPE -</option>

                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Check In Date</label>
                                            <input type="date" class="form-control @error('check_in_date') is-invalid @enderror" name="check_in_date" value="{{ old('check_in_date') }}" data-parsley-required-message="Check In Date is required*" required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Check Out Date</label>
                                            <input type="date" class="form-control @error('check_out_date') is-invalid @enderror" name="check_out_date" value="{{ old('check_out_date') }}" data-parsley-required-message="Check Out Date is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Adults</label>
                                            <input type="number" min="0" class="form-control @error('adults') is-invalid @enderror" name="adults" value="{{ old('adults') }}" data-parsley-required-message="Adults is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Children</label>
                                            <input type="number" min="0" class="form-control @error('children') is-invalid @enderror" name="children" value="{{ old('children') }}" data-parsley-required-message="Children is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Infants</label>
                                            <input type="number" min="0" class="form-control @error('infants') is-invalid @enderror" name="infants" value="{{ old('infants') }}" data-parsley-required-message="Infants is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Total Price</label>
                                            <input type="number" min="0" class="form-control @error('total_price') is-invalid @enderror" name="total_price" value="{{ old('total_price') }}" data-parsley-required-message="Total Price is required*" required>
                                        </div>

                                        <div class="col-md-12  mb-4">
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

    <script>
        $(document).ready(function() {
            $('#hotel_id').change(function() {
                let hotel_id = $(this).val();
                let dataId = $(this).attr('id');
                let num = dataId.split('_');

                $.ajax({
                    url: "{{ route('admin.hotel-booking.get-rooms-by-hotel') }}",
                    type: 'POST',
                    data: {
                        hotel_id: hotel_id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response);

                        let html = `<option value="">- SELECT ROOM TYPE -</option>`;
                        if (response.length > 0) {
                            $.each(response, function(index, room) {
                                html += `<option value="${room.id}">${room.room_type} (Capacity: ${room.capacity}, Price: $${room.price_per_night})</option>`;
                            });
                        } else {
                            html += `<option value="">No room type available in this hotel</option>`;
                        }

                        $("#room_id").html(html);
                        $("#room_id").selectric("refresh");
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            let isNewUserActive = false; // State to track if "Add New User" is active

            $('#addNewUser').on('click', function() {
                if (isNewUserActive) {
                    // If "Add New User" is active, hide it and show "Old User"
                    $('#newUser').hide();
                    $('#oldUser').show();
                    $(this).text('Add New User'); // Update button text
                } else {
                    // If "Add New User" is not active, show it and hide "Old User"
                    $('#newUser').show();
                    $('#oldUser').hide();
                    $(this).text('Back to Select User'); // Update button text
                }
                isNewUserActive = !isNewUserActive; // Toggle the state
            });
        });
    </script>





@endsection
