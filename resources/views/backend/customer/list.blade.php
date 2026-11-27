@extends('backend.admin.master')

@section('admin_title', $title)

@section('admin_content')
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ $title }} <span class="badge badge-primary">{{ $customers->count() }}</span></h4>
                            </div>
                            <div class="card-body">
                                @include('widgets.errors')
                                @include('widgets.success')
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                        <thead>
                                            <tr>
                                                <th>SL</th>
                                                <th>Image</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th>Address</th>
                                                <th>Bookings</th>
                                                <th>Registered</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($customers as $key => $item)
                                                <tr>
                                                    <td>{{ $customers->count() - $key }}</td>
                                                    <td><img src="{{ $item->avatar_url }}" alt="{{ $item->name }}" loading="lazy" style="width: 44px; height: 44px; object-fit: cover; border-radius: 50%; border: 1px solid #e3e6ea;"></td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>{{ $item->phone ?? '-' }}</td>
                                                    <td>{{ $item->email }}</td>
                                                    <td>{{ $item->address ?? '-' }}</td>
                                                    <td class="text-nowrap">
                                                        <span title="Flight bookings"><i class="fas fa-plane text-muted"></i> {{ $item->flight_bookings_count }}</span><br>
                                                        <span title="Hotel bookings"><i class="fas fa-hotel text-muted"></i> {{ $item->hotel_bookings_count }}</span>
                                                    </td>
                                                    <td class="text-nowrap">{{ optional($item->created_at)->format('d M Y') }}</td>
                                                    <td>
                                                        <div class="badges">
                                                            @if ($item->status == 'active')
                                                                <span class="badge badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-danger">Inactive</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table_actions d-flex gap-2">
                                                            <a href="{{ route('admin.customer.show', $item->id) }}" class="btn btn-outline-primary" title="View"><i class="fas fa-eye"></i></a>
                                                            <a href="#" class="btn btn-outline-info statusBtn" title="Status" data-bs-toggle="modal" data-bs-target="#globalStatusModal" data-id="{{ $item->id }}" data-module="customer" data-status="{{ $item->status }}"><i class="fas fa-toggle-on"></i></a>
                                                            <a href="{{ route('admin.customer.delete', $item->id) }}" class="btn btn-outline-danger delete-confirm" title="Delete (also deletes this customer's bookings)"><i class="fas fa-trash"></i></a>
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

    @include('backend.partials.status_modal', ['statusType' => 'global'])
@endsection
