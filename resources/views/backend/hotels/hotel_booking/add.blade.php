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
                                    <a href="{{ URL::previous() }}" class="btn btn-sm btn-dark"> <i class="fas fa-arrow-left"></i> Back</a>
                                </h4>
                            </div>

                            <div class="card-body">

                                @include('widgets.errors')

                                <form id="form" action="{{ route('admin.hotel-booking.store') }}" method="post" data-parsley-validate>

                                    @csrf


                                    <div class="form-group row mb-4">
                                        <div class="col-md-6">
                                            <label class="col-form-label">Check In Date</label>
                                            <input type="date" class="form-control @error('check_in_date') is-invalid @enderror" name="check_in_date" value="{{ old('check_in_date') }}" data-parsley-required-message="Check In Date is required*" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="col-form-label">Check Out Date</label>
                                            <input type="date" class="form-control @error('check_out_date') is-invalid @enderror" name="check_out_date" value="{{ old('check_out_date') }}" data-parsley-required-message="Check Out Date is required*" required>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-4">
                                            <label class="col-form-label">Adults</label>
                                            <input type="number" min="0" class="form-control @error('adults') is-invalid @enderror" name="adults" value="{{ old('adults') }}" data-parsley-required-message="Adults is required*" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="col-form-label">Children</label>
                                            <input type="number" min="0" class="form-control @error('children') is-invalid @enderror" name="children" value="{{ old('children') }}" data-parsley-required-message="Children is required*" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="col-form-label">Infants</label>
                                            <input type="number" min="0" class="form-control @error('infants') is-invalid @enderror" name="infants" value="{{ old('infants') }}" data-parsley-required-message="Infants is required*" required>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <div class="col-md-8">
                                            <label class="col-form-label">Total Price</label>
                                            <input type="text" class="form-control @error('total_price') is-invalid @enderror" name="total_price" value="{{ old('total_price') }}" data-parsley-required-message="Total Price is required*" required>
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

@endsection
