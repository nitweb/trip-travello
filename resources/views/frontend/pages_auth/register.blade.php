@extends('frontend.master')

@section('frontend_title', 'User Register | Trip Travello')

@section('frontend_content')


    <section class="error-area section--padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto">
                    <div class="section-heading padding-top-35px">
                        <h2 class="sec__title mb-0">Sign Up</h2>
                        <p class="sec__desc pt-3">
                            Hello! Welcome Create a New Account
                        </p>
                    </div>
                    <div class="contact-form-action card border mt-4 p-4" style="background-color: #f9f9f9">
                        <form method="post" action="{{ route('user.registration.store') }}">

                            @csrf

                            <div class="input-box">
                                <label class="label-text">Full Name</label>
                                <div class="form-group">
                                    <span class="la la-user form-icon"></span>
                                    <input class="form-control" type="text" name="name"
                                        placeholder="Type your full name" required />
                                </div>
                            </div>

                            <div class="input-box">
                                <label class="label-text">Email Address</label>
                                <div class="form-group">
                                    <span class="la la-envelope form-icon"></span>
                                    <input class="form-control" type="email" name="email" placeholder="Type your email"
                                        required />
                                </div>
                            </div>

                            <div class="input-box">
                                <label class="label-text">Phone Number</label>
                                <div class="form-group">
                                    <span class="la la-user form-icon"></span>
                                    <input class="form-control" type="text" name="phone"
                                        placeholder="Type your phone number" required />
                                </div>
                            </div>

                            <div class="input-box">
                                <label class="label-text">Password</label>
                                <div class="form-group">
                                    <span class="la la-lock form-icon"></span>
                                    <input class="form-control" type="password" name="password" placeholder="Type password"
                                        required />
                                </div>
                            </div>

                            <div class="input-box">
                                <label class="label-text">Repeat Password</label>
                                <div class="form-group">
                                    <span class="la la-lock form-icon"></span>
                                    <input class="form-control" type="password" name="password_confirmation"
                                        placeholder="Type password again" required />
                                </div>
                            </div>

                            <div class="input-box">
                                <label class="label-text">Address</label>
                                <div class="form-group">
                                    <span class="la la-map-marked form-icon"></span>
                                    <input class="form-control" type="text" name="address"
                                        placeholder="Type your address" required />
                                </div>
                            </div>

                            <div class="btn-box pt-3 pb-4">
                                <button type="submit" class="theme-btn w-100">
                                    Register Account
                                </button>
                            </div>

                            <div class="d-flex align-items-center justify-content-center">
                                <p class="font-size-14">
                                    Already have an account?
                                    <a href="{{ route('frontend.user.login') }}">
                                        Login
                                    </a>
                                </p>
                            </div>

                        </form>
                    </div>
                </div>
                <!-- end col-lg-7 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>

@endsection
