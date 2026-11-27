<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PopUpImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PopUpImageController extends Controller
{
    public function PopUpImageList()
    {
        $title = 'Popup Image List';

        $popup_image = PopUpImage::latest()->get();

        return view('backend.popup_image.list', compact('title', 'popup_image'));
    } // End Method

    public function PopUpImageEdit($id)
    {
        $title = 'Popup Image Edit';

        $popup_image = PopUpImage::findOrFail($id);

        return view('backend.popup_image.edit', compact('title', 'popup_image'));
    } // End Method

    public function PopUpImageUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'popup_image' => 'image|max:1024',
            ],
            [
                'id.required' => 'ID is required',
                'status.required' => 'Status is required',
                'popup_image.image' => 'Image must be an image',
                'popup_image.max' => 'Image must be less than 1MB',
            ],
        );

        try {
            $data = PopUpImage::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }

            if ($request->filled('status')) {
                $data->status = $request->status;
            }

            if ($request->file('popup_image')) {
                if (file_exists(base_path('public/' . $data->popup_image))) {
                    unlink(base_path('public/' . $data->popup_image));
                }
                $popup_image = $request->file('popup_image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $popup_image->getClientOriginalExtension();
                $image = $manager->read($popup_image);
                // $image->resize(174, 174);
                $image->toJpeg(80)->save(base_path('public/uploads/popup_image/' . $name_gen));
                $data->popup_image = 'uploads/popup_image/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.popup_image.list')->with('success', 'Popup Image Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating popup image: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method
}
