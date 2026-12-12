<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FlightBooking;
use App\Models\HotelBooking;
use App\Models\TourPackageConfirmation;
use App\Models\UmrahHajjConfirmation;
use App\Models\User;
use App\Models\VisaConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UserController extends Controller
{
    public function UserProfile()
    {
        $id = Auth::user()->id;

        $userData = User::find($id);

        // Bookings saved with user_id
        $hotelBookings  = HotelBooking::with(['hotel', 'room'])->where('user_id', $id)->latest()->get();
        $flightBookings = FlightBooking::where('user_id', $id)->latest()->get();

        // Bookings saved with contact info (match by email or phone)
        $byContact = function ($query) use ($userData) {
            $query->where(function ($q) use ($userData) {
                $q->where('user_email', $userData->email);
                if ($userData->phone) {
                    $q->orWhere('user_phone', $userData->phone);
                }
            });
        };

        $visaBookings      = VisaConfirmation::with('visa')->where($byContact)->latest()->get();
        $umrahHajjBookings = UmrahHajjConfirmation::with('umrahHajj')->where($byContact)->latest()->get();
        $tourBookings      = TourPackageConfirmation::with('tourPackage')->where($byContact)->latest()->get();

        return view('frontend.user_dashboard.user_profile', compact(
            'userData', 'hotelBookings', 'flightBookings', 'visaBookings', 'umrahHajjBookings', 'tourBookings'
        ));
    } // End Method

    public function UserRegistrationStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:100',
                'email' => 'required|email|unique:users|max:100',
                'phone' => 'required|unique:users|max:20',
                'password' => 'required|confirmed|min:8|max:20',
                'address' => 'required|max:255',
            ],
            [
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
                'email.required' => 'Email is required',
                'email.email' => 'Email is not valid',
                'email.unique' => 'Email already exists',
                'email.max' => 'Email is too long',
                'phone.required' => 'Phone is required',
                'phone.unique' => 'Phone already exists',
                'phone.max' => 'Phone is too long',
                'password.required' => 'Password is required',
                'password.confirmed' => 'Password does not match with confirm password',
                'password.min' => 'Password must be at least 8 characters',
                'password.max' => 'Password must be less than 20 characters',
                'address.required' => 'Address is required',
                'address.max' => 'Address is too long',
            ],
        );

        try {
            if ($validator->fails()) {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => $validator->errors()->first(),
                    ],
                    422,
                );
            }

            $data = new User();
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;
            $data->password = Hash::make($request->password);
            $data->address = $request->address;
            $data->thumbnail = 'user_profile.jpg';
            $data->save();

            DB::commit();

            return response()->json(
                [
                    'status' => 'success',
                    'message' => 'New User Created Successfully. Please Login.',
                ],
                200,
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating new user: ' . $e->getMessage());

            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'Error occurred while creating new user!',
                ],
                500,
            );
        }
    } // End Method

    public function UserLogin(Request $request)
    {
        $validator = Validator::make(
            $request->only(['email', 'password']),
            [
                'email' => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required' => 'Email is required',
                'email.email' => 'Email is not valid',
                'password.required' => 'Password is required',
            ],
        );

        try {
            if ($validator->fails()) {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => $validator->errors()->first(),
                    ],
                    422,
                );
            }

            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
                'status' => 'active',
            ];

            if (Auth::attempt($credentials)) {
                return response()->json(
                    [
                        'status' => 'success',
                        'message' => 'User Login Successfully',
                    ],
                    200,
                );
            } else {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => 'Email or Password is not valid!',
                    ],
                    401,
                );
            }
        } catch (\Exception $e) {
            Log::error('Error occurred while logging in user: ' . $e->getMessage());

            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'Something went wrong!',
                ],
                500,
            );
        }
    } // End Method

    public function UserLogout(Request $request)
    {
        try {
            // Perform logout
            Auth::guard('web')->logout();
            $request->session()->regenerateToken();

            // Redirect to the frontend.index route
            return redirect()->route('frontend.index')->with('success', 'User Logout Successfully');
        } catch (\Exception $e) {
            Log::error('Error occurred during logout: ' . $e->getMessage());

            return redirect()->route('frontend.index')->with('error', 'Something went wrong during logout!');
        }
    }

    public function UserProfileUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'name' => 'required|max:100',
                'email' => 'required|max:100',
                'thumbnail' => 'image|max:1024',
                'phone' => 'nullable|unique:users,phone,' . $request->id,
            ],
            [
                'id.required' => 'ID is required',
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
                'email.required' => 'Email is required',
                'email.max' => 'Email is too long',
                'thumbnail.image' => 'Thumbnail must be an image',
                'thumbnail.max' => 'Thumbnail must be less than 1MB',
                'phone.unique' => 'Phone already exists',
            ],
        );

        try {
            $data = User::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->name = $request->name;
            $data->email = $request->email;
            $data->address = $request->address;

            if ($request->phone) {
                $data->phone = $request->phone;
            }

            if ($request->file('thumbnail')) {
                // Delete old image (never the shared default image)
                $oldPath = base_path('public/' . $data->thumbnail);
                if ($data->thumbnail && $data->thumbnail !== 'user_profile.jpg' && is_file($oldPath)) {
                    @unlink($oldPath);
                }
                if (! is_dir(base_path('public/uploads/user_profile'))) {
                    mkdir(base_path('public/uploads/user_profile'), 0755, true);
                }
                $thumbnail = $request->file('thumbnail');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $thumbnail->getClientOriginalExtension();
                $image = $manager->read($thumbnail);
                // $image->resize(1600, 700);
                $image->toJpeg(80)->save(base_path('public/uploads/user_profile/' . $name_gen));
                $data->thumbnail = 'uploads/user_profile/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->back()->with('success', 'User Profile Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating user profile: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function UserPasswordUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'old_password' => 'required',
                'new_password' => 'required|min:8|confirmed',
            ],
            [
                'id.required' => 'ID is required',
                'old_password.required' => 'Current Password is required',
                'new_password.required' => 'New Password is required',
                'new_password.min' => 'New Password must be at least 8 characters',
                'new_password.confirmed' => 'New Password confirmation does not match',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $user = User::findOrFail($request->id);
            if (!$user || !Hash::check($request->old_password, $user->password)) {
                return redirect()->back()->with('error', 'Current Password does not match');
            }

            $user->password = Hash::make($request->new_password);
            $user->save();

            return redirect()->back()->with('success', 'User Password Updated Successfully');
        } catch (\Exception $e) {
            Log::error('Error occurred while updating user password: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function FrontendUserLogin()
    {
        return view('frontend.pages_auth.login');
    } // End Method

    public function HotelBookingLogin(Request $request)
    {
        $validator = Validator::make(
            $request->only(['phone', 'password']),
            [
                'phone' => ['required'],
                'password' => ['required'],
            ],
            [
                'phone.required' => 'Phone is required',
                'password.required' => 'Password is required',
            ],
        );

        try {
            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $user = User::where('phone', $request->phone)->first();

            // Account removed by admin
            if (!$user) {
                return $this->loginFailed(
                    $request,
                    'Account Not Found',
                    'We could not find an account for this phone number. If your account was deleted or you believe this is a mistake, you are no longer permitted to sign in. Please contact the administrator for assistance.',
                    404,
                );
            }

            // Account deactivated by admin (only reveal after the password is verified)
            if ($user->status !== 'active' && Hash::check($request->password, $user->password)) {
                return $this->loginFailed(
                    $request,
                    'Access Restricted',
                    'Your account has been deactivated and you are restricted from signing in. Please contact the administrator to restore access.',
                    403,
                );
            }

            $credentials = [
                'phone' => $request->phone,
                'password' => $request->password,
                'status' => 'active',
            ];

            if (Auth::attempt($credentials)) {
                if ($request->ajax()) {
                    return response()->json(['status' => 'success', 'message' => 'User Login Successfully'], 200);
                }

                $notification = [
                    'message' => 'User Login Successfully',
                    'alert-type' => 'success',
                ];

                return redirect()->intended(route('user.profile'))->with($notification);
            }

            return $this->loginFailed($request, 'Login Failed', 'Phone or Password is not valid', 401);
        } catch (\Exception $e) {
            Log::error('Error occurred while login user: ' . $e->getMessage());

            return $this->loginFailed($request, 'Error', 'Something Went Wrong!', 500);
        }
    }

    private function loginFailed(Request $request, string $title, string $message, int $code)
    {
        if ($request->ajax()) {
            return response()->json(['status' => 'error', 'title' => $title, 'message' => $message], $code);
        }

        return redirect()->back()->with(['message' => $message, 'alert-type' => 'error']);
    }

    public function FrontendUserRegister()
    {
        return view('frontend.pages_auth.register');
    } // End Method

    public function FrontendUserRegisterStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:100',
                'email' => 'required|email|unique:users|max:100',
                'phone' => 'required|unique:users|max:20',
                'password' => 'required|confirmed|min:8|max:20',
                'address' => 'required|max:255',
            ],
            [
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
                'email.required' => 'Email is required',
                'email.email' => 'Email is not valid',
                'email.unique' => 'Email already exists',
                'email.max' => 'Email is too long',
                'phone.required' => 'Phone is required',
                'phone.unique' => 'Phone already exists',
                'phone.max' => 'Phone is too long',
                'password.required' => 'Password is required',
                'password.confirmed' => 'Password does not match with confirm password',
                'password.min' => 'Password must be at least 8 characters',
                'password.max' => 'Password must be less than 20 characters',
                'address.required' => 'Address is required',
                'address.max' => 'Address is too long',
            ],
        );

        try {
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $data = new User();
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;
            $data->password = Hash::make($request->password);
            $data->address = $request->address;
            $data->thumbnail = 'user_profile.jpg';
            $data->save();

            DB::commit();

            $notification = [
                'message' => 'New User Created Successfully. Please Login.',
                'alert-type' => 'success',
            ];

            return redirect()->route('frontend.user.login')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating new user: ' . $e->getMessage());

            $notification = [
                'message' => 'Error occurred while creating new user!',
                'alert-type' => 'error',
            ];

            return redirect()->back()->with($notification);
        }
    } // End Method
}
