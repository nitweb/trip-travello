<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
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

        return view('frontend.user_dashboard.user_profile', compact('userData'));
    } // End Method

    public function UserRegistrationStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:100',
                'designation' => 'required|max:100',
                'type' => 'required',
                'status' => 'required',
                'team_image' => 'required|image|max:1024',
            ],
            [
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
                'designation.required' => 'Designation is required',
                'designation.max' => 'Designation is too long',
                'type.required' => 'Type is required',
                'status.required' => 'Status is required',
                'team_image.required' => 'Image is required',
                'team_image.image' => 'Image must be an image',
                'team_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = new User();
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;
            $data->password = Hash::make($request->password);
            $data->address = $request->address;
            $data->thumbnail = 'user_profile.jpg';

            $data->save();

            DB::commit();

            return redirect()->back()->with('success', 'New User Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating new user: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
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
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            if (Auth::attempt($credentials)) {
                $notification = [
                    'message' => 'User Login Successfully',
                    'alert-type' => 'success',
                ];

                return redirect()->back()->with($notification);
            } else {
                $notification = [
                    'message' => 'Email or Password is not valid',
                    'alert-type' => 'error',
                ];

                return redirect()->back()->with($notification);
            }
        } catch (\Exception $e) {
            Log::error('Error occurred while login user: ' . $e->getMessage());

            $notification = [
                'message' => 'Something Went Wrong!',
                'alert-type' => 'error',
            ];

            return redirect()->back()->with($notification);
        }
    } // End Method

    public function UserLogout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $notification = [
            'message' => 'User Logout Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    } // End Method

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
            ],
            [
                'id.required' => 'ID is required',
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
                'email.required' => 'Email is required',
                'email.max' => 'Email is too long',
                'thumbnail.image' => 'Thumbnail must be an image',
                'thumbnail.max' => 'Thumbnail must be less than 1MB',
            ],
        );

        try {
            $data = User::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;
            $data->address = $request->address;

            if ($request->file('thumbnail')) {
                if (file_exists(base_path('public/' . $data->thumbnail))) {
                    unlink(base_path('public/' . $data->thumbnail));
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
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            if (Auth::attempt($credentials)) {
                $notification = [
                    'message' => 'User Login Successfully',
                    'alert-type' => 'success',
                ];

                return redirect()->back()->with($notification);
            } else {
                $notification = [
                    'message' => 'Email or Password is not valid',
                    'alert-type' => 'error',
                ];

                // return redirect()->back()->with($notification);
                return redirect('frontend.pages.confirm_hotel_booking')->with($notification);
            }
        } catch (\Exception $e) {
            Log::error('Error occurred while login user: ' . $e->getMessage());

            $notification = [
                'message' => 'Something Went Wrong!',
                'alert-type' => 'error',
            ];

            return redirect()->back()->with($notification);
        }
    } // End Method

    public function FrontendUserRegister()
    {
        return view('frontend.pages_auth.register');
    } // End Method
}
