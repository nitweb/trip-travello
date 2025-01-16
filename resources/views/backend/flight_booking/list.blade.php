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
                                                    <td>{{ $item->flying_from }}</td>
                                                    <td>{{ $item->flying_to }}</td>
                                                    <td>{{ $item->departing }}</td>
                                                    <td>{{ $item->returning }}</td>
                                                    <td>{{ $item->passengers }}</td>
                                                    <td>{{ $item->coach }}</td>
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
                                                        <div class="table_actions">
                                                            <a href="#" class="btn btn-outline-primary" alt="Edit" title="Edit"><i class="far fa-edit"></i></a>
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

@endsection
