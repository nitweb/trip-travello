<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ExclusiveOffers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ExclusiveOffersController extends Controller
{
    public function ExclusiveOffersList()
    {
        $title = 'Exclusive Offers List';

        $exclusive_offers = ExclusiveOffers::latest()->get();

        return view('backend.exclusive_offers.list', compact('title', 'exclusive_offers'));
    } // End Method

    public function ExclusiveOffersAdd()
    {
        $title = 'Exclusive Offer Add';

        return view('backend.exclusive_offers.add', compact('title'));
    } // End Method

    public function ExclusiveOffersStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'offer_image' => 'required|image:allow_svg|max:1024',
            ],
            [
                'offer_image.required' => 'Image is required',
                'offer_image.image' => 'Image must be an image',
                'offer_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = new ExclusiveOffers();
            $data->offer_link = $request->offer_link;

            if ($request->file('offer_image')) {
                $offer_image = $request->file('offer_image');
                $name_gen = hexdec(uniqid()) . '.' . $offer_image->getClientOriginalExtension();
                $upload_path = 'uploads/offer_image/';
                $full_path = public_path($upload_path . $name_gen);

                // Check if file is SVG
                if (strtolower($offer_image->getClientOriginalExtension()) === 'svg') {
                    // Just move SVG as is (no resizing)
                    $offer_image->move(public_path($upload_path), $name_gen);
                } else {
                    // Resize image to 372x170 using Intervention Image
                    $manager = new ImageManager(new Driver());
                    $image = $manager->read($offer_image->getPathname());
                    $image = $image->resize(1116, 510);
                    $image->toJpeg()->save($full_path);
                }

                $data->offer_image = $upload_path . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.exclusive_offers.list')->with('success', 'Exclusive Offer Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating exclusive offer: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function ExclusiveOffersEdit($id)
    {
        $title = 'Exclusive Offer Edit';

        $exclusive_offer = ExclusiveOffers::findOrFail($id);

        return view('backend.exclusive_offers.edit', compact('title', 'exclusive_offer'));
    } // End Method

    public function ExclusiveOffersUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'offer_image' => 'image:allow_svg|max:1024',
            ],
            [
                'id.required' => 'ID is required',
                'status.required' => 'Status is required',
                'offer_image.image' => 'Image must be an image',
                'offer_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = ExclusiveOffers::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->offer_link = $request->offer_link;
            if ($request->filled('status')) {
                $data->status = $request->status;
            }

            if ($request->file('offer_image')) {
                if (file_exists(base_path('public/' . $data->offer_image))) {
                    unlink(base_path('public/' . $data->offer_image));
                }
                $offer_image = $request->file('offer_image');
                $name_gen = hexdec(uniqid()) . '.' . $offer_image->getClientOriginalExtension();
                $upload_path = 'uploads/offer_image/';
                $full_path = public_path($upload_path . $name_gen);

                if (strtolower($offer_image->getClientOriginalExtension()) === 'svg') {
                    // Just move SVG as is (no resizing)
                    $offer_image->move(public_path($upload_path), $name_gen);
                } else {
                    // Resize image to 372x170 using Intervention Image
                    $manager = new ImageManager(new Driver());
                    $image = $manager->read($offer_image->getPathname());
                    $image = $image->resize(1116, 510);
                    $image->toJpeg()->save($full_path);
                }

                $data->offer_image = $upload_path . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.exclusive_offers.list')->with('success', 'Exclusive Offer Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating exclusive offer: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function ExclusiveOffersDelete($id)
    {
        DB::beginTransaction();

        try {
            $data = ExclusiveOffers::find($id);
            if (file_exists(base_path('public/' . $data->offer_image))) {
                unlink(base_path('public/' . $data->offer_image));
            }
            $data->delete();

            DB::commit();

            return redirect()->route('admin.exclusive_offers.list')->with('success', 'Exclusive Offer Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting exclusive offer: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method
}
