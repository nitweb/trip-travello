<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\TourPackageConfirmation;
use App\Models\TourPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function TourPackageList()
    {
        $title = 'Tour Package List';

        $tour_packages = TourPackage::orderBy('id', 'asc')->get();

        return view('backend.tour_package.list', compact('title', 'tour_packages'));
    } // End Method

    public function TourPackageAdd()
    {
        $title = 'Tour Package Add';

        return view('backend.tour_package.add', compact('title'));
    } // End Method

    public function TourPackageStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:100|unique:tour_packages',
                'address' => 'required',
                'day' => 'required|integer',
                'group_size' => 'required|integer',
                'min_age' => 'required|integer',
                'price' => 'required|numeric',
                'description' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
                'policies' => 'required|array',
                'policies.*' => 'required|string|max:255',
            ],
            [
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
                'name.unique' => 'Name already exists',
                'address.required' => 'Address is required',
                'day.required' => 'Day is required',
                'day.integer' => 'Day must be an integer',
                'group_size.required' => 'Group size is required',
                'group_size.integer' => 'Group size must be an integer',
                'min_age.required' => 'Min age is required',
                'min_age.integer' => 'Min age must be an integer',
                'price.required' => 'Price is required',
                'price.numeric' => 'Price must be a number',
                'description.required' => 'Description is required',
                'image.required' => 'Image is required',
                'image.image' => 'Image must be an image',
                'image.mimes' => 'Image must be a file of type: jpeg, png, jpg, gif, svg',
                'image.max' => 'Image must be less than 1MB',
                'policies.required' => 'At least one policy is required.',
                'policies.*.required' => 'Policy text cannot be empty.',
                'policies.*.string' => 'Invalid policy format.',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $data = new TourPackage();
            $data->name = $request->name;
            $data->slug = Str::slug($request->name);
            $data->address = $request->address;
            $data->day = $request->day;
            $data->group_size = $request->group_size;
            $data->min_age = $request->min_age;
            $data->price = $request->price;
            $data->discount_price = $request->discount_price;
            $data->total_price = $request->total_price;
            $data->description = $request->description;

            if ($request->file('image')) {
                $image = $request->file('image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $image = $manager->read($image);
                $image->resize(1080, 1080);
                $image->toJpeg(80)->save(base_path('public/uploads/tour_package/' . $name_gen));
                $data->image = 'uploads/tour_package/' . $name_gen;
            }

            $data->save();

            // --- Start: Save Tour Policies ---
            if ($request->has('policies')) {
                foreach ($request->policies as $policyText) {
                    if (!empty($policyText)) {
                        // Ensure we don't save empty policies
                        TourPolicy::create([
                            'tour_package_id' => $data->id,
                            'policies' => $policyText,
                        ]);
                    }
                }
            }
            // --- End: Save Tour Policies ---

            DB::commit();

            return redirect()->route('admin.tour.package.list')->with('success', 'Tour Package Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating tour package: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'Something Went Wrong! ' . $e->getMessage())
                ->withInput();
        }
    } // End Method

    public function TourPackageEdit($id)
    {
        $title = 'Tour Package Edit';

        $tour_package = TourPackage::findOrFail($id);

        return view('backend.tour_package.edit', compact('title', 'tour_package'));
    } // End Method

    public function TourPackageUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'name' => 'required|max:100',
                'address' => 'required',
                'day' => 'required|integer',
                'group_size' => 'required|integer',
                'min_age' => 'required|integer',
                'price' => 'required|numeric',
                'description' => 'required',
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:1024',
                'policies' => 'required|array',
                'policies.*' => 'required|string|max:255',
                'status' => 'required',
            ],
            [
                'id.required' => 'ID is required',
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
                'address.required' => 'Address is required',
                'day.required' => 'Day is required',
                'day.integer' => 'Day must be an integer',
                'group_size.required' => 'Group size is required',
                'group_size.integer' => 'Group size must be an integer',
                'min_age.required' => 'Min age is required',
                'min_age.integer' => 'Min age must be an integer',
                'price.required' => 'Price is required',
                'price.numeric' => 'Price must be a number',
                'description.required' => 'Description is required',
                'image.image' => 'Image must be an image',
                'image.mimes' => 'Image must be a file of type: jpeg, png, jpg, gif, svg',
                'image.max' => 'Image must be less than 1MB',
                'policies.required' => 'At least one policy is required.',
                'policies.*.required' => 'Policy text cannot be empty.',
                'policies.*.string' => 'Invalid policy format.',
                'status.required' => 'Status is required',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $data = TourPackage::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->name = $request->name;
            $data->slug = Str::slug($request->name);
            $data->address = $request->address;
            $data->day = $request->day;
            $data->group_size = $request->group_size;
            $data->min_age = $request->min_age;
            $data->price = $request->price;
            $data->discount_price = $request->discount_price;
            $data->total_price = $request->total_price;
            $data->description = $request->description;
            $data->status = $request->status;

            if ($request->file('image')) {
                if (file_exists(base_path('public/' . $data->image))) {
                    unlink(base_path('public/' . $data->image));
                }
                $image = $request->file('image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $image = $manager->read($image);
                $image->resize(1080, 1080);
                $image->toJpeg(80)->save(base_path('public/uploads/tour_package/' . $name_gen));
                $data->image = 'uploads/tour_package/' . $name_gen;
            }

            $data->save();

            // --- Start: Update Policies ---
            // 1. Delete all old policies for this package
            $data->policies()->delete();

            // 2. Create the new ones from the request
            if ($request->has('policies')) {
                foreach ($request->policies as $policyText) {
                    if (!empty($policyText)) {
                        TourPolicy::create([
                            'tour_package_id' => $data->id,
                            'policies' => $policyText,
                        ]);
                    }
                }
            }
            // --- End: Update Policies ---

            DB::commit();

            return redirect()->route('admin.tour.package.list')->with('success', 'Tour Package Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating tour package: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'Something Went Wrong! ' . $e->getMessage())
                ->withInput();
        }
    } // End Method

    public function TourPackageDelete($id)
    {
        DB::beginTransaction();

        try {
            $data = TourPackage::find($id);
            if (file_exists(base_path('public/' . $data->image))) {
                unlink(base_path('public/' . $data->image));
            }
            $data->delete();

            DB::commit();

            return redirect()->route('admin.tour.package.list')->with('success', 'Tour Package Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting tour package: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function TourPackageConfirmationList()
    {
        $title = 'Tour Package Confirmation List';

        $tour_package_confirmations = TourPackageConfirmation::latest()->get();

        return view('backend.tour_package.tour_package_confirmation', compact('title', 'tour_package_confirmations'));
    } // End Method

    public function TourPackageConfirmationStatusUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required', // Ensure the id exists in the visas table
                'status' => 'required|in:Pending,Confirmed,Cancelled',
            ],
            [
                'id.required' => 'ID is required.',
                'status.required' => 'Status is required.',
                'status.in' => 'Invalid status value.',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = TourPackageConfirmation::findOrFail($request->id);
            $data->status = $request->status;
            $data->save();

            DB::commit();

            return redirect()->route('admin.tour.package.confirmation.list')->with('success', 'Tour Package Confirmation Status Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while updating tour package confirmation status: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    public function TourPackageConfirmationDelete($id)
    {
        DB::beginTransaction();

        try {
            $data = TourPackageConfirmation::findOrFail($id);
            $data->delete();

            DB::commit();

            return redirect()->route('admin.tour.package.confirmation.list')->with('success', 'Tour Package Confirmation Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting tour package confirmation: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function TourPackageConfirmationDeleteSelected(Request $request)
    {
        $ids = $request->ids;
        if (!empty($ids)) {
            TourPackageConfirmation::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Selected tour package confirmations have been deleted successfully');
        }
        return redirect()->back()->with('error', 'No tour package confirmations selected for deletion');
    }
}
