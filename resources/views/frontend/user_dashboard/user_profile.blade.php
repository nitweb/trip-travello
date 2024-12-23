@extends('frontend.master')

@section('frontend_title', 'User Profile | Trip Travello')

@section('frontend_content')

    <section class="user-area padding-top-100px padding-bottom-60px">

        <div class="container">

            @include('widgets.errors')
            @include('widgets.success')

            <div class="row">
                <div class="col-lg-12">
                    <h3 class="title font-size-24">User Details</h3>
                    <div class="card-item user-card card-item-list mt-4 mb-0">
                        <div class="card-img">
                            <img src="{{ asset(Auth::user()->thumbnail) }}" alt="user image" class="h-auto" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">{{ Auth::user()->name }}</h3>
                            <div class="d-flex justify-content-between pt-3">
                                <ul class="list-items list-items-2 flex-grow-1">
                                    <li><span>Email:</span>{{ Auth::user()->email }}</li>
                                    <li><span>Phone:</span>{{ Auth::user()->phone }}</li>
                                    <li><span>Address:</span>{{ Auth::user()->address }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row padding-top-70px">

                <div class="col-lg-9">
                    <h3 class="title font-size-24">User Information</h3>

                    <div class="section-tab section-tab-3 pt-4 pb-5">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="edit-profile-tab" data-bs-toggle="tab" href="#edit-profile" role="tab" aria-controls="edit-profile" aria-selected="true">
                                    Edit Profile
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="change-password-tab" data-bs-toggle="tab" href="#change-password" role="tab" aria-controls="change-password" aria-selected="false">
                                    Change Password
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content margin-bottom-40px" id="myTabcontent">

                        {{-- #################### Edit Profile #################### --}}
                        <div class="tab-pane fade show active" id="edit-profile" role="tabpanel" aria-labelledby="edit-profile-tab">
                            <div class="form-box mb-0">
                                <div class="form-title-wrap">
                                    <h3 class="title">User Edit Profile</h3>
                                </div>
                                <div class="form-content">
                                    <div class="contact-form-action">
                                        <form method="post" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ Auth::user()->id }}">
                                            <div class="input-box">
                                                <label class="label-text">Profile Image</label>
                                                <div class="form-group">
                                                    <span class="la la-image form-icon"></span>
                                                    <input class="form-control" type="file" name="thumbnail" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Full Name</label>
                                                <div class="form-group">
                                                    <span class="la la-user form-icon"></span>
                                                    <input class="form-control" type="text" name="name" value="{{ Auth::user()->name }}" placeholder="Enter full name" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Email Address</label>
                                                <div class="form-group">
                                                    <span class="la la-envelope-o form-icon"></span>
                                                    <input class="form-control" type="email" name="email" value="{{ Auth::user()->email }}" placeholder="Enter email address" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Phone Number</label>
                                                <div class="form-group">
                                                    <span class="la la-phone form-icon"></span>
                                                    <input class="form-control" type="text" name="phone" value="{{ Auth::user()->phone }}" placeholder="Enter phone number" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Address</label>
                                                <div class="form-group">
                                                    <span class="la la-map form-icon"></span>
                                                    <input class="form-control" type="text" name="address" value="{{ Auth::user()->address }}" placeholder="Enter address" />
                                                </div>
                                            </div>
                                            <div class="btn-box">
                                                <button type="submit" class="theme-btn">
                                                    Save Changes
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- #################### Change Password #################### --}}
                        <div class="tab-pane fade" id="change-password" role="tabpanel" aria-labelledby="change-password-tab">
                            <div class="form-box mb-0">
                                <div class="form-title-wrap">
                                    <h3 class="title">User Change Password</h3>
                                </div>
                                <div class="form-content">
                                    <div class="contact-form-action">
                                        <form method="post" action="{{ route('user.password.update') }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ Auth::user()->id }}">
                                            <div class="input-box">
                                                <label class="label-text">Current Password</label>
                                                <div class="form-group">
                                                    <span class="la la-user form-icon"></span>
                                                    <input class="form-control" type="password" name="old_password" placeholder="Enter name" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">New Password</label>
                                                <div class="form-group">
                                                    <span class="la la-user form-icon"></span>
                                                    <input class="form-control" type="password" name="new_password" placeholder="Enter name" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Current Password</label>
                                                <div class="form-group">
                                                    <span class="la la-user form-icon"></span>
                                                    <input class="form-control" type="password" name="new_password_confirmation" placeholder="Enter name" />
                                                </div>
                                            </div>
                                            <div class="btn-box">
                                                <button type="submit" class="theme-btn">
                                                    Save Changes
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
