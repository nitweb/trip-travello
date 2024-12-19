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
                                @include('widgets.success')

                                <form id="form" action="{{ route('admin.hotel-booking.store') }}" method="post" data-parsley-validate>

                                    @csrf

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">

                                            <!-- Old User Section -->
                                            <div id="oldUser">
                                                <label class="col-form-label">User</label>
                                                <select class="form-control selectric" name="user_id" id="addNewUser">
                                                    <option value="">- SELECT USER -</option>
                                                    <option value="new_user">- NEW USER -</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- New User Section -->
                                            <div id="newUser" style="display: none">
                                                <div class="form-group row mt-5 mb-4">
                                                    <div class="col-md-12">
                                                        <label class="col-form-label">User Name</label>
                                                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" data-parsley-required-message="User Name is required*">
                                                    </div>
                                                </div>

                                                <div class="form-group row mb-4">
                                                    <div class="col-md-12">
                                                        <label class="col-form-label">User Email</label>
                                                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" data-parsley-required-message="User Email is required*">
                                                    </div>
                                                </div>

                                                <div class="form-group row mb-4">
                                                    <div class="col-md-12">
                                                        <label class="col-form-label">User Phone</label>
                                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" data-parsley-required-message="User Phone is required*">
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
                                            <input type="date" id="check_in_date" class="form-control @error('check_in_date') is-invalid @enderror" name="check_in_date" value="{{ old('check_in_date') }}" data-parsley-required-message="Check In Date is required*" required min="{{ date('Y-m-d') }}">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Check Out Date</label>
                                            <input type="date" id="check_out_date" class="form-control @error('check_out_date') is-invalid @enderror" name="check_out_date" value="{{ old('check_out_date') }}" data-parsley-required-message="Check Out Date is required*" required min="{{ date('Y-m-d') }}">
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
                                            <input id="total_price" type="number" min="0" class="form-control @error('total_price') is-invalid @enderror" name="total_price" value="{{ old('total_price') }}" data-parsley-required-message="Total Price is required*" required>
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

    {{-- <script>
        $(document).ready(function() {

            $('#room_id').change(function() {

                $('#check_in_date, #check_out_date').keyup(function() {
                    function calculateTotalDays() {
                        let check_in_date = $('#check_in_date').val();
                        let check_out_date = $('#check_out_date').val();

                        // Ensure both dates are valid
                        if (check_in_date && check_out_date) {
                            let days = Math.round((new Date(check_out_date) - new Date(check_in_date)) / (1000 * 60 * 60 * 24));
                            return days >= 0 ? days : 0; // Return 0 if the difference is negative
                        }
                        return 0;
                    }

                    // Display the total days or perform other actions
                    let totalDays = calculateTotalDays();
                    console.log(`Total days: ${totalDays}`);
                });


                let room_id = $(this).val();
                let total_price = $(this).val();

                $.ajax({
                    url: "{{ route('admin.hotel-booking.show-total-price') }}",
                    type: 'POST',
                    data: {
                        room_id: room_id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $("#total_price").val(response.price_per_night * totalDays);
                    }
                });
            });
        });
    </script> --}}

    {{-- <script>
        $(document).ready(function() {
            function calculateTotalDays() {
                let check_in_date = $('#check_in_date').val();
                let check_out_date = $('#check_out_date').val();
    
                // Ensure both dates are valid
                if (check_in_date && check_out_date) {
                    let days = Math.round((new Date(check_out_date) - new Date(check_in_date)) / (1000 * 60 * 60 * 24));
                    return days >= 0 ? days : 0; // Return 0 if the difference is negative
                }
                return 0;
            }
    
            // Calculate total days on keyup
            $('#room_id').change(function() {
                let totalDays = calculateTotalDays();
                $('#total_days').text(`Total Days: ${totalDays}`); // Display total days (optional)
            });
    
            // Handle room selection and price calculation
            $('#room_id, #check_in_date, #check_out_date').on('keyup change click', function() {
                let room_id = $(this).val();
                let totalDays = calculateTotalDays();
    
                if (room_id) {
                    $.ajax({
                        url: "{{ route('admin.hotel-booking.show-total-price') }}",
                        type: 'POST',
                        data: {
                            room_id: room_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.price_per_night) {
                                let totalPrice = response.price_per_night * totalDays;
                                $("#total_price").val(totalPrice);
                                console.log(`Total Price: ${totalPrice}`);
                            } else {
                                console.error('Invalid response data');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(`AJAX Error: ${error}`);
                        }
                    });
                } else {
                    $("#total_price").val('');
                }
            });
        });
    </script> --}}

    <script>
        $(document).ready(function() {
            // Function to calculate total days
            function calculateTotalDays() {
                let check_in_date = $('#check_in_date').val();
                let check_out_date = $('#check_out_date').val();

                // Ensure both dates are valid
                if (check_in_date && check_out_date) {
                    let days = Math.round((new Date(check_out_date) - new Date(check_in_date)) / (1000 * 60 * 60 * 24));
                    return days >= 0 ? days : 0; // Return 0 if the difference is negative
                }
                return 0;
            }

            // Function to update total price
            function updateTotalPrice() {
                let room_id = $('#room_id').val();
                let totalDays = calculateTotalDays();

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

    {{-- <script>
        $(document).ready(function() {
            function calculateTotalDays() {
                let check_in_date = $('#check_in_date').val();
                let check_out_date = $('#check_out_date').val();
    
                // Ensure both dates are valid
                if (check_in_date && check_out_date) {
                    let days = Math.round((new Date(check_out_date) - new Date(check_in_date)) / (1000 * 60 * 60 * 24));
                    return days >= 0 ? days : 0; // Return 0 if the difference is negative
                }
                return 0;
            }
    
            function updateTotalPrice() {
                let room_id = $('#room_id').val();
                let totalDays = calculateTotalDays();
    
                // Ensure room_id and totalDays are valid before making the AJAX call
                if (room_id && totalDays > 0) {
                    $.ajax({
                        url: "{{ route('admin.hotel-booking.show-total-price') }}",
                        type: 'POST',
                        data: {
                            room_id: room_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.price_per_night) {
                                let totalPrice = response.price_per_night * totalDays;
                                $("#total_price").val(totalPrice);
                                console.log(`Total Price: ${totalPrice}`);
                            } else {
                                console.error('Invalid response data');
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
    
            // Calculate total days and update total price on changes
            $('#check_in_date, #check_out_date').on('keyup change', function() {
                let totalDays = calculateTotalDays();
                $('#total_days').text(`Total Days: ${totalDays}`); // Optional: Display total days
                updateTotalPrice(); // Update total price whenever dates change
            });
    
            $('#room_id').change(function() {
                updateTotalPrice(); // Update total price whenever the room changes
            });
        });
    </script> --}}






    {{-- <script>
        $(document).ready(function() {

            function calculateTotalDays() {
                let check_in_date = $('#check_in_date').val();
                let check_out_date = $('#check_out_date').val();
                return Math.round((new Date(check_out_date) - new Date(check_in_date)) / (1000 * 60 * 60 * 24));
            }

            function fetchTotalPrice() {
                let room_id = $('#room_id').val();
                let totalDays = calculateTotalDays();

                $.ajax({
                    url: "{{ route('admin.hotel-booking.show-total-price') }}",
                    type: 'POST',
                    data: {
                        room_id: room_id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        let total_price = response.price_per_night * totalDays;
                        $("#total_price").val(total_price);
                    }
                });
            }

            $('#room_id').change(fetchTotalPrice);
            $('#check_in_date, #check_out_date').keyup(fetchTotalPrice);
        });
    </script> --}}










    <script>
        $(document).ready(function() {
            let isNewUserActive = false; // State to track if "Add New User" is active

            $('#addNewUser').on('change', function() {
                let add_new_user = $(this).val();
                // alert(add_new_user);
                if (add_new_user === 'new_user') {
                    $('#newUser').show();

                } else {
                    $('#newUser').hide();
                }
            });
        });
    </script>





@endsection
