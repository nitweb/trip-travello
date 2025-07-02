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

                                <form id="form" action="{{ route('admin.tour.package.store') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <div class="form-group row">

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Image [1080px by 1080px]</label>
                                            <div id="image-preview" class="image-preview">
                                                <label for="image-upload" id="image-label">Choose File</label>
                                                <input type="file" name="image" id="image-upload" data-parsley-required-message="Image is required*" required />
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Name</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" data-parsley-required-message="Name is required*" required>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Address</label>
                                            <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address') }}" data-parsley-required-message="Address is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Day</label>
                                            <input type="text" class="form-control @error('day') is-invalid @enderror" name="day" value="{{ old('day') }}" data-parsley-required-message="Day is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Group Size</label>
                                            <input type="text" class="form-control @error('group_size') is-invalid @enderror" name="group_size" value="{{ old('group_size') }}" data-parsley-required-message="Group Size is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Min Age</label>
                                            <input type="text" class="form-control @error('min_age') is-invalid @enderror" name="min_age" value="{{ old('min_age') }}" data-parsley-required-message="Min Age is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Price</label>
                                            <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" data-parsley-required-message="Price is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Discount Price (%)</label>
                                            <input type="number" min="0" max="100" class="form-control @error('discount_price') is-invalid @enderror" id="discount_price" name="discount_price" value="{{ old('discount_price', 0) }}" data-parsley-required-message="Discount Price is required*" required>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label class="col-form-label">Total Price</label>
                                            <input type="text" class="form-control @error('total_price') is-invalid @enderror" id="total_price" name="total_price" value="{{ old('total_price') }}" data-parsley-required-message="Total Price is required*" readonly required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="col-form-label">Description</label>
                                            <textarea class="summernote" name="description" required data-parsley-required-message="Description is required*">{{ old('description') }}</textarea>
                                        </div>

                                        <hr>

                                        <div class="col-md-12 mb-4">
                                            <h6 class="col-form-label">Tour Policies</h6>
                                            <div id="policy-fields">
                                                <!-- Dynamic policy fields will be added here -->
                                            </div>
                                            <button type="button" id="add-policy-btn" class="btn btn-sm btn-info mt-2">
                                                <i class="fas fa-plus"></i> Add Policy
                                            </button>
                                        </div>

                                        <div class="col-md-12">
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
