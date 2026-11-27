<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Breadcrumb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BreadcrumbController extends Controller
{
    public function BreadcrumbList()
    {
        $title = 'Breadcrumb List';
        $breadcrumbs = Breadcrumb::orderBy('id')->get();
        return view('backend.breadcrumb.list', compact('title', 'breadcrumbs'));
    } // End Method

    public function BreadcrumbEdit($id)
    {
        $title = 'Breadcrumb Edit';
        $breadcrumb = Breadcrumb::findOrFail($id);
        return view('backend.breadcrumb.edit', compact('title', 'breadcrumb'));
    } // End Method

    public function BreadcrumbUpdate(Request $request)
    {
        $request->validate(
            [
                'id' => 'required|integer',
                'title' => 'nullable|max:191',
                'subtitle' => 'nullable|max:191',
                'image' => 'nullable|image|max:2048',
            ],
            [
                'image.image' => 'Image must be an image',
                'image.max' => 'Image must be less than 2MB',
            ],
        );

        try {
            $data = Breadcrumb::findOrFail($request->id);
            $data->title = $request->title;
            $data->subtitle = $request->subtitle;

            if ($request->boolean('remove_image') && $data->image) {
                if (file_exists(public_path($data->image))) {
                    @unlink(public_path($data->image));
                }
                $data->image = null;
            }

            if ($request->file('image')) {
                if ($data->image && file_exists(public_path($data->image))) {
                    @unlink(public_path($data->image));
                }
                $file = $request->file('image');
                $dir = public_path('uploads/breadcrumb');
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $name_gen = hexdec(uniqid()) . '.jpg';
                $manager = new ImageManager(new Driver());
                $manager->read($file)->toJpeg(80)->save($dir . '/' . $name_gen);
                $data->image = 'uploads/breadcrumb/' . $name_gen;
            }

            $data->save();

            return redirect()->route('admin.breadcrumb.list')->with('success', 'Breadcrumb Updated Successfully');
        } catch (\Exception $e) {
            Log::error('Error occurred while updating breadcrumb: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method
}
