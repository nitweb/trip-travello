<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function UserRegistration(Request $request)
{
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->password = Hash::make($request->password);

    $user->save(); // This will save the user in the database.

    $notification = [
        'message' => 'New User Created Successfully',
        'alert-type' => 'success',
    ];

    return redirect()->back()->with($notification);
} // End Method

}
