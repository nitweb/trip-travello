@extends('backend.admin.master')

@section('admin_title', $title )

@section('admin_content')

    <div class="main-content">';
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ $title }}</h4>
                                <h4>
                                    <a href="{{ route('admin.visa.add') }}" class="btn btn-outline-primary"><i class="fas fa-plus"></i> Add</a>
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
                                                <th>SN</th>
                                                <th>Cover Image</th>
                                                <th>Country Name</th>
                                                <th>Visa Type</th>
                                                <th>Maximum Stay</th>
                                                <th>Processing Time</th>
                                                <th>Processing Fee (Without Airport Transfer)</th>
                                                <th>Processing Fee (With Airport Transfer)</th>
                                                <th>Document</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($visas as $key => $item)
                                                <tr>
                                                    <td>{{ $visas->count() - $key }}</td>
                                                    <td>
                                                        <div class="table_slider_list_image" style="background-image: url({{ asset($item->cover_image) }});">
                                                        </div>
                                                    </td>
                                                    <td>{{ $item->country_name }}</td>
                                                    <td>
                                                        @if ($item->visa_type == 'tourist')
                                                            Tourist Visa
                                                        @elseif ($item->visa_type == 'student')
                                                            Student Visa
                                                        @elseif ($item->visa_type == 'work_permit')
                                                            Work Permit Visa
                                                        @elseif ($item->visa_type == 'medical')
                                                            Medical Visa
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->maximum_stay }}</td>
                                                    <td>{{ $item->processing_time }}</td>
                                                    <td>BDT {{ $item->processing_fee_without_transfer }}</td>
                                                    <td>BDT {{ $item->processing_fee_with_transfer }}</td>
                                                    <td>
                                                        @if ($item->document_upload)
                                                            <a href="{{ asset($item->document_upload) }}" class="btn btn-outline-primary" download="">Download</a>
                                                        @else
                                                            <span class="badge badge-danger">No Document</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="badges">
                                                            @if ($item->status == 'active')
                                                                <span class="badge badge-success">Active</span>
                                                            @elseif ($item->status == 'inactive')
                                                                <span class="badge badge-danger">Inactive</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table_actions d-flex gap-2">
                                                            <a href="#" class="btn btn-outline-info statusBtn" title="Status" data-bs-toggle="modal" data-bs-target="#globalStatusModal" data-id="{{ $item->id }}" data-module="visa" data-status="{{ $item->status }}"><i class="fas fa-eye"></i></a>
                                                            <a href="{{ route('admin.visa.edit', $item->id) }}" class="btn btn-outline-primary" alt="Edit" title="Edit"><i class="far fa-edit"></i></a>
                                                            <a href="#!" class="btn btn-outline-danger" data-del="{{ route('admin.visa.delete', $item->id) }}" data-bs-toggle="modal" data-bs-target="#visa_delete_modal" data-id="{{ $item->id }}" data-name="{{ $item->country_name }}" alt="Delete" title="Delete"><i class="far fa-trash-alt"></i></a>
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
    <div class="modal fade" id="visa_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="exampleModalLabel"></h3>
                </div>
                <div class="modal-body">
                    <h5> Are you sure you want to delete this Visa List?</h5>
                </div>
                <div class="modal-footer" style="justify-content: space-between">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="" id="final_delete" class="btn btn-outline-danger">Confirm Delete</a>
                </div>
            </div>
        </div>
    </div>
    {{-- End: Delete Modal --}}

    @include('backend.partials.status_modal', ['statusType' => 'global'])

@endsection

@section('footer_script')
    <script>
        $('#visa_delete_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id = button.data('id')
            var name = button.data('name')
            var modal = $(this)
            modal.find('.modal-title').html('Delete <span class="text-danger">' + name + '</span>');
            $('#final_delete').attr('href', button.attr('data-del'))
        })
    </script>
@endsection
