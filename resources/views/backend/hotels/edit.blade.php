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

                                <form id="form" action="{{ route('admin.hotel.update') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <input type="hidden" name="id" value="{{ $hotel->id }}">

                                    <div class="form-group row">

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Image [786px by 442px]</label>
                                            <div id="image-preview" class="image-preview">
                                                <label for="image-upload" id="image-label">Choose File</label>
                                                <input type="file" name="image" id="image-upload" />
                                                <div class="table_slider_update_image" style="background-image: url({{ asset($hotel->image) }}); background-size: cover; background-position: center;" id="imageShow"></div>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Cover Image (Details Page Breadcrumb) [1600px by 238px]</label>
                                            <input type="file" class="form-control" name="cover_image" accept="image/*" />
                                            @if ($hotel->cover_image)
                                                <img src="{{ asset($hotel->cover_image) }}" alt="cover" class="mt-2" style="max-width: 320px; border-radius: 4px;" />
                                            @endif
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Name</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $hotel->name }}" data-parsley-required-message="Name is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Address</label>
                                            <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ $hotel->address }}" data-parsley-required-message="Address is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">City</label>
                                            <input type="text" class="form-control @error('city') is-invalid @enderror" name="city" value="{{ $hotel->city }}" data-parsley-required-message="City is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Country</label>
                                            <input type="text" class="form-control @error('country') is-invalid @enderror" name="country" value="{{ $hotel->country }}" data-parsley-required-message="Country is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">State</label>
                                            <input type="text" class="form-control @error('state') is-invalid @enderror" name="state" value="{{ $hotel->state }}" data-parsley-required-message="State is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Zip Code</label>
                                            <input type="text" class="form-control @error('zip_code') is-invalid @enderror" name="zip_code" value="{{ $hotel->zip_code }}" data-parsley-required-message="Zip Code is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Discount Price (%)</label>
                                            <input type="number" min="0" max="100" class="form-control" name="discount_price" value="{{ $hotel->discount_price }}">
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Stars</label>
                                            <select class="form-control selectric" name="stars">
                                                <option value="">- SELECT STARS -</option>
                                                <option value="1" {{ $hotel->stars == 1 ? 'selected' : '' }}>1 Star</option>
                                                <option value="2" {{ $hotel->stars == 2 ? 'selected' : '' }}>2 Star</option>
                                                <option value="3" {{ $hotel->stars == 3 ? 'selected' : '' }}>3 Star</option>
                                                <option value="4" {{ $hotel->stars == 4 ? 'selected' : '' }}>4 Star</option>
                                                <option value="5" {{ $hotel->stars == 5 ? 'selected' : '' }}>5 Star</option>
                                            </select>
                                        </div>

                                        @include('backend.hotels.partials.booking_fields')

                                        <div class="col-md-12">
                                            <label class="col-form-label">Description</label>
                                            <textarea class="summernote" name="description" required data-parsley-required-message="Description is required*">{{ $hotel->description }}</textarea>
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
