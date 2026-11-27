<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NewsTicker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class NewsTickerController extends Controller
{
    public function NewsTickerList()
    {
        $title = 'News Ticker List';

        $news_ticker = NewsTicker::latest()->get();

        return view('backend.news_ticker.list', compact('title', 'news_ticker'));
    } // End Method

    public function NewsTickerAdd()
    {
        $title = 'News Ticker Add';

        return view('backend.news_ticker.add', compact('title'));
    } // End Method

    public function NewsTickerStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'ticker_title' => 'required|max:100',
            ],
            [
                'ticker_title.required' => 'Title is required',
                'ticker_title.max' => 'Title is too long',
            ],
        );

        try {
            $data = new NewsTicker();
            $data->ticker_title = $request->ticker_title;
            $data->ticker_link = $request->ticker_link;
            $data->save();

            DB::commit();

            return redirect()->route('admin.news_ticker.list')->with('success', 'News Ticker Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating news ticker: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function NewsTickerEdit($id)
    {
        $title = 'News Ticker Edit';

        $news_ticker = NewsTicker::findOrFail($id);

        return view('backend.news_ticker.edit', compact('title', 'news_ticker'));
    } // End Method

    public function NewsTickerUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'ticker_title' => 'required|max:100',
            ],
            [
                'id.required' => 'ID is required',
                'ticker_title.required' => 'Title is required',
                'ticker_title.max' => 'Title is too long',
                'status.required' => 'Status is required',
            ],
        );

        try {
            $data = NewsTicker::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->ticker_title = $request->ticker_title;
            $data->ticker_link = $request->ticker_link;
            if ($request->filled('status')) {
                $data->status = $request->status;
            }
            $data->save();

            DB::commit();

            return redirect()->route('admin.news_ticker.list')->with('success', 'News Ticker Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating news ticker: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    } // End Method

    public function NewsTickerDelete($id)
    {
        DB::beginTransaction();

        try {
            $data = NewsTicker::find($id);
            $data->delete();

            DB::commit();

            return redirect()->route('admin.news_ticker.list')->with('success', 'News Ticker Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting news ticker: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method
}
