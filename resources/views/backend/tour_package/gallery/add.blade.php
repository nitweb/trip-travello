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
                                <h4>{{ $title }}</h4>
                                <h4>
                                    <a href="{{ URL::previous() }}" class="btn btn-sm btn-dark"> <i class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>

                            <div class="card-body">

                                @include('widgets.errors')

                                <form id="form" action="{{ route('admin.tour_gallery.store') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Tour Packages</label>
                                            <select class="form-control selectric" name="tour_package_id">
                                                <option value="">- SELECT PACKAGES -</option>
                                                @foreach ($tourPackages as $tourPackage)
                                                    <option value="{{ $tourPackage->id }}" {{ old('tour_package_id') == $tourPackage->id ? 'selected' : '' }}>
                                                        {{ $tourPackage->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-12">
                                            <label class="col-form-label">Gallery Images</label>
                                            <table class="table table-bordered" id="images-table">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 80%">Large Image [1226x555]</th>
                                                        <th style="width: 20%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <input type="file" name="large_image[]" accept="image/*" class="form-control" required data-parsley-required-message="Large image is required*">
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-success btn-sm add-row"><i class="fas fa-plus"></i></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.getElementById('images-table').getElementsByTagName('tbody')[0];

            table.addEventListener('click', function(e) {
                if (e.target.closest('.add-row')) {
                    e.preventDefault();
                    const newRow = table.rows[0].cloneNode(true);
                    // Clear file inputs
                    newRow.querySelectorAll('input[type="file"]').forEach(input => input.value = '');
                    // Change add button to remove button
                    const actionCell = newRow.querySelector('td:last-child');
                    actionCell.innerHTML = '<button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>';
                    table.appendChild(newRow);
                }
                if (e.target.closest('.remove-row')) {
                    e.preventDefault();
                    const row = e.target.closest('tr');
                    if (table.rows.length > 1) {
                        row.remove();
                    }
                }
            });
        });
    </script>

@endsection
