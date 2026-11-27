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

                                @include('widgets.success')
                                @include('widgets.errors')

                                <form id="form" action="{{ route('admin.tour_gallery.update') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <input type="hidden" name="id" value="{{ $tour_gallery->id }}">

                                    @if ($tour_gallery->tour_package_id)

                                        @php
                                            $galleryImages = \App\Models\TourPackageGallery::where('tour_package_id', $tour_gallery->tour_package_id)->get();
                                            $packageName = optional($tourPackages->firstWhere('id', $tour_gallery->tour_package_id))->name;
                                            $globalStatus = App\Inc\Settings::getGlobalStatus();
                                        @endphp

                                        <div class="form-group row mb-4">

                                            <div class="col-md-12">

                                                <label class="col-form-label" style="font-size: 20px;margin-bottom: 15px;">Images for Package: <strong>{{ $packageName }}</strong></label>

                                                <table class="table table-bordered table-striped">

                                                    <thead>

                                                        <tr>
                                                            <th>#</th>
                                                            <th>Image</th>
                                                            <th>Upload New</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>

                                                    </thead>

                                                    <tbody>

                                                        @forelse ($galleryImages as $index => $image)
                                                            <tr>

                                                                <td>{{ $index + 1 }}</td>

                                                                <td>
                                                                    @php
                                                                        $imagePath = 'uploads/tour_package/tour_package_gallery/' . $image->image;
                                                                        $largeImagePath = $image->large_image;
                                                                    @endphp
                                                                    <img id="preview-image-{{ $image->id }}" src="@if (!empty($image->image) && file_exists(public_path($imagePath))) {{ asset($imagePath) }} @elseif(!empty($largeImagePath) && file_exists(public_path($largeImagePath))) {{ asset($largeImagePath) }} @else '' @endif" alt="Image" style="width:100%; height:100px; object-fit:cover; margin: 15px 0; @if (empty($image->image) && empty($largeImagePath)) display:none; @endif">
                                                                    @if (empty($image->image) && empty($largeImagePath))
                                                                        <span id="no-image-{{ $image->id }}">N/A</span>
                                                                    @endif
                                                                </td>

                                                                <td>
                                                                    <input type="file" name="images[{{ $image->id }}]" class="form-control-file image-input" accept="image/*" data-preview="preview-image-{{ $image->id }}" data-noimage="no-image-{{ $image->id }}">
                                                                    <small class="text-muted d-block">[1200px by 560px]</small>
                                                                </td>

                                                                <td>
                                                                    <select class="form-control selectric" name="status[{{ $image->id }}]">
                                                                        <option value="" disabled>- SELECT STATUS -</option>
                                                                        @if (is_array($globalStatus))
                                                                            @foreach ($globalStatus as $statusKey => $statusName)
                                                                                <option value="{{ $statusKey }}" {{ $image->status == $statusKey ? 'selected' : '' }}>
                                                                                    {{ $statusName }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>

                                                                <td>
                                                                    <a href="{{ route('admin.tour_gallery.delete_single', $image->id) }}" class="btn btn-outline-danger delete-confirm" title="Edit">
                                                                        <i class="far fa-trash-alt"></i>
                                                                    </a>
                                                                </td>

                                                            </tr>

                                                        @empty

                                                            <tr>
                                                                <td colspan="4" class="text-center">No images found for this package.</td>
                                                            </tr>
                                                        @endforelse

                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                    @endif

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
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

    <script>
        $(document).ready(function() {
            $('#image-upload').change(function(e) {
                $('#imageShow').css('background-image', `url(${URL.createObjectURL(e.target.files[0])})`);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.image-input').on('change', function(e) {
                const previewId = $(this).data('preview');
                const noImageId = $(this).data('noimage');
                const file = e.target.files[0];
                if (file) {
                    const url = URL.createObjectURL(file);
                    $('#' + previewId).attr('src', url).show();
                    if (noImageId) {
                        $('#' + noImageId).hide();
                    }
                }
            });
        });
    </script>

@endsection
