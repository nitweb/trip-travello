<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class HotelController extends Controller
{
    public function HotelList()
    {
        $title = 'Hotels List';
        $hotels = Hotel::with('rooms')->get();
        return view('backend.hotels.list', compact('title', 'hotels'));
    }

    public function HotelAdd()
    {
        $title = 'Hotel Add';
        return view('backend.hotels.add', compact('title'));
    }

    public function HotelStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:hotels|max:100',
                'address' => 'nullable|string',
                'city' => 'nullable|string',
                'state' => 'nullable|string',
                'country' => 'nullable|string',
                'zip_code' => 'nullable|string|max:10',
                'stars' => 'nullable|integer|min:1|max:5',
                'description' => 'nullable|string',
                'image' => 'nullable|image|max:2048',
                'cover_image' => 'nullable|image|max:2048',
            ],
            [
                'name.required' => 'Name is required',
                'name.unique' => 'Name already exists',
                'name.max' => 'Name is too long',
                'address.string' => 'Address must be a string',
                'city.string' => 'City must be a string',
                'state.string' => 'State must be a string',
                'country.string' => 'Country must be a string',
                'zip_code.string' => 'Zip code must be a string',
                'zip_code.max' => 'Zip code must not be greater than 10 characters',
                'stars.integer' => 'Stars must be an integer',
                'stars.min' => 'Stars must be at least 1',
                'stars.max' => 'Stars must not be greater than 5',
                'description.string' => 'Description must be a string',
                'image.image' => 'Image must be an image',
                'image.max' => 'Image must not be greater than 2MB',
                'cover_image.image' => 'Cover image must be an image',
                'cover_image.max' => 'Cover image must not be greater than 2MB',
            ],
        );

        try {
            $data = new Hotel();
            $data->name = $request->name;
            $data->slug = strtolower(str_replace(' ', '-', $request->name));
            $data->address = $request->address;
            $data->city = $request->city;
            $data->state = $request->state;
            $data->country = $request->country;
            $data->zip_code = $request->zip_code;
            $data->discount_price = $request->discount_price;
            $data->stars = $request->stars;
            $data->description = $request->description;

            if ($request->file('image')) {
                $image = $request->file('image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $image = $manager->read($image);
                $image->cover(786, 442);
                $image->toJpeg(80)->save(base_path('public/uploads/hotels/' . $name_gen));
                $data->image = 'uploads/hotels/' . $name_gen;
            }

            if ($request->file('cover_image')) {
                $cover = $request->file('cover_image');
                $manager = new ImageManager(new Driver());
                $cover_name = hexdec(uniqid()) . '.jpg';
                $manager->read($cover)->cover(1600, 238)->toJpeg(80)->save(base_path('public/uploads/hotels/' . $cover_name));
                $data->cover_image = 'uploads/hotels/' . $cover_name;
            }

            $this->fillBookingFields($data, $request);
            $data->save();

            DB::commit();

            return redirect()->route('admin.hotel.list')->with('success', 'Hotel Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating hotel: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    }

    public function HotelEdit($id)
    {
        $title = 'Hotel Edit';

        $hotel = Hotel::findOrFail($id);

        return view('backend.hotels.edit', compact('title', 'hotel'));
    }

    public function HotelUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'name' => 'required|unique:hotels|max:100',
                'address' => 'nullable|string',
                'city' => 'nullable|string',
                'state' => 'nullable|string',
                'country' => 'nullable|string',
                'zip_code' => 'nullable|string|max:10',
                'stars' => 'nullable|integer|min:1|max:5',
                'description' => 'nullable|string',
                'image' => 'nullable|image|max:2048',
                'cover_image' => 'nullable|image|max:2048',
            ],
            [
                'id.required' => 'ID is required',
                'name.required' => 'Name is required',
                'name.unique' => 'Name already exists',
                'name.max' => 'Name is too long',
                'address.string' => 'Address must be a string',
                'city.string' => 'City must be a string',
                'state.string' => 'State must be a string',
                'country.string' => 'Country must be a string',
                'zip_code.string' => 'Zip code must be a string',
                'zip_code.max' => 'Zip code must not be greater than 10 characters',
                'stars.integer' => 'Stars must be an integer',
                'stars.min' => 'Stars must be at least 1',
                'stars.max' => 'Stars must not be greater than 5',
                'description.string' => 'Description must be a string',
                'image.image' => 'Image must be an image',
                'image.max' => 'Image must not be greater than 2MB',
                'cover_image.image' => 'Cover image must be an image',
                'cover_image.max' => 'Cover image must not be greater than 2MB',
                'status.required' => 'Status is required',
            ],
        );

        try {
            $data = Hotel::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->name = $request->name;
            $data->slug = strtolower(str_replace(' ', '-', $request->name));
            $data->address = $request->address;
            $data->city = $request->city;
            $data->state = $request->state;
            $data->country = $request->country;
            $data->zip_code = $request->zip_code;
            $data->discount_price = $request->discount_price;
            $data->stars = $request->stars;
            $data->description = $request->description;
            if ($request->filled('status')) {
                $data->status = $request->status;
            }

            if ($request->file('image')) {
                if (file_exists(base_path('public/' . $data->image))) {
                    unlink(base_path('public/' . $data->image));
                }
                $image = $request->file('image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $image = $manager->read($image);
                $image->cover(786, 442);
                $image->toJpeg(80)->save(base_path('public/uploads/hotels/' . $name_gen));
                $data->image = 'uploads/hotels/' . $name_gen;
            }

            if ($request->file('cover_image')) {
                if ($data->cover_image && file_exists(base_path('public/' . $data->cover_image))) {
                    unlink(base_path('public/' . $data->cover_image));
                }
                $cover = $request->file('cover_image');
                $manager = new ImageManager(new Driver());
                $cover_name = hexdec(uniqid()) . '.jpg';
                $manager->read($cover)->cover(1600, 238)->toJpeg(80)->save(base_path('public/uploads/hotels/' . $cover_name));
                $data->cover_image = 'uploads/hotels/' . $cover_name;
            }

            $this->fillBookingFields($data, $request);
            $data->save();

            DB::commit();

            return redirect()->route('admin.hotel.list')->with('success', 'Hotel Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating hotel: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    }

    private function fillBookingFields(Hotel $hotel, Request $request): void
    {
        $hotel->amenities = $request->amenities;
        $hotel->check_in_time = $request->check_in_time;
        $hotel->check_out_time = $request->check_out_time;
        $hotel->cancellation_policy = $request->cancellation_policy;
        $hotel->child_policy = $request->child_policy;

        $gallery = $hotel->gallery ?? [];

        // Only files already in this hotel's gallery can be removed
        foreach (array_intersect($gallery, (array) $request->input('remove_gallery', [])) as $photo) {
            if (file_exists(base_path('public/' . $photo))) {
                unlink(base_path('public/' . $photo));
            }
            $gallery = array_diff($gallery, [$photo]);
        }

        $manager = new ImageManager(new Driver());
        foreach ((array) $request->file('gallery', []) as $file) {
            $name = hexdec(uniqid()) . '.jpg';
            $manager->read($file)->cover(786, 442)->toJpeg(80)->save(base_path('public/uploads/hotels/' . $name));
            $gallery[] = 'uploads/hotels/' . $name;
        }

        $hotel->gallery = array_values($gallery);
    }

    public function HotelDelete($id)
    {
        DB::beginTransaction();

        try {
            $hotel = Hotel::find($id);
            if (file_exists(base_path('public/' . $hotel->image))) {
                unlink(base_path('public/' . $hotel->image));
            }
            if ($hotel->cover_image && file_exists(base_path('public/' . $hotel->cover_image))) {
                unlink(base_path('public/' . $hotel->cover_image));
            }
            foreach ($hotel->gallery ?? [] as $photo) {
                if (file_exists(base_path('public/' . $photo))) {
                    unlink(base_path('public/' . $photo));
                }
            }
            $hotel->delete();

            DB::commit();

            return redirect()->route('admin.hotel.list')->with('success', 'Hotel Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting hotel: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    }
}
