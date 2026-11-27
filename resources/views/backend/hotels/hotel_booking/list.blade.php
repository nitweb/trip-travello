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
                                    <a href="{{ route('admin.hotel-booking.add') }}" class="btn btn-outline-primary"><i
                                            class="fas fa-plus"></i> Add</a>
                                    <a href="{{ URL::previous() }}" class="btn btn-outline-dark"><i
                                            class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>

                            <div class="card-body">

                                @include('widgets.errors')
                                @include('widgets.success')

                                <div class="table-responsive">

                                    <table class="table table-striped table-hover" id="tableExport" style="width:100%;">

                                        <thead>
                                            <tr>
                                                <th>SN</th>
                                                <th>User Name</th>
                                                <th>User Phone</th>
                                                <th>User Email</th>
                                                <th>Hotel Name</th>
                                                <th>Room Type</th>
                                                <th>Check In Date</th>
                                                <th>Check Out Date</th>
                                                <th>Total Person</th>
                                                <th>Total Price</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($hotel_bookings as $key => $item)
                                                <tr>
                                                    <td>{{ $hotel_bookings->count() - $key }}</td>
                                                    <td>
                                                        @if ($item->user)
                                                            <a href="{{ route('admin.customer.show', $item->user->id) }}">{{ $item->user->name }}</a>
                                                        @else
                                                            <span class="text-muted">Deleted user</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->user->phone ?? '-' }}</td>
                                                    <td>{{ $item->user->email ?? '-' }}</td>
                                                    <td>{{ $item->hotel->name ?? '-' }}</td>
                                                    <td>{{ $item->room->room_type ?? '-' }}</td>
                                                    <td>{{ $item->check_in_date }}</td>
                                                    <td>{{ $item->check_out_date }}</td>
                                                    <td>{{ $item->adults + $item->children + $item->infants }}</td>
                                                    <td>{{ $item->total_price }}</td>
                                                    <td>
                                                        <div class="badges">
                                                            @if ($item->status == 'Pending')
                                                                <span class="badge badge-warning">Pending</span>
                                                            @elseif ($item->status == 'Confirmed')
                                                                <span class="badge badge-success">Confirmed</span>
                                                            @elseif ($item->status == 'Cancelled')
                                                                <span class="badge badge-danger">Cancelled</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table_actions d-flex gap-2">
                                                            <a href="#" class="btn btn-outline-info statusBtn" title="Status" data-bs-toggle="modal" data-bs-target="#globalStatusModal" data-id="{{ $item->id }}" data-module="hotel_booking" data-status="{{ $item->status }}"><i class="fas fa-toggle-on"></i></a>
                                                            <a href="{{ route('admin.hotel-booking.edit', $item->id) }}"
                                                                class="btn btn-outline-primary" alt="Edit"
                                                                title="Edit"><i class="far fa-edit"></i></a>
                                                            <a href="#!" class="btn btn-outline-danger"
                                                                data-del="{{ route('admin.hotel-booking.delete', $item->id) }}"
                                                                data-id="{{ $item->id }}"
                                                                data-name="{{ $item->name }}" alt="Delete"
                                                                title="Delete"><i class="far fa-trash-alt"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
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

    {{-- Delete Modal --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="hotelBooking_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="exampleModalLabel"></h3>
                </div>
                <div class="modal-body">
                    <h5> Are you sure you want to delete this Hotel Booking List?</h5>
                </div>
                <div class="modal-footer" style="justify-content: space-between">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="" id="final_delete" class="btn btn-outline-danger">Confirm Delete</a>
                </div>
            </div>
        </div>
    </div>
    {{-- End: Delete Modal --}}

    @include('backend.partials.status_modal', ['statusType' => 'booking'])

@endsection

@section('footer_script')
    <script>
        $('#hotelBooking_delete_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id = button.data('id')
            var name = button.data('name')
            var modal = $(this)
            modal.find('.modal-title').html('Delete <span class="text-danger">' + name + '</span>');
            $('#final_delete').attr('href', button.attr('data-del'))
        })
    </script>
@endsection
