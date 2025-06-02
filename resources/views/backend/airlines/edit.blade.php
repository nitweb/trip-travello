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

                                <form id="form" action="{{ route('admin.airlines.update') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <input type="hidden" name="id" value="{{ $airline->id }}">

                                    <div class="form-group row mb-4">

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Airline Logo [36px by 36px]</label>
                                            <div id="image-preview" class="image-preview">
                                                <label for="image-upload" id="image-label">Choose File</label>
                                                <input type="file" name="airline_logo" id="image-upload" />
                                                <div class="table_slider_update_image" style="background-image: url({{ asset($airline->airline_logo) }}); background-size: cover; background-position: center;" id="imageShow"></div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Airline Name</label>
                                            <input type="text" class="form-control @error('naairline_nameme') is-invalid @enderror" name="airline_name" value="{{ $airline->airline_name }}" data-parsley-required-message="Airline Name is required*" required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="col-form-label">Airline Description</label>
                                            <textarea class="summernote" name="airline_description" required data-parsley-required-message="Airline Description is required*">{{ $airline->airline_description }}</textarea>
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Status</label>
                                            <select class="form-control selectric" name="status">
                                                <option value="">- SELECT STATUS -</option>
                                                @if (is_array(App\Inc\Settings::getGlobalStatus()))
                                                    @foreach (App\Inc\Settings::getGlobalStatus() as $statusKey => $statusName)
                                                        <option value="{{ $statusKey }}" {{ $airline->status == $statusKey ? 'selected' : '' }}>
                                                            {{ $statusName }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="col-md-12">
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

@endsection
