<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\UmrahHajj;
use App\Models\UmrahHajjConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class UmrahHajjController extends Controller
{
    public function UmrahHajjEdit($id)
    {
        $title = 'Umrah Hajj Edit';

        $umrah_hajj = UmrahHajj::findOrFail(1);

        return view('backend.umrah_hajj.edit', compact('title', 'umrah_hajj'));
    } // End Method

    public function UmrahHajjUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'country_name' => 'required|max:100',
                'visa_type' => 'required|max:100',
                'maximum_stay' => 'required|max:100',
                'processing_time' => 'required|max:100',
                'processing_fee_without_transfer' => 'required',
                'processing_fee_with_transfer' => 'required',
                'visa_information' => 'required',
                'cover_image' => 'image|max:2048',
                'document_upload' => 'nullable|mimes:pdf|max:2048',
            ],
            [
                'id.required' => 'ID is required',
                'country_name.required' => 'Country name is required',
                'country_name.max' => 'Country name is too long',
                'visa_type.required' => 'Visa type is required',
                'visa_type.max' => 'Visa type is too long',
                'maximum_stay.required' => 'Maximum stay is required',
                'maximum_stay.max' => 'Maximum stay is too long',
                'processing_time.required' => 'Processing time is required',
                'processing_time.max' => 'Processing time is too long',
                'processing_fee_without_transfer.required' => 'Processing fee without transfer is required',
                'processing_fee_with_transfer.required' => 'Processing fee with transfer is required',
                'visa_information.required' => 'Visa information is required',
                'cover_image.image' => 'File must be an image',
                'cover_image.max' => 'Image must be less than 2MB',
                'document_upload.mimes' => 'File must be a pdf document',
                'document_upload.max' => 'Document must be less than 2MB',
            ],
        );

        try {
            $data = UmrahHajj::where('id', 1)->first();
            if (!$data) {
                abort(404);
            }
            $data->country_name = $request->country_name;
            $data->visa_type = $request->visa_type;
            $data->maximum_stay = $request->maximum_stay;
            $data->processing_time = $request->processing_time;
            $data->processing_fee_without_transfer = $request->processing_fee_without_transfer;
            $data->processing_fee_with_transfer = $request->processing_fee_with_transfer;
            $data->visa_information = $request->visa_information;

            if ($request->file('cover_image')) {
                if (file_exists(base_path('public/' . $data->cover_image))) {
                    unlink(base_path('public/' . $data->cover_image));
                }
                $cover_image = $request->file('cover_image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $cover_image->getClientOriginalExtension();
                $image = $manager->read($cover_image);
                $image->resize(1600, 300);
                $image->toJpeg(80)->save(base_path('public/uploads/visa/' . $name_gen));
                $data->cover_image = 'uploads/visa/' . $name_gen;
            }

            if ($request->file('document_upload')) {
                if (file_exists(base_path('public/' . $data->document_upload))) {
                    unlink(base_path('public/' . $data->document_upload));
                }
                $document_upload = $request->file('document_upload');
                $name_gen = hexdec(uniqid()) . '.' . $document_upload->getClientOriginalExtension();
                $document_upload->move(base_path('public/uploads/visa/document'), $name_gen);
                $data->document_upload = 'uploads/visa/document/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->back()->with('success', 'Umrah Hajj Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating umrah hajj: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function UmrahHajjConfirmationList()
    {
        $title = 'Umrah Hajj Confirmation List';

        $umrah_hajj_confirmations = UmrahHajjConfirmation::latest()->get();

        return view('backend.umrah_hajj.umrah_hajj_confirmation', compact('title', 'umrah_hajj_confirmations'));
    } // End Method

    public function UmrahHajjConfirmationStatusUpdate(Request $request)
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

            $data = UmrahHajjConfirmation::findOrFail($request->id);
            $data->status = $request->status;
            $data->save();

            DB::commit();

            return redirect()->route('admin.umrah.hajj.confirmation.list')->with('success', 'Umrah Hajj Confirmation Status Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while updating umrah hajj confirmation status: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    public function UmrahHajjConfirmationDelete($id)
    {
        DB::beginTransaction();

        try {
            $data = UmrahHajjConfirmation::findOrFail($id);
            $data->delete();

            DB::commit();

            return redirect()->route('admin.umrah.hajj.confirmation.list')->with('success', 'Umrah Hajj Confirmation Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting umrah hajj confirmation: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function UmrahHajjConfirmationDeleteSelected(Request $request)
    {
        $ids = $request->ids;
        if (!empty($ids)) {
            UmrahHajjConfirmation::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Selected umrah hajj confirmations have been deleted successfully');
        }
        return redirect()->back()->with('error', 'No umrah hajj confirmations selected for deletion');
    }
}
