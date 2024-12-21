@extends('frontend.master')

@section('frontend_title', 'User Profile | Trip Travello')

@section('frontend_content')

    <section class="user-area padding-top-100px padding-bottom-60px">

        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <h3 class="title font-size-24">User Details</h3>
                    <div class="card-item user-card card-item-list mt-4 mb-0">
                        <div class="card-img">
                            <img src="{{ asset('user_profile.jpg') }}" alt="user image" class="h-auto" />
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">TechyDevs</h3>
                            <div class="d-flex justify-content-between pt-3">
                                <ul class="list-items list-items-2 flex-grow-1">
                                    <li><span>Email:</span>contact@techydevs.com</li>
                                    <li><span>Phone:</span>+22 12345678</li>
                                    <li><span>Address:</span>2701 Spence Pl, Knoxville, USA</li>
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

                        <div class="tab-pane fade show active" id="edit-profile" role="tabpanel" aria-labelledby="edit-profile-tab">
                            <div class="form-box mb-0">
                                <div class="form-title-wrap">
                                    <h3 class="title">Contact Partner</h3>
                                </div>
                                <div class="form-content">
                                    <div class="contact-form-action">
                                        <form method="post">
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
                                                    <input class="form-control" type="text" name="name" placeholder="Enter full name" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Email Address</label>
                                                <div class="form-group">
                                                    <span class="la la-envelope-o form-icon"></span>
                                                    <input class="form-control" type="email" name="email" placeholder="Enter email address" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Phone Number</label>
                                                <div class="form-group">
                                                    <span class="la la-phone form-icon"></span>
                                                    <input class="form-control" type="text" name="phone" placeholder="Enter phone number" />
                                                </div>
                                            </div>
                                            <div class="input-box">
                                                <label class="label-text">Address</label>
                                                <div class="form-group">
                                                    <span class="la la-map form-icon"></span>
                                                    <input class="form-control" type="text" name="address" placeholder="Enter address" />
                                                </div>
                                            </div>
                                            {{-- <div class="input-box">
                                                <label class="label-text">Message</label>
                                                <div class="form-group">
                                                    <span class="la la-pencil form-icon"></span>
                                                    <textarea class="message-control form-control" name="message" placeholder="Write message"></textarea>
                                                </div>
                                            </div> --}}
                                            <div class="btn-box">
                                                <button type="submit" class="theme-btn">
                                                    Save Changes
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end contact-form-action -->
                                </div>
                                <!-- end form-content -->
                            </div>
                        </div>

                        <div class="tab-pane fade" id="change-password" role="tabpanel" aria-labelledby="change-password-tab">
                            <div class="form-box mb-0">
                                <div class="form-title-wrap">
                                    <h3 class="title">Change Password</h3>
                                </div>
                                <div class="form-content">
                                    <div class="contact-form-action">
                                        <form method="post" action="{{ route('user.password.update') }}">
                                            @csrf
                                            @include('widgets.errors')
                                            @include('widgets.success')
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
