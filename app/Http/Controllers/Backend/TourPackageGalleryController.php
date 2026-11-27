<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TourPackageGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class TourPackageGalleryController extends Controller
{
    public function TourGalleryList()
    {
        $title = 'Tour Package Gallery List';

        $tour_galleries = TourPackageGallery::orderBy('id', 'asc')->get();

        return view('backend.tour_package.gallery.list', compact('title', 'tour_galleries'));
    } // End Method

    public function TourGalleryAdd()
    {
        $title = 'Tour Package Gallery Add';

        // Fetch all tour packages
        $tourPackages = \App\Models\TourPackage::orderBy('id', 'asc')->get();

        return view('backend.tour_package.gallery.add', compact('title', 'tourPackages'));
    } // End Method

    public function TourGalleryStore(Request $request)
    {
        DB::beginTransaction();

        try {
            $largeImages = $request->large_image;

            for ($i = 0; $i < count($largeImages); $i++) {
                $large = $largeImages[$i];
                $manager = new ImageManager(new Driver());

                // Generate unique name
                $largeImgName = hexdec(uniqid()) . '_large.' . $large->getClientOriginalExtension();

                // Resize and save large image (1200x560)
                $largeImg = $manager->read($large)->resize(1200, 560);
                $largeImg->toJpeg(90)->save(public_path('uploads/tour_package/tour_package_gallery/' . $largeImgName));

                // Create gallery entry
                TourPackageGallery::create([
                    'tour_package_id' => is_array($request->tour_package_id) ? $request->tour_package_id[$i] : $request->tour_package_id,
                    'large_image' => 'uploads/tour_package/tour_package_gallery/' . $largeImgName,
                    'status' => is_array($request->status) ? $request->status[$i] ?? 'active' : $request->status ?? 'active',
                    'sort_order' => is_array($request->sort_order) ? $request->sort_order[$i] ?? 0 : $request->sort_order ?? 0,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.tour_gallery.list')->with('success', 'Tour package gallery added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error adding tour package gallery: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to add tour package gallery. Please try again.');
        }
    } // End Method

    public function TourGalleryEdit($id)
    {
        $title = 'Tour Package Gallery Edit';

        $tour_gallery = TourPackageGallery::findOrFail($id);

        $tourPackages = \App\Models\TourPackage::orderBy('id', 'asc')->get();

        return view('backend.tour_package.gallery.edit', compact('title', 'tour_gallery', 'tourPackages'));
    } // End Method

    public function TourGalleryUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer|exists:tour_package_galleries,id',
                // No need to validate tour_package_id, as we update by gallery id
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'status.*' => 'required',
            ],
            [
                'id.required' => 'ID is required',
                'images.*.image' => 'Image must be an image',
                'images.*.mimes' => 'Image must be a file of type: jpeg, png, jpg, gif, svg',
                'images.*.max' => 'Image must be less than 2MB',
                'status.*.required' => 'Status is required',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            // Get all gallery images for the package
            $mainGallery = TourPackageGallery::findOrFail($request->id);
            $tourPackageId = $mainGallery->tour_package_id;
            $galleryImages = TourPackageGallery::where('tour_package_id', $tourPackageId)->get();

            $images = $request->file('images', []);
            $statuses = $request->input('status', []);

            foreach ($galleryImages as $gallery) {
                // Update status
                if (isset($statuses[$gallery->id])) {
                    $gallery->status = $statuses[$gallery->id];
                }

                // Update image if uploaded
                if (isset($images[$gallery->id]) && $images[$gallery->id]) {
                    // Delete old image
                    if (!empty($gallery->large_image) && file_exists(public_path($gallery->large_image))) {
                        @unlink(public_path($gallery->large_image));
                    }

                    $large = $images[$gallery->id];
                    $manager = new ImageManager(new Driver());
                    $largeImgName = hexdec(uniqid()) . '_large.' . $large->getClientOriginalExtension();

                    // Resize and save large image (1200x560)
                    $largeImg = $manager->read($large)->resize(1200, 560);
                    $largeImg->toJpeg(90)->save(public_path('uploads/tour_package/tour_package_gallery/' . $largeImgName));

                    $gallery->large_image = 'uploads/tour_package/tour_package_gallery/' . $largeImgName;
                }

                $gallery->save();
            }

            DB::commit();

            return redirect()->back()->with('success', 'Tour package gallery updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating tour package gallery: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update tour package gallery. Please try again.');
        }
    } // End Method

    public function TourGalleryDelete($id)
    {
        DB::beginTransaction();

        try {
            // Get all galleries with the same tour_package_id as the selected gallery
            $gallery = TourPackageGallery::findOrFail($id);
            $tourPackageId = $gallery->tour_package_id;

            $galleries = TourPackageGallery::where('tour_package_id', $tourPackageId)->get();

            foreach ($galleries as $item) {
                if (!empty($item->large_image)) {
                    $imagePath = public_path($item->large_image);
                    if (file_exists($imagePath)) {
                        @unlink($imagePath);
                    }
                }
                $item->delete();
            }

            DB::commit();

            return redirect()->route('admin.tour_gallery.list')->with('success', 'All images for this tour package deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while deleting tour package galleries: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    } // End Method

    public function TourGalleryDeleteSingle($id)
    {
        DB::beginTransaction();

        try {
            $gallery = TourPackageGallery::findOrFail($id);

            // Delete the image file if it exists
            if (!empty($gallery->large_image)) {
                $imagePath = public_path($gallery->large_image);
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }

            $gallery->delete();

            DB::commit();

            return redirect()->back()->with('success', 'Gallery image deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while deleting gallery image: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    } // End Method
}
