<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Backend\VisaController;
use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\BannerVideo;
use App\Models\Blog;
use App\Models\Career;
use App\Models\ExclusiveOffers;
use App\Models\FlightBooking;
use App\Models\Hotel;
use App\Models\HotelBooking;
use App\Models\HotelRoom;
use App\Models\NewsTicker;
use App\Models\OurTeam;
use App\Models\PopUpImage;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\SuccessStory;
use App\Models\TourPackage;
use App\Models\TourPackageConfirmation;
use App\Models\UmrahHajj;
use App\Models\UmrahHajjConfirmation;
use App\Models\User;
use App\Models\Visa;
use App\Models\VisaConfirmation;
use App\Models\WhoWeAre;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{
    protected $apiBaseUrl = 'https://restcountries.com/v3.1';

    public function Index()
    {
        $services = Service::where('status', 'active')
            ->whereHas('serviceDetail.category', function ($q) {
                $q->where('name', 'home');
            })
            ->latest()
            ->take(8)
            ->get();

        $blog = Blog::where('status', 'active')->latest()->take(3)->get();

        $who_we_are = WhoWeAre::where('id', 1)->latest()->get()->first();

        $hotel = Hotel::where('status', 'active')->latest()->get();

        $visa_country_name = Visa::where('status', 'active')->latest()->pluck('country_name')->toArray();

        $visa_type = Visa::where('status', 'active')->latest()->pluck('visa_type')->toArray();

        $hotelsByCity = Hotel::where('status', 'active')->select('city', DB::raw('COUNT(*) as hotel_count'), DB::raw('(SELECT image FROM hotels AS h WHERE h.city = hotels.city AND h.status = "active" ORDER BY h.created_at DESC LIMIT 1) as hotel_image'))->groupBy('city')->orderBy('city')->get();

        // $response = Http::get("{$this->apiBaseUrl}/all");

        // if ($response->successful()) {
        //     return $response->json();
        // } else {
        //     abort(500, 'Error fetching data from API');
        // }

        $our_team = OurTeam::where('status', 'active')->where('type', 'top_level')->oldest()->get();

        $exclusive_offers = ExclusiveOffers::where('status', 'active')->latest()->get();

        $news_ticker = NewsTicker::where('status', 'active')->latest()->get();

        $banner_video = BannerVideo::latest()->get()->first();

        return view('frontend.index', compact('services', 'blog', 'who_we_are', 'hotel', 'visa_country_name', 'visa_type', 'hotelsByCity', 'our_team', 'exclusive_offers', 'news_ticker', 'banner_video'));
    } // End Method

    public function ServiceList()
    {
        $services = Service::where('status', 'active')->latest()->get();
        return view('frontend.pages.our_services', compact('services'));
    } // End Method

    public function ServiceDetails($slug)
    {
        $service = Service::where('slug', $slug)->first();
        return view('frontend.details.service_details', compact('service'));
    } // End Method

    public function ContactUs()
    {
        return view('frontend.pages.contact_us');
    } // End Method

    public function AboutUs()
    {
        $about_us = AboutUs::where('id', 1)->latest()->get()->first();

        $who_we_are = AboutUs::where('id', 2)->latest()->get()->first();

        $what_we_do = AboutUs::where('id', 3)->latest()->get()->first();

        $our_mission = AboutUs::where('id', 4)->latest()->get()->first();

        $our_team = OurTeam::where('status', 'active')->where('type', 'top_level')->oldest()->get();

        return view('frontend.pages.about_us', compact('about_us', 'who_we_are', 'what_we_do', 'our_mission', 'our_team'));
    } // End Method

    public function BlogList()
    {
        $blog = Blog::where('status', 'active')->latest()->get();
        return view('frontend.pages.our_blog', compact('blog'));
    } // End Method

    public function BlogDetails($slug)
    {
        $blog = Blog::where('slug', $slug)->first();
        $author = User::where('id', $blog->created_by)->first()->name;
        return view('frontend.details.blog_details', compact('blog', 'author'));
    } // End Method

    public function PrivacyPolicy()
    {
        return view('frontend.pages.privacy_policy');
    } // End Method

    public function TermsConditions()
    {
        return view('frontend.pages.terms_conditions');
    } // End Method

    public function TeamList()
    {
        $team = OurTeam::where('status', 'active')->latest()->get();
        $top_level_team = $team->filter(function ($item) {
            return $item->type == 'top_level';
        });
        $student_level_team = $team->filter(function ($item) {
            return $item->type == 'student_level';
        });
        return view('frontend.pages.our_team', compact('team', 'top_level_team', 'student_level_team'));
    } // End Method

    public function CareerList()
    {
        $career = Career::where('status', 'active')->latest()->get();
        return view('frontend.pages.career', compact('career'));
    } // End Method

    public function CareerDetails($slug)
    {
        $job_application = Career::where('slug', $slug)->first();
        return view('frontend.details.job_details', compact('job_application'));
    } // End Method

    public function Flight()
    {
        $exclusive_offers = ExclusiveOffers::where('status', 'active')->latest()->get();
        return view('frontend.pages.flight', compact('exclusive_offers'));
    }

    public function Hotel()
    {
        $hotel = Hotel::where('status', 'active')->latest()->get();

        return view('frontend.pages.hotel', compact('hotel'));
    }

    public function HotelDetails($slug)
    {
        $hotel = Hotel::where('slug', $slug)->first();

        $rooms = HotelRoom::where('hotel_id', $hotel->id)->get();

        return view('frontend.details.hotel_details', compact('hotel', 'rooms'));
    } // End Method

    public function Visa()
    {
        $visa_country_name = Visa::where('status', 'active')->latest()->pluck('country_name')->toArray();

        $visa_type = Visa::where('status', 'active')->latest()->pluck('visa_type')->toArray();

        return view('frontend.pages.visa', compact('visa_country_name', 'visa_type'));
    }

    public function ConfirmHotelBooking($id, Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('frontend.user.login')->with('error', 'Please login or register to confirm your booking');
        }

        $adults = $request->adults;
        $children = $request->children;
        $infants = $request->infants;
        $check_in_date = $request->check_in_date;
        $check_out_date = $request->check_out_date;
        $duration = $request->duration;
        $room_id = $request->room_id;

        $hotel = Hotel::where('status', 'active')->findOrFail($id);

        $rooms = HotelRoom::where('hotel_id', $hotel->id)->get();

        $hotel_booking = HotelBooking::where('hotel_id', $hotel->id)
            ->where('user_id', Auth::user()->id)
            ->first();

        if ($hotel->discount_price > 0) {
            $total_price = $rooms->min('price_per_night') - ($rooms->min('price_per_night') * $hotel->discount_price) / 100;
        } else {
            $total_price = $rooms->min('price_per_night');
        }

        return view('frontend.pages.confirm_hotel_booking', compact('hotel', 'rooms', 'hotel_booking', 'total_price', 'adults', 'check_in_date', 'check_out_date', 'children', 'infants', 'duration', 'room_id'));
    } // End Method

    public function ExploreBangladesh()
    {
        return view('frontend.pages.explore_bangladesh_search');
    } // End Method

    public function Airline()
    {
        return view('frontend.pages_flight.airline');
    } // End Method

    public function FlightDetails()
    {
        return view('frontend.details.flight_details');
    } // End Method

    public function FrontendHotelBookingStore(Request $request)
    {
        // dd($request->all());

        $data = new HotelBooking();
        $data->user_id = $request->user_id;
        $data->hotel_id = $request->hotel_id;
        $data->room_id = $request->room_id;
        $data->check_in_date = $request->check_in_date;
        $data->check_out_date = $request->check_out_date;
        $data->adults = $request->adults;
        $data->children = $request->children;
        $data->infants = $request->infants;
        $data->total_price = $request->total_price;
        $data->save();

        // return redirect()->back()->with('success', 'Hotel Booking created successfully.');
        return view('frontend.pages.hotel_confirmation_note');
    }

    public function VisaDetails($country_name, $visa_type)
    {
        $slug = strtolower(str_replace(' ', '-', $country_name . '-' . $visa_type));
        $visa = Visa::where('slug', $slug)->where('status', 'active')->first();
        if (!$visa) {
            abort(404);
        }
        return view('frontend.details.visa_details', compact('visa'));
    }

    public function VisaConfirmationStore(Request $request)
    {
        // dd($request->all());

        $data = new VisaConfirmation();
        $data->visa_id = $request->visa_id;
        $data->user_name = $request->user_name;
        $data->user_phone = $request->user_phone;
        $data->user_email = $request->user_email;
        $data->save();

        return view('frontend.pages.visa_confirmation_note');
    }

    public function GetSearchHotel(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'search' => 'required',
        ]);

        $item = $request->search;

        $Hotels = Hotel::where('name', 'LIKE', "%$item%")
            ->orWhere('city', 'LIKE', "%$item%")
            ->select('name', 'city')
            ->latest()
            ->get();

        return response()->json($Hotels);
    }

    public function HotelsAvailable($city)
    {
        $hotels = Hotel::where('status', 'active')->where('city', $city)->orderBy('created_at', 'desc')->get();

        return view('frontend.pages.hotels_available', compact('hotels', 'city'));
    }

    public function FrontendFlightBookingStore(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('frontend.user.login')->with('error', 'Please login or register to confirm your booking');
        }

        DB::beginTransaction();

        try {
            $data = new FlightBooking();
            $data->flying_from = $request->flying_from;
            $data->flying_to = $request->flying_to;
            $data->departing = $request->departing;
            $data->returning = $request->returning;
            $data->passengers = $request->passengers;
            $data->coach = $request->coach;
            $data->user_id = Auth::user()->id;
            $data->save();

            DB::commit();

            return redirect()->route('frontend.flight.confirmation.note')->with('success', 'Flight booking created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while flight booking: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!')->withInput();
        }
    } // End Method

    public function FlightConfirmationNote(Request $request)
    {
        return view('frontend.pages.flight_confirmation_note');
    }

    public function UmrahHajjDetails()
    {
        $umrah_hajj = UmrahHajj::first();
        return view('frontend.pages.umrah_hajj', compact('umrah_hajj'));
    } // End Method

    public function UmrahHajjConfirmationStore(Request $request)
    {
        // dd($request->all());

        $data = new UmrahHajjConfirmation();
        $data->umrah_hajj_id = $request->umrah_hajj_id;
        $data->user_name = $request->user_name;
        $data->user_phone = $request->user_phone;
        $data->user_email = $request->user_email;
        $data->save();

        return view('frontend.pages.umrah_hajj_confirmation_note');
    }

    public function TourPackage()
    {
        $tour_package = TourPackage::where('status', 'active')->latest()->get();

        return view('frontend.pages.tour_package', compact('tour_package'));
    }

    public function TourPackageDetails($slug)
    {
        $tour_package = TourPackage::where('slug', $slug)->first();

        return view('frontend.details.tour_package_details', compact('tour_package'));
    } // End Method

    public function TourPackageConfirmationStore(Request $request)
    {
        // dd($request->all());

        $data = new TourPackageConfirmation();
        $data->tour_package_id = $request->tour_package_id;
        $data->user_name = $request->user_name;
        $data->user_phone = $request->user_phone;
        $data->user_email = $request->user_email;
        $data->save();

        return view('frontend.pages.tour_package_confirmation_note');
    }
}
