<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Visa;
use App\Models\VisaConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class VisaController extends Controller
{
    public function VisaList()
    {
        $title = 'Visa List';

        $visas = Visa::latest()->get();

        return view('backend.visa.list', compact('title', 'visas'));
    } // End Method

    public function VisaAdd()
    {
        $title = 'Visa Add';

        return view('backend.visa.add', compact('title'));
    } // End Method

    public function VisaStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'country_name' => 'required|max:100',
                'visa_type' => 'required|max:100',
                'slug' => 'unique:visas',
                'maximum_stay' => 'required|max:100',
                'processing_time' => 'required|max:100',
                'processing_fee_without_transfer' => 'required',
                'processing_fee_with_transfer' => 'required',
                'visa_information' => 'required',
                'cover_image' => 'required|image|max:2048',
                'document_upload' => 'nullable|mimes:pdf|max:2048',
            ],
            [
                'country_name.required' => 'Country name is required',
                'country_name.max' => 'Country name is too long',
                'visa_type.required' => 'Visa type is required',
                'visa_type.max' => 'Visa type is too long',
                'slug.unique' => 'Slug already exists',
                'maximum_stay.required' => 'Maximum stay is required',
                'maximum_stay.max' => 'Maximum stay is too long',
                'processing_time.required' => 'Processing time is required',
                'processing_time.max' => 'Processing time is too long',
                'processing_fee_without_transfer.required' => 'Processing fee without transfer is required',
                'processing_fee_with_transfer.required' => 'Processing fee with transfer is required',
                'visa_information.required' => 'Visa information is required',
                'cover_image.required' => 'Cover image is required',
                'cover_image.image' => 'File must be an image',
                'cover_image.max' => 'Image must be less than 2MB',
                'document_upload.mimes' => 'File must be a pdf document',
                'document_upload.max' => 'Document must be less than 2MB',
            ],
        );

        try {
            $data = new Visa();
            $data->country_name = $request->country_name;
            $data->visa_type = $request->visa_type;
            $data->slug = strtolower(str_replace(' ', '-', $request->country_name . '-' . $request->visa_type));
            $data->maximum_stay = $request->maximum_stay;
            $data->processing_time = $request->processing_time;
            $data->processing_fee_without_transfer = $request->processing_fee_without_transfer;
            $data->processing_fee_with_transfer = $request->processing_fee_with_transfer;
            $data->visa_information = $request->visa_information;

            if ($request->file('cover_image')) {
                $cover_image = $request->file('cover_image');
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()) . '.' . $cover_image->getClientOriginalExtension();
                $image = $manager->read($cover_image);
                $image->resize(1600, 300);
                $image->toJpeg(80)->save(base_path('public/uploads/visa/' . $name_gen));
                $data->cover_image = 'uploads/visa/' . $name_gen;
            }

            if ($request->file('document_upload')) {
                $document_upload = $request->file('document_upload');
                $name_gen = hexdec(uniqid()) . '.' . $document_upload->getClientOriginalExtension();
                $document_upload->move(base_path('public/uploads/visa/document'), $name_gen);
                $data->document_upload = 'uploads/visa/document/' . $name_gen;
            }

            $data->save();

            DB::commit();

            return redirect()->route('admin.visa.list')->with('success', 'Visa Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating visa: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function VisaEdit($id)
    {
        $title = 'Visa Edit';

        $visa = Visa::findOrFail($id);

        return view('backend.visa.edit', compact('title', 'visa'));
    } // End Method

    public function VisaUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'country_name' => 'required|max:100',
                'visa_type' => 'required|max:100',
                'slug' => 'required|unique:visas',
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
                'slug.required' => 'Slug is required',
                'slug.unique' => 'Slug already exists',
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
                'status.required' => 'Status is required',
            ],
        );

        try {
            $data = Visa::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->country_name = $request->country_name;
            $data->visa_type = $request->visa_type;
            $data->slug = strtolower(str_replace(' ', '-', $request->country_name . '-' . $request->visa_type));
            $data->maximum_stay = $request->maximum_stay;
            $data->processing_time = $request->processing_time;
            $data->processing_fee_without_transfer = $request->processing_fee_without_transfer;
            $data->processing_fee_with_transfer = $request->processing_fee_with_transfer;
            $data->visa_information = $request->visa_information;
            if ($request->filled('status')) {
                $data->status = $request->status;
            }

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

            return redirect()->route('admin.visa.list')->with('success', 'Visa Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating visa: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function VisaDelete($id)
    {
        DB::beginTransaction();

        try {
            $visa = Visa::find($id);
            if (file_exists(base_path('public/' . $visa->cover_image))) {
                unlink(base_path('public/' . $visa->cover_image));
            }
            if (file_exists(base_path('public/' . $visa->document_upload))) {
                unlink(base_path('public/' . $visa->document_upload));
            }
            $visa->delete();

            DB::commit();

            return redirect()->route('admin.visa.list')->with('success', 'Visa Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting visa: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function VisaConfirmationList()
    {
        $title = 'Visa Confirmation List';

        $visa_confirmations = VisaConfirmation::latest()->get();

        return view('backend.visa.visa_confirmation', compact('title', 'visa_confirmations'));
    } // End Method

    public function VisaConfirmationStatusUpdate(Request $request)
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

            $data = VisaConfirmation::findOrFail($request->id);
            $data->status = $request->status;
            $data->save();

            DB::commit();

            return redirect()->route('admin.visa.confirmation.list')->with('success', 'Visa Confirmation Status Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while updating visa confirmation status: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    public function VisaConfirmationDelete($id)
    {
        DB::beginTransaction();

        try {
            $contact = VisaConfirmation::findOrFail($id);
            $contact->delete();

            DB::commit();

            return redirect()->route('admin.visa.confirmation.list')->with('success', 'Visa Confirmation Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting visa confirmation: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method

    public function VisaConfirmationDeleteSelected(Request $request)
    {
        $ids = $request->ids;
        if (!empty($ids)) {
            VisaConfirmation::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Selected visa confirmations have been deleted successfully');
        }
        return redirect()->back()->with('error', 'No visa confirmations selected for deletion');
    }
}
