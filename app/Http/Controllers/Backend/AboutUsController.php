<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AboutUsController extends Controller
{
    public function AboutUsList()
    {
        $title = 'About Us';

        $about_us = AboutUs::where('id', 1)->latest()->take(1)->get();

        return view('backend.about_us.list', compact('title', 'about_us'));
    } // End Method

    public function AboutUsEdit($id)
    {
        $title = 'About Us Edit';

        $about_us = AboutUs::where('id', 1)->take(1)->get()->first();

        return view('backend.about_us.edit', compact('title', 'about_us'));
    } // End Method

    public function AboutUsUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'description' => 'required',
                'about_us_image' => 'image|max:1024',
            ],
            [
                'id.required' => 'ID is required',
                'description.required' => 'Description is required',
                'about_us_image.image' => 'Image must be an image',
                'about_us_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = AboutUs::where('id', 1)->take(1)->first();
            if (!$data) {
                abort(404);
            }
            $data->description = $request->description;
            $data->updated_by = Auth::user()->id;

            if ($request->file('about_us_image')) {
                if (file_exists(base_path('public/' . $data->about_us_image))) {
                    unlink(base_path('public/' . $data->about_us_image));
                }
                $about_us_image = $request->file('about_us_image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $about_us_image->getClientOriginalExtension();
                $image = $manager->read($about_us_image);
                $image->resize(600, 546);
                $image->toJpeg(80)->save(base_path('public/uploads/about_us/' . $name_gen));
                $data->about_us_image = 'uploads/about_us/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.about-us.list')->with('success', 'About Us Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating about us: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function WhoWeAreList()
    {
        $title = 'Who We Are?';

        $who_we_are = AboutUs::where('id', '=', 2)->latest()->take(1)->get();

        return view('backend.about_us.who_we_are.list', compact('title', 'who_we_are'));
    } // End Method

    public function WhoWeAreEdit($id)
    {
        $title = 'Who We Are? Edit';

        $who_we_are = AboutUs::where('id', '=', 2)->take(1)->get()->first();

        return view('backend.about_us.who_we_are.edit', compact('title', 'who_we_are'));
    } // End Method

    public function WhoWeAreUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'description' => 'required',
                'about_us_image' => 'image|max:1024',
            ],
            [
                'id.required' => 'ID is required',
                'description.required' => 'Description is required',
                'about_us_image.image' => 'Image must be an image',
                'about_us_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = AboutUs::where('id', '=', 2)->take(1)->first();
            if (!$data) {
                abort(404);
            }
            $data->description = $request->description;
            $data->updated_by = Auth::user()->id;

            if ($request->file('about_us_image')) {
                if (file_exists(base_path('public/' . $data->about_us_image))) {
                    unlink(base_path('public/' . $data->about_us_image));
                }
                $about_us_image = $request->file('about_us_image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $about_us_image->getClientOriginalExtension();
                $image = $manager->read($about_us_image);
                // $image->resize(464, 500);
                $image->toJpeg(80)->save(base_path('public/uploads/about_us/' . $name_gen));
                $data->about_us_image = 'uploads/about_us/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.who-we-are.list')->with('success', 'Who We Are Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating who we are: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function WhatWeDoList()
    {
        $title = 'What We Do?';

        $what_we_do = AboutUs::where('id', '=', 3)->latest()->take(1)->get();

        return view('backend.about_us.what_we_do.list', compact('title', 'what_we_do'));
    } // End Method

    public function WhatWeDoEdit($id)
    {
        $title = 'What We Do? Edit';

        $what_we_do = AboutUs::where('id', '=', 3)->take(1)->get()->first();

        return view('backend.about_us.what_we_do.edit', compact('title', 'what_we_do'));
    } // End Method

    public function WhatWeDoUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'description' => 'required',
                'about_us_image' => 'image|max:1024',
            ],
            [
                'id.required' => 'ID is required',
                'description.required' => 'Description is required',
                'about_us_image.image' => 'Image must be an image',
                'about_us_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = AboutUs::where('id', '=', 3)->take(1)->first();
            if (!$data) {
                abort(404);
            }
            $data->description = $request->description;
            $data->updated_by = Auth::user()->id;

            if ($request->file('about_us_image')) {
                if (file_exists(base_path('public/' . $data->about_us_image))) {
                    unlink(base_path('public/' . $data->about_us_image));
                }
                $about_us_image = $request->file('about_us_image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $about_us_image->getClientOriginalExtension();
                $image = $manager->read($about_us_image);
                // $image->resize(464, 500);
                $image->toJpeg(80)->save(base_path('public/uploads/about_us/' . $name_gen));
                $data->about_us_image = 'uploads/about_us/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.what-we-do.list')->with('success', 'What We Do Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating what we do: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function OurMissionList()
    {
        $title = 'Our Mission';

        $our_mission = AboutUs::where('id', '=', 4)->latest()->take(1)->get();

        return view('backend.about_us.our_mission.list', compact('title', 'our_mission'));
    } // End Method

    public function OurMissionEdit($id)
    {
        $title = 'Our Mission Edit';

        $our_mission = AboutUs::where('id', '=', 4)->take(1)->get()->first();

        return view('backend.about_us.our_mission.edit', compact('title', 'our_mission'));
    } // End Method

    public function OurMissionUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'description' => 'required',
                'about_us_image' => 'image|max:1024',
            ],
            [
                'id.required' => 'ID is required',
                'description.required' => 'Description is required',
                'about_us_image.image' => 'Image must be an image',
                'about_us_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = AboutUs::where('id', '=', 4)->take(1)->first();
            if (!$data) {
                abort(404);
            }
            $data->description = $request->description;
            $data->updated_by = Auth::user()->id;

            if ($request->file('about_us_image')) {
                if (file_exists(base_path('public/' . $data->about_us_image))) {
                    unlink(base_path('public/' . $data->about_us_image));
                }
                $about_us_image = $request->file('about_us_image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $about_us_image->getClientOriginalExtension();
                $image = $manager->read($about_us_image);
                // $image->resize(464, 500);
                $image->toJpeg(80)->save(base_path('public/uploads/about_us/' . $name_gen));
                $data->about_us_image = 'uploads/about_us/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.our-mission.list')->with('success', 'Our Mission Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating our mission: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method
}
