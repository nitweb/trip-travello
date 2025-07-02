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

                                <form id="form" action="{{ route('admin.tour.package.update') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <input type="hidden" name="id" value="{{ $tour_package->id }}">

                                    <div class="form-group row mb-4">

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Image [376px by 300px]</label>
                                            <div id="image-preview" class="image-preview">
                                                <label for="image-upload" id="image-label">Choose File</label>
                                                <input type="file" name="image" id="image-upload" />
                                                <div class="table_slider_update_image" style="background-image: url({{ asset($tour_package->image) }}); background-size: cover; background-position: center;" id="imageShow"></div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Name</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $tour_package->name }}" data-parsley-required-message="Name is required*" required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Address</label>
                                            <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ $tour_package->address }}" data-parsley-required-message="Address is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Day</label>
                                            <input type="text" class="form-control @error('day') is-invalid @enderror" name="day" value="{{ $tour_package->day }}" data-parsley-required-message="Day is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Group Size</label>
                                            <input type="text" class="form-control @error('group_size') is-invalid @enderror" name="group_size" value="{{ $tour_package->group_size }}" data-parsley-required-message="Group Size is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Min Age</label>
                                            <input type="text" class="form-control @error('min_age') is-invalid @enderror" name="min_age" value="{{ $tour_package->min_age }}" data-parsley-required-message="Min Age is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Price</label>
                                            <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ $tour_package->price }}" data-parsley-required-message="Price is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Discount Price (%)</label>
                                            <input type="number" min="0" max="100" class="form-control @error('discount_price') is-invalid @enderror" id="discount_price" name="discount_price" value="{{ $tour_package->discount_price }}" data-parsley-required-message="Discount Price is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Total Price</label>
                                            <input type="text" class="form-control @error('total_price') is-invalid @enderror" id="total_price" name="total_price" value="{{ $tour_package->total_price }}" data-parsley-required-message="Total Price is required*" readonly required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="col-form-label">Description</label>
                                            <textarea class="summernote" name="description" required data-parsley-required-message="Description is required*">{{ $tour_package->description }}</textarea>
                                        </div>

                                        <hr>

                                        <div class="col-md-12 mb-4">
                                            <h6 class="col-form-label">Tour Policies</h6>
                                            <div id="policy-fields">
                                                {{-- Loop through existing policies --}}
                                                @foreach ($tour_package->policies as $policy)
                                                    <div class="input-group mb-2">
                                                        <input type="text" name="policies[]" class="form-control" placeholder="Enter policy text" value="{{ $policy->policies }}" required>
                                                        <div class="input-group-append">
                                                            <button class="btn btn-danger remove-policy-btn" type="button">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button" id="add-policy-btn" class="btn btn-sm btn-info mt-2">
                                                <i class="fas fa-plus"></i> Add Policy
                                            </button>
                                        </div>

                                        <hr>

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Status</label>
                                            <select class="form-control selectric" name="status">
                                                <option value="">- SELECT STATUS -</option>
                                                @if (is_array(App\Inc\Settings::getGlobalStatus()))
                                                    @foreach (App\Inc\Settings::getGlobalStatus() as $statusKey => $statusName)
                                                        <option value="{{ $statusKey }}" {{ $tour_package->status == $statusKey ? 'selected' : '' }}>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const priceInput = document.getElementById('price');
            const discountPriceInput = document.getElementById('discount_price');
            const totalPriceInput = document.getElementById('total_price');

            function calculateTotalPrice() {
                const price = parseFloat(priceInput.value) || 0;
                const discount = parseFloat(discountPriceInput.value) || 0;
                const totalPrice = price - (price * (discount / 100));
                totalPriceInput.value = totalPrice;
            }

            priceInput.addEventListener('input', calculateTotalPrice);
            discountPriceInput.addEventListener('input', calculateTotalPrice);
        });
    </script>

@endsection
