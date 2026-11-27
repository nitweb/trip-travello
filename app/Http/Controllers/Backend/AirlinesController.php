<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Airlines;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AirlinesController extends Controller
{
    public function AirlineList()
    {
        $title = 'Airlines List';

        $airlines = Airlines::latest()->get();

        return view('backend.airlines.list', compact('title', 'airlines'));
    } // End Method

    public function AirlineAdd()
    {
        $title = 'Airline Add';

        return view('backend.airlines.add', compact('title'));
    } // End Method

    public function AirlineStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'airline_name' => 'required|max:100|unique:airlines,airline_name',
                'airline_description' => 'required',
                'airline_logo' => 'required|image:allow_svg|mimes:jpeg,png,jpg,gif,svg|max:1024',
            ],
            [
                'airline_name.required' => 'Airline name is required',
                'airline_name.max' => 'Airline name is too long',
                'airline_name.unique' => 'Airline name already exists',
                'airline_description.required' => 'Description is required',
                'airline_logo.required' => 'Logo is required',
                'airline_logo.image' => 'Logo must be an image',
                'airline_logo.mimes' => 'Logo must be a file of type: jpeg, png, jpg, gif, svg',
                'airline_logo.max' => 'Logo must be less than 1MB',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $data = new Airlines();
            $data->airline_name = $request->airline_name;
            $data->airline_slug = Str::slug($request->airline_name);
            $data->airline_description = $request->airline_description;

            if ($request->hasFile('airline_logo')) {
                $airline_logo = $request->file('airline_logo');
                $name_gen = hexdec(uniqid()) . '.' . $airline_logo->getClientOriginalExtension();
                $upload_path = 'uploads/airlines/';
                $full_path = public_path($upload_path . $name_gen);

                // Check if file is SVG
                if (strtolower($airline_logo->getClientOriginalExtension()) === 'svg') {
                    // Just move SVG as is (no resizing)
                    $airline_logo->move(public_path($upload_path), $name_gen);
                } else {
                    // Resize image to 36x36 using Intervention Image
                    $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                    $image = $manager->read($airline_logo->getPathname());
                    $image = $image->resize(36, 36);
                    $image->toJpeg()->save($full_path);
                }

                $data->airline_logo = $upload_path . $name_gen;
            }

            // dd($data);

            $data->save();

            DB::commit();

            return redirect()->route('admin.airlines.list')->with('success', 'Airline Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating airline: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function AirlineEdit($id)
    {
        $title = 'Airline Edit';

        $airline = Airlines::findOrFail($id);

        return view('backend.airlines.edit', compact('title', 'airline'));
    } // End Method

    public function AirlineUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'airline_name' => 'required|max:100|unique:airlines,airline_name',
                'airline_description' => 'required',
                'airline_logo' => 'image:allow_svg|mimes:jpeg,png,jpg,gif,svg|max:1024',
            ],
            [
                'id.required' => 'ID is required',
                'airline_name.required' => 'Airline name is required',
                'airline_name.max' => 'Airline name is too long',
                'airline_name.unique' => 'Airline name already exists',
                'airline_description.required' => 'Description is required',
                'airline_logo.image' => 'Logo must be an image',
                'airline_logo.mimes' => 'Logo must be a file of type: jpeg, png, jpg, gif, svg',
                'airline_logo.max' => 'Logo must be less than 1MB',
                'status.required' => 'Status is required',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $data = Airlines::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->airline_name = $request->airline_name;
            $data->airline_slug = Str::slug($request->airline_name);
            $data->airline_description = $request->airline_description;
            if ($request->filled('status')) {
                $data->status = $request->status;
            }

            if ($request->hasFile('airline_logo')) {
                // Delete old logo if exists
                if ($data->airline_logo && file_exists(public_path($data->airline_logo))) {
                    unlink(public_path($data->airline_logo));
                }
                $airline_logo = $request->file('airline_logo');
                $name_gen = hexdec(uniqid()) . '.' . $airline_logo->getClientOriginalExtension();
                $upload_path = 'uploads/airlines/';
                $full_path = public_path($upload_path . $name_gen);

                // Check if file is SVG
                if (strtolower($airline_logo->getClientOriginalExtension()) === 'svg') {
                    // Just move SVG as is (no resizing)
                    $airline_logo->move(public_path($upload_path), $name_gen);
                } else {
                    // Resize image to 36x36 using Intervention Image
                    $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                    $image = $manager->read($airline_logo->getPathname());
                    $image = $image->resize(36, 36);
                    $image->toJpeg()->save($full_path);
                }

                $data->airline_logo = $upload_path . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.airlines.list')->with('success', 'Airline Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating airlines: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function AirlineDelete($id)
    {
        DB::beginTransaction();

        try {
            $data = Airlines::find($id);
            if (file_exists(base_path('public/' . $data->airline_logo))) {
                unlink(base_path('public/' . $data->airline_logo));
            }
            $data->delete();

            DB::commit();

            return redirect()->route('admin.airlines.list')->with('success', 'Airline Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting airline: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method
}
