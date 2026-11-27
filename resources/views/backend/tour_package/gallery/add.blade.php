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
                                            <label class="col-form-label">Gallery Images [1200px by 560px]</label>
                                            <input type="file" name="large_image[]" accept="image/*" class="form-control" required data-parsley-required-message="Large image is required*" multiple onchange="previewImages(event)">
                                            <small class="form-text text-muted">You can select multiple images at once. Recommended size: 1200x560.</small>
                                            <div id="image-preview" class="mt-3 d-flex flex-wrap"></div>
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
        function previewImages(event) {
            const preview = document.getElementById('image-preview');
            preview.innerHTML = '';
            const files = event.target.files;
            if (files) {
                Array.from(files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.height = '80px';
                        img.style.marginRight = '10px';
                        img.style.marginBottom = '10px';
                        img.classList.add('border', 'rounded');
                        preview.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                });
            }
        }
    </script>

@endsection
