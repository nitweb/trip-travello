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

                return redirect()->route('user.profile')->with($notification);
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

        return redirect('/')->with($notification);
    } // End Method

    public function UserPasswordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        if (!Hash::check($request->old_password, auth::user()->password)) {
            $notification = [
                'message' => 'Old Password Does not Match!',
                'alert-type' => 'error',
            ];

            return back()->withInput()->with($notification);
        }

        User::whereId(Auth::user()->id)->update([
            'password' => Hash::make($request->new_password),
        ]);

        $notification = [
            'message' => 'Password Change Successfully',
            'alert-type' => 'success',
        ];

        return back()->withInput()->with($notification);
    } // End Method
}
