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
                                <h4>{{ $title }} - {{ $breadcrumb->page_name }}</h4>
                                <h4>
                                    <a href="{{ route('admin.breadcrumb.list') }}" class="btn btn-sm btn-dark"><i class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                @include('widgets.errors')

                                <form action="{{ route('admin.breadcrumb.update') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $breadcrumb->id }}">

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Title</label>
                                            <input type="text" class="form-control" name="title" value="{{ old('title', $breadcrumb->title) }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Subtitle</label>
                                            <input type="text" class="form-control" name="subtitle" value="{{ old('subtitle', $breadcrumb->subtitle) }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Background Image <small class="text-muted">(1920x500 recommended)</small></label>
                                            <div id="image-preview" class="image-preview">
                                                <label for="image-upload" id="image-label">Choose File</label>
                                                <input type="file" name="image" id="image-upload" accept="image/*" />
                                                <div class="table_slider_update_image" style="background-image: url({{ $breadcrumb->image ? asset($breadcrumb->image) : '' }}); background-size: cover; background-position: center;" id="imageShow"></div>
                                            </div>
                                            @if ($breadcrumb->image)
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                                    <label class="form-check-label" for="remove_image">Remove image (use default)</label>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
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
@endsection
