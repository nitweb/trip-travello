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
                                    <a href="{{ URL::previous() }}" class="btn btn-sm btn-dark"> <i
                                            class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>

                            <div class="card-body">

                                @include('widgets.errors')

                                <form id="form" action="{{ route('admin.visa.update') }}" method="post"
                                    enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <input type="hidden" name="id" value="{{ $visa->id }}">

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Cover Image [1600px by 300px]</label>
                                            <div id="image-preview" class="image-preview">
                                                <label for="image-upload" id="image-label">Choose File</label>
                                                <input type="file" name="cover_image" id="image-upload" />
                                                <div class="table_slider_update_image"
                                                    style="background-image: url({{ asset($visa->cover_image) }}); background-size: cover; background-position: center;"
                                                    id="imageShow"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Country Name</label>
                                            <input type="text"
                                                class="form-control @error('country_name') is-invalid @enderror"
                                                name="country_name" value="{{ $visa->country_name }}"
                                                data-parsley-required-message="Country name is required*" required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Visa Type</label>
                                            <select class="form-control selectric" name="visa_type">
                                                <option value="">- SELECT TYPE -</option>
                                                <option value="tourist"
                                                    {{ $visa->visa_type == 'tourist' ? 'selected' : '' }}>Tourist</option>
                                                <option value="student"
                                                    {{ $visa->visa_type == 'student' ? 'selected' : '' }}>Student</option>
                                                <option value="work_permit"
                                                    {{ $visa->visa_type == 'work_permit' ? 'selected' : '' }}>Work Permit
                                                </option>
                                                <option value="medical"
                                                    {{ $visa->visa_type == 'medical' ? 'selected' : '' }}>Medical</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Maximum Stay</label>
                                            <input type="text"
                                                class="form-control @error('maximum_stay') is-invalid @enderror"
                                                name="maximum_stay" value="{{ $visa->maximum_stay }}"
                                                data-parsley-required-message="Maximum stay is required*" required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Processing Time</label>
                                            <input type="text"
                                                class="form-control @error('processing_time') is-invalid @enderror"
                                                name="processing_time" value="{{ $visa->processing_time }}"
                                                data-parsley-required-message="Processing time is required*" required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Processing Fee (Without Airport Transfer)</label>
                                            <input type="text"
                                                class="form-control @error('processing_fee_without_transfer') is-invalid @enderror"
                                                name="processing_fee_without_transfer"
                                                value="{{ $visa->processing_fee_without_transfer }}"
                                                data-parsley-required-message="Processing fee (without airport transfer) is required*"
                                                required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Processing Fee (With Airport Transfer)</label>
                                            <input type="text"
                                                class="form-control @error('processing_fee_with_transfer') is-invalid @enderror"
                                                name="processing_fee_with_transfer"
                                                value="{{ $visa->processing_fee_with_transfer }}"
                                                data-parsley-required-message="Processing fee (with airport transfer) is required*"
                                                required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="col-form-label">Visa Information</label>
                                            <textarea class="summernote" name="visa_information" required
                                                data-parsley-required-message="Visa Information is required*">{!! $visa->visa_information !!}</textarea>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="col-form-label">Status</label>
                                            <select class="form-control selectric" name="status">
                                                <option value="">- SELECT STATUS -</option>
                                                @if (is_array(App\Inc\Settings::getGlobalStatus()))
                                                    @foreach (App\Inc\Settings::getGlobalStatus() as $statusKey => $statusName)
                                                        <option value="{{ $statusKey }}"
                                                            {{ $visa->status == $statusKey ? 'selected' : '' }}>
                                                            {{ $statusName }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                    </div>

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

@endsection
