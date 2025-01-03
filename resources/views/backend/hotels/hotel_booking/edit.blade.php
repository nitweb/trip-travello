@extends('backend.admin.master')

@section('admin_title', $title . ' | Trip Travello')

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
                                    <a href="{{ URL::previous() }}" class="btn btn-sm btn-dark"> <i
                                            class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>

                            <div class="card-body">

                                @include('widgets.errors')

                                <form id="form" action="{{ route('admin.hotel-booking.update') }}" method="post"
                                    data-parsley-validate>

                                    @csrf

                                    <input type="hidden" name="id" value="{{ $hotel_booking->id }}">


                                    {{-- #################### New User / Old User #################### --}}
                                    <div class="form-group row mb-4">
                                        <div class="col-md-12">

                                            <div id="oldUser">
                                                <label class="col-form-label">User</label>
                                                <select class="form-control selectric" name="user_id" id="addNewUser">
                                                    <option value="">- SELECT USER -</option>
                                                    <option value="new_user">- NEW USER -</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}"
                                                            {{ $user->id == $hotel_booking->user_id ? 'selected' : (old('user_id') == $user->id ? 'selected' : '') }}>
                                                            {{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div id="newUser" style="display: none">
                                                <div class="form-group row mt-3">
                                                    <div class="col-md-4">
                                                        <label class="col-form-label">User Name</label>
                                                        <input type="text"
                                                            class="form-control @error('name') is-invalid @enderror"
                                                            name="name" value="{{ old('name') }}"
                                                            data-parsley-required-message="User Name is required*">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="col-form-label">User Email</label>
                                                        <input type="email"
                                                            class="form-control @error('email') is-invalid @enderror"
                                                            name="email" value="{{ old('email') }}"
                                                            data-parsley-required-message="User Email is required*">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="col-form-label">User Phone</label>
                                                        <input type="text"
                                                            class="form-control @error('phone') is-invalid @enderror"
                                                            name="phone" value="{{ old('phone') }}"
                                                            data-parsley-required-message="User Phone is required*">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>



                                    <div class="form-group row">

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Hotel</label>
                                            <select class="form-control selectric" id="hotel_id" name="hotel_id">
                                                <option value="" selected>- SELECT HOTEL -</option>
                                                @foreach ($hotel_names as $hotel)
                                                    <option value="{{ $hotel->id }}"
                                                        {{ $hotel->id == $hotel_booking->hotel_id ? 'selected' : '' }}>
                                                        {{ $hotel->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Room Type</label>
                                            <select class="form-control selectric room_id" id="room_id" name="room_id">
                                                <option value="">- SELECT ROOM TYPE -</option>
                                                @foreach ($rooms->sortBy('price_per_night') as $room)
                                                    <option value="{{ $room->id }}"
                                                        {{ $room->id == $hotel_booking->room_id ? 'selected' : '' }}>
                                                        {{ ucwords($room->room_type) }} ({{ $room->capacity }} Person,
                                                        ৳{{ $room->price_per_night }})</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Check In Date</label>
                                            <input type="date" id="check_in_date"
                                                class="form-control @error('check_in_date') is-invalid @enderror"
                                                name="check_in_date" value="{{ $hotel_booking->check_in_date }}"
                                                data-parsley-required-message="Check In Date is required*" required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Check Out Date</label>
                                            <input type="date" id="check_out_date"
                                                class="form-control @error('check_out_date') is-invalid @enderror"
                                                name="check_out_date" value="{{ $hotel_booking->check_out_date }}"
                                                data-parsley-required-message="Check Out Date is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Adults</label>
                                            <input type="number" min="0"
                                                class="form-control @error('adults') is-invalid @enderror" name="adults"
                                                value="{{ $hotel_booking->adults }}"
                                                data-parsley-required-message="Adults is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Children</label>
                                            <input type="number" min="0"
                                                class="form-control @error('children') is-invalid @enderror" name="children"
                                                value="{{ $hotel_booking->children }}"
                                                data-parsley-required-message="Children is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Infants</label>
                                            <input type="number" min="0"
                                                class="form-control @error('infants') is-invalid @enderror" name="infants"
                                                value="{{ $hotel_booking->infants }}"
                                                data-parsley-required-message="Infants is required*" required>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Total Price</label>
                                            <input id="total_price" type="text"
                                                class="form-control @error('total_price') is-invalid @enderror"
                                                name="total_price" value="{{ $hotel_booking->total_price }}"
                                                data-parsley-required-message="Total Price is required*" readonly>
                                        </div>

                                        <div class="col-md-6  mb-4">
                                            <label class="col-form-label">Status</label>
                                            <select class="form-control selectric" name="status">
                                                <option value="" disabled>- SELECT STATUS -</option>
                                                @if (is_array(App\Inc\Settings::getHotelBookingStatus()))
                                                    @foreach (App\Inc\Settings::getHotelBookingStatus() as $statusKey => $statusName)
                                                        <option value="{{ $statusKey }}"
                                                            {{ $hotel_booking->status == $statusKey ? 'selected' : '' }}>
                                                            {{ $statusName }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="col-md-12  mb-4">
                                            <label class="col-form-label"></label>
                                            <button class="btn btn-primary">Update</button>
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

    {{-- #################### Hotel Room Type Script #################### --}}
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
                                html +=
                                    `<option value="${room.id}">${room.room_type.toUpperCase()} (Capacity: ${room.capacity}, Price:  ৳${room.price_per_night})</option>`;
                            });
                        } else {
                            html +=
                                `<option value="">No room type available in this hotel</option>`;
                        }

                        $("#room_id").html(html);
                        $("#room_id").selectric("refresh");
                    }
                });
            });
        });
    </script>

    {{-- #################### Total Price (Include Number of days count) Script #################### --}}
    <script>
        $(document).ready(function() {
            // Function to calculate total days
            function calculateTotalDays() {
                let check_in_date = $('#check_in_date').val();
                let check_out_date = $('#check_out_date').val();

                // Ensure both dates are valid
                if (check_in_date && check_out_date) {
                    let days = Math.round((new Date(check_out_date) - new Date(check_in_date)) / (1000 * 60 * 60 *
                        24));
                    return days >= 0 ? days : 0; // Return 0 if the difference is negative
                }
                return 0;
            }

            // Function to update total price
            function updateTotalPrice() {
                let room_id = $('#room_id').val();
                let totalDays = calculateTotalDays();
                if (totalDays < 0) {
                    totalDays = 0;
                } else if (totalDays == 0) {
                    totalDays = 1;
                }

                // Ensure valid room ID and total days before making AJAX call
                if (room_id && totalDays > 0) {
                    $.ajax({
                        url: "{{ route('admin.hotel-booking.show-total-price') }}",
                        type: 'POST',
                        data: {
                            room_id: room_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response && response.price_per_night) {
                                let totalPrice = response.price_per_night * totalDays;
                                $("#total_price").val(totalPrice);
                                console.log(`Total Price: ${totalPrice}`);
                            } else {
                                console.error('Invalid response data');
                                $("#total_price").val('');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(`AJAX Error: ${error}`);
                        }
                    });
                } else {
                    $("#total_price").val('');
                }
            }

            // Update total days display
            function updateTotalDaysDisplay() {
                let totalDays = calculateTotalDays();
                $('#total_days').text(`Total Days: ${totalDays}`); // Optional: Display total days
            }

            // Bind events to check_in_date, check_out_date, and room_id
            $('#check_in_date, #check_out_date').on('keyup change', function() {
                updateTotalDaysDisplay();
                updateTotalPrice(); // Update price on date changes
            });

            $('#room_id').on('change', function() {
                updateTotalPrice(); // Update price on room change
            });
        });
    </script>

    {{-- #################### Add New User Script #################### --}}
    <script>
        $(document).ready(function() {
            let isNewUserActive = false;
            $('#addNewUser').on('change', function() {
                let add_new_user = $(this).val();
                if (add_new_user === 'new_user') {
                    $('#newUser').show();
                } else {
                    $('#newUser').hide();
                }
            });
        });
    </script>

@endsection
