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
                                    <a href="{{ URL::previous() }}" class="btn btn-outline-dark"><i class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>

                            <div class="card-body">

                                @include('widgets.errors')
                                @include('widgets.success')

                                <div class="table-responsive">

                                    <table class="table table-striped table-hover" id="tableExport" style="width:100%;">

                                        <thead>
                                            <tr>
                                                <th>SL</th>
                                                <th>User Name</th>
                                                <th>User Phone</th>
                                                <th>User Email</th>
                                                <th>Flying From</th>
                                                <th>Flying To</th>
                                                <th>Departing</th>
                                                <th>Returning</th>
                                                <th>Passengers</th>
                                                <th>Coach</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($flight_bookings as $key => $item)
                                                <tr>
                                                    <td>{{ $flight_bookings->count() - $key }}</td>
                                                    <td>
                                                        @if ($item->user)
                                                            <a href="{{ route('admin.customer.show', $item->user->id) }}">{{ $item->user->name }}</a>
                                                        @else
                                                            <span class="text-muted">Deleted user</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->user->phone ?? '-' }}</td>
                                                    <td>{{ $item->user->email ?? '-' }}</td>
                                                    <td>{{ $item->flying_from }}</td>
                                                    <td>{{ $item->flying_to }}</td>
                                                    <td>{{ $item->departing }}</td>
                                                    <td>{{ $item->returning ?: '-' }}</td>
                                                    <td>{{ $item->passengers }}</td>
                                                    <td>{{ ucfirst($item->coach) }}</td>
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
                                                            <a href="#" class="btn btn-outline-info statusBtn" title="Status" data-bs-toggle="modal" data-bs-target="#visaStatusModal" data-id="{{ $item->id }}"><i class="fas fa-eye"></i></a>
                                                            @if ($item->user)
                                                                <a href="{{ route('admin.customer.show', $item->user->id) }}" class="btn btn-outline-primary" title="Customer"><i class="fas fa-user"></i></a>
                                                            @endif
                                                            <a href="{{ route('admin.flight_booking.delete', $item->id) }}" class="btn btn-outline-danger delete-confirm" title="Delete"><i class="fas fa-trash"></i></a>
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

<!-- Modal -->
<div class="modal fade" id="visaStatusModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form id="form" action="{{ route('admin.flight_booking.update') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="form-group row mb-4">
                        <label>Status</label>
                        <select class="form-control selectric" name="status">
                            <option value="">- SELECT STATUS -</option>
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    <button class="btn btn-primary">Submit</button>
                </form>


            </div>
        </div>
    </div>
</div>





@endsection

@section('footer_script')

<script>
    $(document).on('click', '.statusBtn', function() {
        let id = $(this).data('id');
        $('#id').val(id);
    });
</script>



@endsection
