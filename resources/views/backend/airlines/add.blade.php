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

                                <form id="form" action="{{ route('admin.airlines.store') }}" method="post" enctype="multipart/form-data" data-parsley-validate>

                                    @csrf

                                    <div class="form-group row">

                                        <div class="col-md-12 mb-4">
                                            <label class="col-form-label">Airline Logo [36px by 36px]</label>
                                            <div id="image-preview" class="image-preview">
                                                <label for="image-upload" id="image-label">Choose File</label>
                                                <input type="file" name="airline_logo" id="image-upload" data-parsley-required-message="Airline Logo is required*" required />
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="col-form-label">Airline Name</label>
                                            <input type="text" class="form-control @error('airline_name') is-invalid @enderror" name="airline_name" value="{{ old('airline_name') }}" data-parsley-required-message="Airline Name is required*" required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="col-form-label">Airline Description</label>
                                            <textarea class="summernote" name="airline_description" required data-parsley-required-message="Airline Description is required*">{{ old('airline_description') }}</textarea>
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

@endsection
