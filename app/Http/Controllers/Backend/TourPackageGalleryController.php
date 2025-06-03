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

        $tour_galleries = TourPackageGallery::latest()->get();

        return view('backend.tour_package.gallery.list', compact('title', 'tour_galleries'));
    } // End Method

    public function TourGalleryAdd()
    {
        $title = 'Tour Package Gallery Add';

        // Fetch all tour packages
        $tourPackages = \App\Models\TourPackage::all();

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

                // Save large image (no resize)
                $largeImg = $manager->read($large);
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
}
