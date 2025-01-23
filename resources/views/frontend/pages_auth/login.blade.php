    @extends('frontend.master')

    @section('frontend_title', 'User Login | Trip Travello')

    @section('frontend_content')


        <section class="error-area section--padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 mx-auto">
                        <div class="section-heading padding-top-35px">
                            <h2 class="sec__title mb-0">Login</h2>
                            <p class="sec__desc pt-3">
                                Hello! Welcome to your account
                            </p>
                        </div>
                        <div class="contact-form-action card border mt-4 p-4" style="background-color: #f9f9f9">
                            <form method="post" action="{{ route('hotel.booking.login') }}" data-parsley-validate>
                                @csrf
                                <div class="input-box">
                                    <label class="label-text">Phone</label>
                                    <div class="form-group">
                                        <span class="la la-user form-icon"></span>
                                        <input class="form-control" type="text" name="phone" placeholder="Type your phone number" required />
                                    </div>
                                </div>
                                <!-- end input-box -->
                                <div class="input-box">
                                    <label class="label-text">Password</label>
                                    <div class="form-group mb-2">
                                        <span class="la la-lock form-icon"></span>
                                        <input class="form-control" type="password" name="password" placeholder="Type your password" required />
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input" id="rememberchb" />
                                            <label for="rememberchb">Remember me</label>
                                        </div>
                                        <p class="forgot-password">
                                            <a href="recover.html">Forgot Password?</a>
                                        </p>
                                    </div>
                                </div>
                                <!-- end input-box -->
                                <div class="btn-box pt-3 pb-4">
                                    <button type="submit" class="theme-btn w-100">
                                        Login Account
                                    </button>
                                </div>
                                <div class="d-flex align-items-center justify-content-center">
                                    <p class="font-size-14">Don't have an account? <a href="{{ route('frontend.user.register') }}">Sign Up</a></p>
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
