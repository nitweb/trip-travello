<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BannerVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BannerVideoController extends Controller
{
    public function BannerVideoList()
    {
        $title = 'Banner Video List';

        $banner_video = BannerVideo::get()->first();

        return view('backend.banner_video.list', compact('title', 'banner_video'));
    } // End Method

    public function BannerVideoEdit($id)
    {
        $title = 'Banner Video Edit';

        $banner_video = BannerVideo::get()->first();

        return view('backend.banner_video.edit', compact('title', 'banner_video'));
    } // End Method

    public function BannerVideoUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'banner_video' => 'required|mimes:mp4,mov,ogg,qt|max:20000',
            ],
            [
                'id.required' => 'ID is required',
                'banner_video.required' => 'Banner video is required',
                'banner_video.mimes' => 'Banner video must be a file of type: mp4, mov, ogg, qt',
                'banner_video.max' => 'Banner video must be less than 20000KB',
            ],
        );

        try {
            $data = BannerVideo::first();
            if (!$data) {
                abort(404);
            }

            if ($request->file('banner_video')) {
                if (file_exists(public_path($data->banner_video))) {
                    unlink(public_path($data->banner_video));
                }
                $banner_video = $request->file('banner_video');
                $name_gen = hexdec(uniqid()) . '.' . $banner_video->getClientOriginalExtension();
                $banner_video->move(public_path('uploads/banner_videos'), $name_gen);
                $data->banner_video = 'uploads/banner_videos/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.banner_video.list')->with('success', 'Banner Video Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating banner video: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method
}
