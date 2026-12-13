<?php

namespace App\Http\Controllers\FrontendControllers;

use App\Models\Team\TeamCategory;
use Newsletter;
use App\Mail\BookTrip;
use App\Mail\AdminContactMail;
use App\Model\Contact;
use App\Mail\SendInquiry;
use App\Model\Subscriber;
use App\Model\TripReview;
use App\Model\VerifyUser;
use Illuminate\Support\Str;
use App\Model\VerifyContact;
use Illuminate\Http\Request;
use App\Mail\AdminBookingMail;
use App\Mail\EnrollmentMail;
use App\Mail\AdminInquiryMail;
use App\Models\Team\TeamModel;
use App\Models\Posts\PostModel;
use App\Mail\AdminCustomizeTrip;
use App\Mail\UserCustomizeTrip;
use App\Mail\AdminTripSuggestion;
use App\Mail\UserTripSuggestion;
use App\Mail\AdminTailorMadeMail;
use App\Models\Travels\TripModel;
use App\Models\Travels\TripBanner;
use App\Models\Banners\BannerModel;
use App\Models\Posts\PostTypeModel;
use App\Models\Travels\RegionModel;
use App\Http\Controllers\Controller;
use App\Models\Inquiry\BookingModel;
use App\Models\Inquiry\TripBookingTraveler;
use App\Models\Inquiry\SuggestionModel;
use Illuminate\Support\Facades\Mail;
use App\Models\Settings\SettingModel;
use App\Models\Travels\ActivityModel;
use App\Models\Travels\TripGearModel;
use App\Models\Cost\CostExcludesModel;
use App\Models\Cost\CostIncludesModel;
use App\Models\Inquiry\CustomizeModel;
use App\Models\Travels\TripGroupModel;
use App\Models\Inquiry\TripInquiryModel;
use App\Models\Posts\AssociatedPostModel;
use Illuminate\Support\Facades\Validator;
use App\Models\Inquiry\TripFilmMakingModel;
use App\Models\Inquiry\TripTailormadeModel;
use App\Models\Travels\ActivityBannerModel;
use App\Models\Destinations\DestinationModel;
use App\Models\Destinations\DestinationCategoryModel;
use App\Models\Destinations\DestinationBannerModel;
use App\Models\Destinations\DestinationActivityrelModel;
use App\Models\Posts\PostImageModel;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Blogs\BlogModel;

/******************* Sangam starts *****************/

use App\Http\Controllers\HBLController;
use App\Models\Inquiry\EnrollmentModel;

/******************* Sangam ends *****************/

class FrontpageController extends Controller
{
    public function index()
    {
        $banner = BannerModel::first();
        $about = PostTypeModel::where('id' , 1)->first();
        $expeditions = ActivityModel::with('trips')->where(['activity_parent' => 'expedition', 'status' => '1'])->orderBy('ordering', 'asc')->get();
        $eighters = $expeditions[0] ?? null;
        $seveners = $expeditions[1] ?? null;
        $sixers = $expeditions[2] ?? null;
        $trekking = ActivityModel::with('trips')->where(['activity_parent' => 'trekking', 'status' => '1'])->orderBy('ordering', 'asc')->get();
        $featured = TripModel::where('trip_of_the_month', '1')
            ->whereHas('activities', function ($query) {
                $query->where('activity_parent', 'trekking')->where('status', 1);
            })->orderBy('ordering', 'asc')->take(6)->get();

        $destination = DestinationModel::with('categories')->where('status', 1)->first();
        $tours = collect();
        if ($destination) {
            $tours = TripModel::where('trip_of_the_month', '1')->where('destination_id', $destination->id)
                ->whereHas('activities', function ($query) {
                    $query->where('activity_parent', 'expedition')->where('status', 1);
                })->orderBy('ordering', 'asc')->take(6)->get();
        }
        $events = PostTypeModel::with('posts')->where('id', 8)->first();
        $all_events = collect();
        if ($events) {
            $all_events = $events->posts;
        }
        $blogs = BlogModel::where('status', 1)->orderBy('blog_order', 'desc')->get()->take(2);
        $faqs = PostTypeModel::with('posts')->where('id', 6)->first();
        $all_faqs = collect();
        if ($faqs) {
            $all_faqs = $faqs->posts->take(3);
        }
        // dd($blogs);


        return view('themes.default.frontpage', compact('banner', 'about', 'eighters', 'seveners', 'sixers', 'trekking', 'featured', 'destination', 'tours', 'events', 'all_events', 'blogs','faqs', 'all_faqs'));


        $trekking = ActivityModel::where(['activity_parent' => 'trekking', 'status' => '1'])->orderBy('ordering', 'asc')->get();
        $activities =  ActivityModel::where(['activity_parent' => 'activity', 'status' => '1'])->orderBy('ordering', 'asc')->get();
        // $allActivities = collect()->merge($expedition)->merge($trekking)->merge($activities);
        // $allActivities = ActivityModel::where('status', 1)
        //     ->whereIn('activity_parent', ['expedition', 'trekking', 'activity'])
        //     ->orderByRaw("FIELD(activity_parent, 'expedition', 'trekking', 'activity')")
        //     ->orderBy('ordering', 'asc')
        //     ->get()
        //     ->map(function ($item) {
        //         $item->route_url = match ($item->activity_parent) {
        //             'expedition' => route('expedition-list', $item->uri),
        //             'trekking'   => route('trekking-list', $item->uri),
        //             default      => route('tour-list', $item->uri),
        //         };
        //         return $item;
        //     });
        // $best_seller = TripModel::where(['trip_of_the_month' => '1', 'status' => '1'])->orderBy('ordering', 'asc')->get();
        // $about = PostTypeModel::where('id' , 22)->first();
        // $luxury_tirps = TripModel::where(['video_status' => '1', 'status' => '1'])->orderBy('ordering', 'asc')->get();
        // $reviews = TripReview::where('status', 1)->latest()->take(3)->get();
        // $blog = PostTypeModel::where('id' , 33)->first();
        // $blogs = PostModel::where('post_type' , $blog->id)->latest()->take(3)->get();
        // $homebrief = HomeBriefModel::where('id',1)->first();

        $test = PostTypeModel::where(['is_menu' => '1'])
            ->orderBy('ordering', 'asc')
            ->get();
        // dd($test);

        return view('themes.default.frontpage', compact('banner','about','expedition'));
    }


    public function posttype(Request $request, $uri)
    {
        $data = PostTypeModel::where('uri', $uri)->firstOrFail();
        $data->template = $data->template ?: 'page';
        $tmpl['template'] = $data->template;
        $related = PostTypeModel::where('status', 1)->where('id', '!=', $data->id)->orderBy('ordering', 'asc')->get();
        // $posts = PostModel::with('associated_posts')->where(['post_type' => $data->id, 'status' => '1', 'post_parent' => '0'])->orderBy('post_order', 'asc')->get();

        $postsQuery = PostModel::with('associated_posts')->where(['post_type' => $data->id, 'status' => '1', 'post_parent' => '0']);
        $sort = $request->get('sort', 'default');
        if ($data->template === 'posttypeTemplate-faqs') {
            if ($request->filled('q')) {
                $search = $request->q;
                $postsQuery->where(function ($q) use ($search) {
                    $q->where('post_title', 'LIKE', "%{$search}%")->orWhere('sub_title', 'LIKE', "%{$search}%")->orWhere('uri', 'LIKE', "%{$search}%");
                });
            }
            switch ($sort) {
                case 'newest':
                    $postsQuery->orderByDesc('created_at')->orderByDesc('id');
                    break;
                case 'oldest':
                    $postsQuery->orderBy('created_at')->orderBy('id');
                    break;
                case 'az':
                    $postsQuery->orderBy('post_title', 'asc');
                    break;
                default:
                    $postsQuery->orderBy('post_order', 'asc');
                    break;
            }
            $posts = $postsQuery->paginate(9)->withQueryString();
        } else {
            $posts = $postsQuery->orderBy('post_order', 'asc')->get();
        }

        // dd($data, $posts);

        // $query = PostModel::where(['post_type' => $data->id, 'status' => '1', 'post_parent' => '0'])->orderBy('post_order', 'asc');
        // $posts = $query->paginate($data->uri === 'blogs' ? 10 : 6);
        // $multiphotos = PostImageModel::where('post_id', $posts->first()?->id)->latest()->get();
        // $team_category = TeamCategory::where(['team_parent' => '0', 'status' => 1])->get();
        // $related_teams =  TeamModel::all()->groupBy('category');
        // $packages = ActivityModel::where('activity_parent', 'package')->orderBy('ordering', 'asc')->get();
        // $trips = TripModel::where('status', '1')->get();


        return view('themes.default.' . $tmpl['template'] . '', compact('data', 'posts', 'sort','related'));
    }

    public function pagedetail($parentUri,$uri)
    {
        if (!check_uri($uri)) {
            abort(404);
        }
        $data = PostModel::where('uri', $uri)->orWhere('page_key', $uri)->first();
        $post_type = PostTypeModel::where('id', $data['post_type'])->first();
        $associated_posts = AssociatedPostModel::where('post_id', $data['id'])->get();
        
        $data_child = PostModel::where('post_parent', $data['id'])->orderBy('post_order', 'desc')->paginate(9);
        $related = PostModel::where('post_type', $data['post_type'])->where('uri', '!=', $data->uri)->where('post_parent', '=', 0)->orderBy('post_order', 'asc')->take('4')->get();
        $related_child = PostModel::where('post_parent', $data['post_parent'])->orderBy('post_order', 'desc')->take(5)->get();
        $multiphotos = PostImageModel::where('post_id', $data['id'])->orderBy('id', 'desc')->get();
        $terms_policy = PostModel::where(['post_type' => '16', 'status' => '1', 'post_parent' => '0'])->get();
        $team = TeamModel::all();
        $faq =  AssociatedPostModel::where('post_id', '130')->get();

        $review = TripReview::where('status', '1')->orderBy('id', 'desc')->paginate(5);
        $setting = SettingModel::where('id', 1)->first();

        $data->template = $data->template ?: 'single';
        $tmpl['template'] = $data->template;

        if ($data->id) {
            $data->visiter = $data->visiter + 1;
            $data->save();
        }

        // dd($post_type,$data ,$associated_posts);

        return view('themes.default.' . $tmpl['template'] . '', compact(
            'data', 'post_type', 'associated_posts','related'
        ));
    }

    public function pagedetail_child($parenturi, $uri)
    {
        $data = PostModel::where('uri', $uri)->orWhere('page_key', $uri)->first();
        $tmpl['template'] = 'single';
        if ($tmpl['template']) {
            $data['template'] = $data['template'];
        }
        $data_child = PostModel::where('id', $data['post_parent'])->first();
        if ($data_child) {

            $data['template'] = $data_child['template_child'];
        }
        $associated_posts = array();
        if ($data) {
            $associated_posts = AssociatedPostModel::where('post_id', $data['id'])->get();
        }

        return view('themes.default.' . $data['template'] . '', compact('data', 'data_child', 'associated_posts'));
    }

    public function blog_page(Request $request)
    {
        $query = BlogModel::where('status', 1);
        // Search by title, brief or blog type
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('brief', 'LIKE', "%{$search}%")
                    ->orWhere('blog_type', 'LIKE', "%{$search}%");
            });
        }
        // Sorting
        $sort = $request->get('sort', 'default');
        switch ($sort) {
            case 'newest':
                $query->orderByDesc('blog_date')->orderByDesc('id');
                break;
            case 'oldest':
                $query->orderBy('blog_date')->orderBy('id');
                break;
            case 'az':
                $query->orderBy('title', 'asc');
                break;
            default:
                $query->orderByDesc('blog_date')->orderByDesc('id');
                break;
        }
        // Featured blog
        $featured = (clone $query)->where('is_featured', 1)->first();

        if (!$featured) {
            $featured = (clone $query)->reorder()->orderByDesc('blog_date')->first();
        }
        // Recent blogs: latest 3, excluding featured
        $recentQuery = clone $query;
        if ($featured) {
            $recentQuery->where('id', '!=', $featured->id);
        }
        $recent = $recentQuery->take(3)->get();
        
        $excludedIds = collect([$featured?->id])->merge($recent->pluck('id'))->filter()->values()->all();
        $blogsQuery = clone $query;

        if (!empty($excludedIds)) {
            $blogsQuery->whereNotIn('id', $excludedIds);
        }
        $blogs = $blogsQuery->paginate(6)->withQueryString();
        
        $related = PostTypeModel::where('status', 1)->take(7)->orderBy('ordering', 'asc')->get();


        return view('themes.default.blog-list', compact(
            'featured',
            'recent',
            'blogs',
            'related',
            'sort'
        ));
    }

    public function blog_detail($uri)
    {
        $data = BlogModel::where('uri', $uri)->where('status', 1)->firstOrFail();
        $related = BlogModel::where('status', 1)->where('uri', '!=', $uri)->orderByDesc('blog_date')->take(3)->get();

        return view('themes.default.blog-detail', compact('data', 'related'));
    }

    public function team_page()
    {
        $data = TeamCategory::with(['teams' => function ($query) {
            $query->where('status', 1)->orderBy('ordering', 'asc');
        }])->where('status', 1)->get();

        // dd('test', $data);
        return view('themes.default.team-list', compact('data'));
    }

    public function team_detail($uri)
    {
        $data = TeamModel::with('certificates', 'extrainfos', 'teamCategory')->where('uri', $uri)->first();
        $category = $data->teamCategory;
        $images = $data->certificates->groupBy('type');
        $summits = $data->extrainfos;

        // dd($data, $category,$images,$summits);
        return view('themes.default.team-detail', compact('data', 'category', 'images', 'summits'));
    }

    /***********************************
     ******** Root Navigation ***********
     ************************************/


    public function tripdetail($uri)
    {
        $data = TripModel::where('uri', $uri)->orWhere('trip_code', $uri)->first();
        if (!$data) {
            abort(404);
        }

        $schedules = $data->schedules()->orderBy('ordering', 'asc')->get();
        $faqs = $data->faqs()->orderBy('ordering', 'asc')->get();
        $fullBoardIncludes = $data->packageDetails()->where('service', 'full_board')->where('type', 'include')->get();
        $fullBoardExcludes = $data->packageDetails()->where('service', 'full_board')->where('type', 'exclude')->get();
        $baseCampIncludes = $data->packageDetails()->where('service', 'base_camp')->where('type', 'include')->get();
        $baseCampExcludes = $data->packageDetails()->where('service', 'base_camp')->where('type', 'exclude')->get();
        $highlights = CostIncludesModel::where('trip_detail_id', $data->id)->orderBy('ordering', 'asc')->get();
        $milestones = $data->itineraries()->orderBy('ordering', 'asc')->get();
        $photo_videos = TripGearModel::where('trip_detail_id', $data->id)->orderBy('ordering', 'asc')->get();
        $full_board_services = $data->fullBoardService()->first();
        $base_camp_services = $data->baseCampService()->first();
        $past_trips = $data->pastTrips()->get();
        $multi_itinerary = $data->multiItineraries()
            ->where('itinerary_status', 1)
            ->orderBy('season', 'asc')
            ->orderBy('itinerary_no', 'asc')
            ->orderBy('day_ordering', 'asc')
            ->get()
            ->groupBy('season')
            ->map(function ($seasonItems) {

                return $seasonItems
                    ->groupBy('itinerary_no')
                    ->map(function ($itineraryItems) {

                        $first = $itineraryItems->first();

                        return [
                            'id' => $first->id,
                            'itinerary_no' => $first->itinerary_no,
                            'title' => $first->itinerary_title,
                            'description' => $first->itinerary_description,

                            'days' => $itineraryItems
                                ->filter(function ($item) {
                                    return !is_null($item->day_ordering)
                                        || !is_null($item->day_label)
                                        || !is_null($item->day_title)
                                        || !is_null($item->day_date)
                                        || !is_null($item->day_content)
                                        || !is_null($item->meals)
                                        || !is_null($item->accommodation)
                                        || !is_null($item->max_altitude)
                                        || !is_null($item->activities);
                                })
                                ->values()
                                ->map(function ($day) {

                                    $details = array_filter([
                                        $day->meals,
                                        $day->accommodation,
                                        $day->max_altitude,
                                        $day->activities,
                                    ], function ($value) {
                                        return !is_null($value) && trim($value) !== '';
                                    });

                                    return [
                                        'id' => $day->id,
                                        'day' => $day->day_label,
                                        'date' => $day->day_date,
                                        'title' => $day->day_title,
                                        'description' => $day->day_content,
                                        'details' => implode(' · ', $details),
                                    ];
                                })
                                ->toArray(),
                        ];
                    })
                    ->values()
                    ->toArray();
            })
            ->toArray();

        // Ensure all three season keys exist
        $multi_itinerary = array_merge([
            'summer' => [],
            'winter' => [],
            'autumn' => [],
        ], $multi_itinerary);



        $cost_excludes = CostExcludesModel::where('trip_detail_id', $data->id)->orderBy('ordering', 'asc')->get();
        $photos = TripGearModel::where('trip_detail_id', $data->id)->where('thumbnail', '!=', 'NULL')->orderBy('ordering', 'desc')->get();
        $videos = TripGearModel::where('trip_detail_id', $data->id)->where('video', '!=', 'NULL')->orderBy('ordering', 'asc')->get();
        $trip_review = TripReview::where('trip_id', $data->id)->where('status', 1)->get();
        $banner = TripBanner::where('trip_detail_id', $data->id)->orderBy('ordering', 'asc')->get();
        $visiter = $data->visiter + 1;
        $data->visiter = $visiter;
        $data->save();

        $similar_tripsId = $data->relatedtrips()->pluck('related_trip_id');
        if ($similar_tripsId->isNotEmpty()) {
            $similar_trips = TripModel::whereIn('id', $similar_tripsId)->take(6)->get();
        } else {
            $similar_trips = TripModel::where('uri', '!=', $uri)->orderBy('ordering', 'desc')->take(6)->get();
        }
        $activity = TripModel::find($data->id)->activities()->first();
        $setting = SettingModel::where('id', 1)->first();
        $reviews = TripReview::where('status', 1)->where('trip_id', $data->id)->get();

        // dd($data,$multi_itinerary);
        return view('themes.default.tripdetail', compact('data', 'fullBoardIncludes', 'fullBoardExcludes', 'baseCampIncludes', 'baseCampExcludes', 'full_board_services', 'base_camp_services', 'highlights', 'milestones', 'similar_trips', 'schedules', 'faqs', 'photo_videos', 'multi_itinerary', 'past_trips'));
    }

    public function past_trip($trip_uri, $uri)
    {
        $trip = TripModel::where('uri', $trip_uri)->orWhere('trip_code', $trip_uri)->firstOrFail();
        $data = $trip->pastTrips()->with('pastimages')->where('uri', $uri)->firstOrFail();
        $pastImages = $data->pastimages->groupBy('category');

        // dd($trip_uri, $uri, $trip, $data);
        return view('themes.default.past-trips', compact('trip', 'data', 'pastImages'));
    }

    public function gallery_list(Request $request)
    {
        $tab = $request->query('tab', 'recent');
        $sort = $request->query('sort', 'ordering_asc');
        $search = $request->query('search');

        $query = PastTripModel::with(['trip.destination'])
            ->where('status', 1)
            ->whereHas('trip');

        // CATEGORY FILTER
        if ($tab === 'expedition') {
            $query->whereHas('trip.activities', function ($q) {
                $q->where('activity_parent', 'expedition')
                    ->where('status', 1);
            });
        } elseif ($tab === 'trekking') {
            $query->whereHas('trip.activities', function ($q) {
                $q->where('activity_parent', 'trekking')
                    ->where('status', 1);
            });
        } elseif ($tab === 'destination') {
            $query->whereHas('trip.destination');
        }

        // SEARCH
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('sub_title', 'LIKE', "%{$search}%");
            });
        }

        // SORT
        switch ($sort) {
            case 'ordering_desc':
                $query->orderBy('ordering', 'desc');
                break;

            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;

            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;

            case 'ordering_asc':
            default:
                $query->orderBy('ordering', 'asc');
                break;
        }

        $past_trips = $query->paginate(1)->withQueryString();

        return view('themes.default.past-gallery', compact(
            'past_trips',
            'tab',
            'sort',
            'search'
        ));
    }

    public function destination_list($uri)
    {
        $data = DestinationModel::with('multiBanners')->where('uri', $uri)->firstOrFail();
        $related = DestinationModel::where('uri', '!=', $uri)->where('status', 1)->orderBy('ordering', 'asc')->get();
        $types = $data->categories()->where('status', 1)->withCount(['trips' => function ($query) {
            $query->where('status', 1);
        }])->orderBy('ordering', 'asc')->paginate(8);

        // dd($types,$data);
        return view('themes.default.tripcategory-list', compact('data', 'types', 'related'));
    }

    public function activity_list($uri)
    {
        $data = DestinationCategoryModel::with('multiBanners')->where('uri', $uri)->firstOrFail();
        $destination = DestinationModel::where('id', $data->destination_id)->firstOrFail();
        $related = DestinationCategoryModel::where('destination_id', $data->destination_id)
            ->where('id', '!=', $data->id)->where('status', 1)->orderBy('ordering', 'asc')->get();

        $sort = request('sort', 'featured');
        $tripsQuery = $data->trips()->where('status', 1);
        switch ($sort) {
            case 'price-low':
                $tripsQuery->orderBy('price', 'asc');
                break;

            case 'price-high':
                $tripsQuery->orderBy('price', 'desc');
                break;

            case 'name':
                $tripsQuery->orderBy('trip_title', 'asc');
                break;

            default:
                $tripsQuery->orderBy('ordering', 'asc');
                $sort = 'featured';
                break;
        }

        $trips = $tripsQuery->paginate(6)->appends(request()->query());

        // dd($data);

        if (request()->ajax()) {
            return view('themes.default.layouts.trip-results', compact('trips'));
        }

        return view('themes.default.tripactivity-list', compact('data', 'trips', 'destination', 'related', 'sort'));
    }

    public function trip_list($uri)
    {
        $data = ActivityModel::where('uri', $uri)->firstOrFail();
        $related = ActivityModel::where('activity_parent', $data->activity_parent)
            ->where('uri', '!=', $uri)
            ->orderBy('ordering', 'asc')
            ->get();

        $sort = request('sort', 'featured');
        $tripsQuery = $data->trips()->where('status', 1);
        switch ($sort) {
            case 'price-low':
                $tripsQuery->orderBy('price', 'asc');
                break;

            case 'price-high':
                $tripsQuery->orderBy('price', 'desc');
                break;

            case 'name':
                $tripsQuery->orderBy('trip_title', 'asc');
                break;

            default:
                $tripsQuery->orderBy('ordering', 'asc');
                $sort = 'featured';
                break;
        }
        $trips = $tripsQuery->paginate(6)->appends(request()->query());

        if (request()->ajax()) {
            return view('themes.default.layouts.trip-results', compact('trips'));
        }

        return view('themes.default.trip-list', compact('data', 'trips', 'related', 'sort'));
    }
    //<------------------------------------------Activity Frontend---------------------------------------------->

    public function travellist($uri)
    {
        $data = ActivityModel::where('uri', $uri)->first();
        $template = $data->template;
        $trips = ActivityModel::find($data->id)->trips()->where('status', '1')->orderBy('ordering', 'asc')->paginate(6);
        $trips_activity = ActivityModel::find($data->id)->trips()->where('status', '1')->orderBy('ordering', 'asc')->get();
        $destination = DestinationModel::all();
        $activity = ActivityModel::where(['status' => '1'])->orderBy('ordering', 'asc')->orderBy('ordering', 'asc')->get();
        $tailor_made = ActivityModel::where('id', 17)->first();
        $banner =  ActivityBannerModel::where('activity_id', $data->id)->get();
        $similar_activity = $data->relatedActivities;
        $extension = TripGroupModel::where('id', 4)->first();
        return view('themes.default.' . $template, compact('data', 'trips', 'trips_activity', 'similar_activity', 'activity', 'destination', 'banner', 'tailor_made', 'extension'));
    }

    public function regionlist($uri)
    {
        $data = RegionModel::where('uri', $uri)->first();
        $template = $data->template;
        $trips = RegionModel::find($data->id)->trips()->where('status', '1')->orderBy('ordering', 'asc')->paginate(9);
        return view('themes.default.trekking-regionlist', compact('data', 'trips'));
    }

    public function destinationtriplist($uri)
    {
        $data = DestinationModel::where('uri', $uri)->first();
        $banner = DestinationBannerModel::where('banner_id', $data->id)->get();
        $expeditions = DestinationModel::where('id', '<>', $data->id)->get();
        $trips = DestinationModel::find($data->id)->trips()->where('status', '1')->orderBy('ordering', 'asc')->paginate(8);
        $tailor_made = TripGroupModel::where('id', 4)->first();
        $destinationActivity = DestinationActivityrelModel::where('destination_id', $data->id)->get();
        $activity = ActivityModel::get();
        // dd($activity,$expeditions[0]->thumbnail);
        return view('themes.default.destination-trip', compact(
            'data',
            'trips',
            'expeditions',
            'banner',
            'tailor_made',
            'destinationActivity',
            'activity'
        ));
    }


    private function getCaptcha($secretKey)
    {
        $secret_key = env('SECRET_KEY');
        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=" . $secret_key . "&response={$secretKey}");
        $result = json_decode($response);
        return $result;
    }

    public function inquiry_now($uri = NULL)
    {
        // dd('test',$uri);
        $trips = TripModel::all();
        $activity = ActivityModel::where('activity_parent', 'trekking')->get();
        // $terms = PostModel::where('id', '134')->first();
        $data = PostTypeModel::where('id', '24')->first();
        $sidebar = PostModel::where(['post_type' => $data->id])->get();
        if (!empty($uri)) {
            $trips = TripModel::where('uri', $uri)->first();
            $activity = $trips->activities->first();
        }
        return view('themes.default.inquiry', compact('trips', 'activity', 'data', 'sidebar', 'uri'));
    }

    public function post_inquiry(Request $request)
    {
        $g_recaptcha_response = $request->input('g_recaptcha_response4');
        $result = $this->getCaptcha($g_recaptcha_response);
        if ($result->success == true) {
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'trip_id' => 'required|exists:cl_trip_details,id',
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255',
                    'phone' => 'required|string|max:20',
                    'peoples' => 'required|integer|min:1',
                    'message' => 'nullable|string'
                ]);
                if ($validator->fails()) {
                    return back()->with([
                        'error' => true,
                        'message' => $validator->errors()->first()
                    ])->withInput();
                }
                $trip = TripModel::where('id', $request->trip_id)->first();

                // dd($trip,$request->all());
                $data = new TripInquiryModel();
                $data->trip_id = $request->trip_id;
                $data->title = $trip->trip_title;
                $data->name = $request->name;
                $data->email = $request->email;
                $data->number = $request->phone;
                $data->no_of_people = $request->peoples;
                $data->message = $request->message;
                $data->save();

                $setting = SettingModel::where('id', 1)->first();
                // return new AdminInquiryMail($data);
                Mail::to($setting->email_primary)->send(new AdminInquiryMail($data));

                return back()->with([
                    'success' => true,
                    'message' => 'Inquiry Sent successfully.'
                ]);
            }
        } else {
            return back()->with([
                'error' => true,
                'message' => 'Please Try Again.'
            ]);
        }
    }

    public function downloadPdf($uri)
    {
        $trip = TripModel::where('uri', $uri)->firstOrFail();
        $photos = TripGearModel::where('trip_detail_id', $trip->id)->where('thumbnail', '!=', 'NULL')->orderBy('ordering', 'desc')->take('4')->get();
        $itinerary = $trip->itineraries()->orderBy('ordering', 'asc')->get();
        $cost_includes = CostIncludesModel::where('trip_detail_id', $trip->id)->orderBy('ordering', 'asc')->get();
        $cost_excludes = CostExcludesModel::where('trip_detail_id', $trip->id)->orderBy('ordering', 'asc')->get();

        $pdf = Pdf::loadView('themes.default.trip-pdf', compact('trip', 'photos', 'itinerary', 'cost_includes', 'cost_excludes'));

        return $pdf->stream($trip->uri . '.pdf');
    }

    public function subscribe(Request $request)
    {
        $g_recaptcha_response = $request->input('g_recaptcha_response3');
        $result = $this->getCaptcha($g_recaptcha_response);
        if ($result->success == true) {
            $request->validate([
                'email' => 'required|email',
            ]);

            if ($request->isMethod('post')) {
                // dd($request->all());
                Subscriber::create([
                    'email' => $request->email
                ]);

                return back()->with([
                    'success' => true,
                    'message' => 'Subscribed Successfully!'
                ]);
            }
        } else {
            return back()->with([
                'error' => true,
                'message' => 'Something went wrong. Please Try Again!'
            ]);
        }
    }
    public function subscribe_old(Request $request)
    {
        // $g_recaptcha_response = $request->input('g_recaptcha_response');
        // $result = $this->getCaptcha($g_recaptcha_response);
        // dd($result);
        // if($result->success == true && $result->score > 0.3){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:subscribers',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()->all()
            ]);
        }

        // $check=Subscriber::where('email',$request->email)->first();
        // dd($check);
        // if ($check->verified==1)
        // {
        //     return back()->with('error', 'You have already subscribed');

        // }

        $user = Subscriber::create([
            'name' => $request->name,
            'email' => $request->email,
            'verified' => 0,
        ]);
        $verifyUser = VerifyUser::create([
            'user_id' => $user->id,
            'token' => Str::random(20)
        ]);

        if ($user && $verifyUser) {
            Newsletter::subscribe($request->email, ['FNAME' => $request->name]);
            // Mail::send(new VerifyMail($verifyUser->token, $user->id, $user->name));
            return response()->json(['message' => 'Please verify your email to complete registration process', 'status' => 'success']);
        }

        // }else{
        //     return back()->with('message','You are a robot');
        // }
    }

    public function verifyUser($token)
    {
        $verifyUser = VerifyUser::where('token', $token)->first();
        if (isset($verifyUser)) {
            $user = $verifyUser->users;
            if (!$user->verified) {
                $verifyUser->users->verified = 1;
                $verifyUser->users->save();
                $status = "Your e-mail is verified. You can now login.";
            } else {
                $status = "Your e-mail is already verified. You can now login.";
            }
        } else {
            return redirect()->intended(url('/'))->with('warning', "Sorry your email cannot be identified.");
        }

        return redirect()->intended(url('/'))->with('success', $status);
    }

    public function contact_us(Request $request)
    {
        $g_recaptcha_response = $request->input('g_recaptcha_response');
        $result = $this->getCaptcha($g_recaptcha_response);
        if ($result->success == true) {
            $request->validate([
                'full_name' => 'required',
                'email' => 'required|email',
                'number' => 'required',
                'country' => 'required',
                'comments' => 'nullable|string',
            ]);

            if ($request->isMethod('post')) {
                // dd($request->all());
                $create = Contact::create([
                    'full_name' => $request->full_name,
                    'email' => $request->email,
                    'number' => $request->number,
                    'country' => $request->country,
                    'message' => $request->comments,
                ]);
                $setting = SettingModel::where('id', 1)->first();
                // return new AdminContactMail($request->all());
                Mail::to('info@summit8000.com')->send(new AdminContactMail($request->all()));

                $name = $request->full_name;
                $heading = 'Thank You for Reaching Out!';
                $information = "We’ve received your message and truly appreciate you getting in touch with us. Our team will review your inquiry and respond as soon as possible. We look forward to assisting you.";

                return view('themes.default.booking-success', compact('information', 'heading', 'name'));
            }
        } else {
            return back()->with([
                'error' => true,
                'message' => 'Please Try Again'
            ]);
        }
    }
    public function plan_trip()
    {
        $category = ActivityModel::all();

        $trips = $category->flatMap(function ($cat) {
            return $cat->trips;
        });
        // dd($category,$trips);

        return view('themes.default.plantrip', compact('trips'));
    }
    public function customize_post($uri)
    {
        $trips = TripModel::where('uri', $uri)->first();
        // dd($trips);

        return view('themes.default.custom-trip', compact('trips'));
    }
    public function custom_trip_post(Request $request)
    {
        $result = $this->getCaptcha($request->input('g_recaptcha_response'));
        if ($result->success == true) {
            $validator = Validator::make($request->all(), [
                'trip_id'  => 'required|exists:cl_trip_details,id',
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|max:255',
                'phone'    => 'required|string|max:20',
                'peoples'  => 'required|integer|min:1',
                'message'  => 'nullable|string',
                'start_date'  => 'nullable|date',
                'end_date'  => 'nullable|date|after_or_equal:start_date',
            ]);
            if ($validator->fails()) {
                return back()->with([
                    'error' => true,
                    'message' => $validator->errors()->first()
                ])->withInput();
            }
            $trip = TripModel::where('id', $request->trip_id)->first();
            if (!$trip) {
                return back()->with([
                    'error' => true,
                    'message' => 'Trip Not Found.'
                ]);
            }

            // dd($request->all(), $trip );
            $customize = CustomizeModel::create([
                'trip_id'       => $request->trip_id,
                'title'         => $trip->trip_title,
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $request->phone,
                'no_of_people'  => $request->peoples,
                'comments'      => $request->message,
                'type'          => $request->type,
                'trip_start_date'  => $request->start_date,
                'trip_end_date'    => $request->end_date,
            ]);
            $setting = SettingModel::where('id', 1)->first();
            // return new AdminCustomizeTrip($customize);
            Mail::to($setting->email_primary)->send(new AdminCustomizeTrip($customize));

            try {
                // return new UserCustomizeTrip($customize);
                Mail::to($customize->email)->send(new UserCustomizeTrip($customize));
            } catch (\Exception $e) {
                Log::warning('User email failed: ' . $e->getMessage());
            }

            return back()->with([
                'success' => true,
                'message' => 'Your request has been submitted successfully.'
            ]);
        } else {
            return back()->with([
                'error' => true,
                'message' => 'You are robot.'
            ]);
        }
    }
    public function tell_friend_post(Request $request)
    {
        $result = $this->getCaptcha($request->input('g_recaptcha_response'));
        if ($result->success == true) {
            $validator = Validator::make($request->all(), [
                'trip_id'  => 'required|exists:cl_trip_details,id',
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|max:255',
                'femail'   => 'required|email|max:255',
                'message'  => 'nullable|string',
            ]);
            if ($validator->fails()) {
                return back()->with([
                    'error' => true,
                    'message' => $validator->errors()->first()
                ])->withInput();
            }
            $trip = TripModel::where('id', $request->trip_id)->first();
            if (!$trip) {
                return back()->with([
                    'error' => true,
                    'message' => 'Trip Not Found.'
                ]);
            }

            // dd($request->all(), $trip );
            $data = SuggestionModel::create([
                'trip_id'       => $request->trip_id,
                'title'         => $trip->trip_title,
                'name'          => $request->name,
                'email'         => $request->email,
                'femail'        => $request->femail,
                'phone'         => $request->phone,
                'comments'      => $request->message,
            ]);
            $setting = SettingModel::where('id', 1)->first();
            // return new AdminTripSuggestion($data);
            Mail::to($setting->email_primary)->send(new AdminTripSuggestion($data));

            try {
                // return new UserTripSuggestion($data,$trip);
                Mail::to($data->femail)->send(new UserTripSuggestion($data, $trip));
            } catch (\Exception $e) {
                Log::warning('User email failed: ' . $e->getMessage());
            }

            return back()->with([
                'success' => true,
                'message' => 'Your request has been submitted successfully.'
            ]);
        } else {
            return back()->with([
                'error' => true,
                'message' => 'Please Try Again.'
            ]);
        }
    }
    public function review_post(Request $request)
    {
        $result = $this->getCaptcha($request->input('g_recaptcha_response3'));
        if ($result->success == true) {
            $validator = Validator::make($request->all(), [
                'trip_id'  => 'required|exists:cl_trip_details,id',
                'name'     => 'required|string|max:255',
                'review_title' => 'required|string',
                'email'    => 'required|email|max:255',
                'rating'   => 'required|integer',
                'review_message'  => 'nullable|string',
            ]);
            if ($validator->fails()) {
                return back()->with([
                    'error' => true,
                    'message' => $validator->errors()->first()
                ])->withInput();
            }
            $trip = TripModel::where('id', $request->trip_id)->first();
            if (!$trip) {
                return back()->with([
                    'error' => true,
                    'message' => 'Trip Not Found.'
                ]);
            }

            // dd($request->all(), $trip );
            TripReview::create([
                'trip_id'       => $request->trip_id,
                'trip_title'    => $trip->trip_title,
                'title'         => $request->review_title,
                'full_name'     => $request->name,
                'rating'        => $request->rating,
                'email'         => $request->email,
                'message'       => $request->review_message,
            ]);

            return back()->with([
                'success' => true,
                'message' => 'Review submitted successfully.'
            ]);
        } else {
            return back()->with([
                'error' => true,
                'message' => 'You are robot.'
            ]);
        }
    }

    public function verifyContact($token)
    {
        $verifyUser = VerifyContact::where('token', $token)->first();
        if (isset($verifyUser)) {
            $user = $verifyUser->users;
            if (!$user->verified) {
                $verifyUser->users->verified = 1;
                $verifyUser->users->save();
                $status = "Your e-mail is verified. You can now login.";
            } else {
                $status = "Your e-mail is already verified. You can now login.";
            }
        } else {
            return redirect()->intended(url('/'))->with('warning', "Sorry your email cannot be identified.");
        }

        return redirect()->intended(url('/'))->with('success', $status);
    }

    public function store_tailormade(Request $request)
    {
        $setting = SettingModel::where('id', 1)->first();
        $g_recaptcha_response = $request->input('g_recaptcha_response');
        $result = $this->getCaptcha($g_recaptcha_response);
        if ($result->success == true && $result->score > 0.6) {
            if ($request->isMethod('post')) {
                $request->validate([
                    // 'trip_id'=>'required',
                    'full_name' => 'required',
                    'email' => 'required|email',
                    'country' => 'required',
                ]);

                $tailor  = new TripTailormadeModel;
                $tailor->title = $request->title;
                $tailor->full_name = $request->full_name;
                $tailor->email = $request->email;
                $tailor->contact = $request->contact;
                $tailor->message = $request->message;
                $tailor->country = $request->country;
                $tailor->trip_id = $request->trip_id;
                $tailor->num_ppl = $request->num_ppl;
                $tailor->duration = $request->duration;
                $tailor->start_date = $request->start_date;
                if ($tailor->save()) {
                    // return new \App\Mail\AdminTailorMadeMail($request->email);
                    Mail::send(new AdminTailorMadeMail($setting->email_secondary));
                    // Mail::send(new \App\Mail\Contact($request->email));
                    $name = $request->full_name;
                    $message = "<p>Thanks for your enquiry. One of our team will be in touch soon to discuss your interests and how we can help with your plans.</p>";

                    return view('themes.default.booking-success', compact('name', 'message'));
                }
            }
        } else {
            return back()->with('message', 'You are a robot');
        }
    }

    public function store_filmmaking(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'trip_id' => 'required',
                'full_name' => 'required',
                'email' => 'required|email',
                'contact' => 'required',
                'country' => 'required',
                'h-captcha-response' => 'required|HCaptcha',

            ]);
            $film = new TripFilmMakingModel();
            $film->title = $request->title;
            $film->full_name = $request->full_name;
            $film->email = $request->email;
            $film->contact = $request->contact;
            $film->message = $request->message;
            $film->country = $request->country;
            $film->trip_id = $request->trip_id;
            $film->num_ppl = $request->num_ppl;
            $film->duration = $request->duration;
            $film->start_date = $request->start_date;
            if ($film->save()) {
                // return new \App\Mail\AdminFilmMakingMail($request->email);
                // Mail::send(new \App\Mail\Contact($request->email));
                return back()->with('message', 'Form submitted successfully');
            }
        }
    }

    public function show_search_form(Request $request)
    {
        if ($request->isMethod('get')) {
            if ($request->days != NULL) {
                $trips = ActivityModel::find($request->activity)->trips()
                    ->where('duration', '<=', $request->days)
                    ->get();
                return  view('themes.default.search-trip', compact('trips'));
            } else {
                return back()->with('error', 'Please enter the number of days.');
            }
        }
    }
    public function show_search_list(Request $request)
    {
        if ($request->isMethod('get')) {
            $query = $request->trip_search;

            $data = TripModel::when($query, function ($q) use ($query) {
                $q->where('trip_title', 'LIKE', "%{$query}%")
                    ->orWhere('sub_title', 'LIKE', "%{$query}%");
            })->take(6)->get();
            // dd($data);
            return view('themes.default.trip-searchlist', compact('data', 'query'));
        }
    }

    public function search_all(Request $request)
    {
        $content_search = $request->search;
        // Search Trips
        // dd($content_search);
        $trip = TripModel::where('status', '1')->where('trip_title', 'like', '%' . trim($content_search) . '%')->orWhere('uri', 'like', '%' . trim($content_search) . '%')->paginate(8);

        //Search Category
        $category = ActivityModel::where('title', 'like', '%' . trim($content_search) . '%')->orWhere('uri', 'like', '%' . trim($content_search) . '%')->get();

        //Search Post(Company)
        // $post = PostModel::where('status', '1')->where('post_title', 'like', '%' . trim($content_search) . '%')->orWhere('uri', 'like', '%' . trim($content_search) . '%')->get();

        //Search Teams
        $team = TeamModel::where('status', '1')->where('name', 'like', '%' . trim($content_search) . '%')->orWhere('uri', 'like', '%' . trim($content_search) . '%')->orWhere('position', 'like', '%' . trim($content_search) . '%')->get();

        //Search Region
        $region = RegionModel::where('status', '1')->where('title', 'like', '%' . trim($content_search) . '%')->orWhere('uri', 'like', '%' . trim($content_search) . '%')->orWhere('sub_title', 'like', '%' . trim($content_search) . '%')->get();

        //Search Destination
        $destination = DestinationModel::where('status', '1')->where('title', 'like', '%' . trim($content_search) . '%')->orWhere('uri', 'like', '%' . trim($content_search) . '%')->get();
        // dd($content_search,$request);
        return view('themes.default.search', compact('trip', 'category', 'team', 'region', 'destination', 'content_search'));
    }

    public function booking_now(Request $request)
    {
        $setting = SettingModel::where('id', 1)->first();
        $g_recaptcha_response = $request->input('g_recaptcha_response');
        $result = $this->getCaptcha($g_recaptcha_response);
        if ($result->success == true) {
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255',
                    'contact' => 'required|string|max:20',
                    'country' => 'required|string|max:100',
                    'activity_type' => 'nullable',
                    'trip' => 'required|exists:cl_trip_details,id',
                    'start_date' => 'required|date|after_or_equal:today',
                    'end_date' => 'required|date|after_or_equal:today',
                    'peoples' => 'required|integer|min:1|max:100',
                    'requirement' => 'nullable|string'
                ]);
                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }
                $tripData = TripModel::where('id', $request->trip)->first();
                if (!$tripData) {
                    return back()->withErrors('Trip not found!')->withInput();
                }
                if ($request->has('custom') && !empty($request->custom)) {
                    $create = CustomizeModel::create([
                        'trip_id' => $request->trip,
                        'title' => $tripData->trip_title,
                        'name' => $request->name,
                        'no_of_people' => $request->peoples,
                        'country' => $request->country,
                        'email' => $request->email,
                        'phone' => $request->contact,
                        'trip_start_date' => $request->start_date,
                        'trip_end_date' => $request->end_date,
                        'comments' => $request->requirement,
                    ]);
                } else {
                    $create = BookingModel::create([
                        'trip_id' => $request->trip,
                        'title' => $tripData->trip_title,
                        'full_name' => $request->name,
                        'total_travellers' => $request->peoples,
                        'country' => $request->country,
                        'email' => $request->email,
                        'phone' => $request->contact,
                        'trip_start_date' => $request->start_date,
                        'trip_end_date' => $request->end_date,
                        'hear' => $request->requirement,
                    ]);
                }
                if ($create) {
                    return new AdminBookingMail();
                    // Mail::send(new AdminBookingMail());
                    // Mail::send(new BookTrip($request->email));
                    $name = $request->name;
                    $message = "<p>Thanks for your booking request. One of our team will be in touch soon to confirm details.</p>
                    <p>We’re looking forward to welcoming you to Adventure Sherpa Tracks!</p>";
                    return view('themes.default.booking-success', compact('name', 'message'));
                }
            }
        } else {
            return back()->withErrors('error', 'You are a robot')->withInput();
        }
    }
    public function enroll_now(Request $request)
    {
        // dd($request->all());
        $setting = SettingModel::where('id', 1)->first();
        $g_recaptcha_response = $request->input('g_recaptcha_response');
        $result = $this->getCaptcha($g_recaptcha_response);
        if ($result->success == true) {
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255',
                    'contact' => 'required|string|max:50',
                    'country' => 'required|string|max:100',
                    'training_title' => 'required|string|max:255',
                    'price' => 'required|numeric|min:0',
                    'duration' => 'required|integer|min:1',
                    'start_date' => 'nullable|date|after_or_equal:today',
                    'message' => 'nullable|string'
                ]);
                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }
                // return new EnrollmentMail();
                // dd($tripData);
                $create = EnrollmentModel::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'contact' => $request->contact,
                    'country' => $request->country,
                    'training_title' => $request->training_title,
                    'price' => $request->price,
                    'duration' => $request->duration,
                    'start_date' => $request->start_date,
                    'message' => $request->message,
                ]);
                if ($create) {
                    return new EnrollmentMail();
                    // Mail::send(new EnrollmentMail($setting->email_secondary));
                    // Mail::send(new BookTrip($request->email));
                    // $name = $request->full_name;
                    // $message = "<p>Thanks for your booking request. One of our team will be in touch soon to confirm details.</p>
                    // <p>We’re looking forward to welcoming you to Adventure Sherpa Tracks!</p>";
                    // return view('themes.default.booking-success', compact('name', 'message'));
                }
            }
        } else {
            return back()->withErrors('error', 'You are a robot')->withInput();
        }
    }
    public function book_now()
    {
        $booking = NULL;
        $start_date = NULL;
        $trips = TripModel::all();
        $activity = ActivityModel::where('activity_parent', 'trekking')->get();
        $terms = PostModel::where('id', '134')->first();
        $data = PostTypeModel::where('id', '24')->first();
        $sidebar = PostModel::where(['post_type' => $data->id])->get();
        // dd($activity,$trips);
        return view('themes.default.booking', compact('booking', 'terms', 'trips', 'activity', 'start_date', 'sidebar'));
    }

    public function getTrips(Request $request)
    {
        $activity_ids = ActivityModel::where(['activity_parent' => $request->activity_type])->pluck('id');
        $trips = TripModel::whereHas('activities', function ($query) use ($activity_ids) {
            $query->whereIn('activity_id', $activity_ids);
        })->get();
        // dd($request->all(),$activity_ids,$trips);

        return response()->json($trips);
    }

    public function showbooking(Request $request, $uri)
    {
        $start_date = $request->start_date ? $request->start_date : null;
        $end_date = $request->end_date ? $request->end_date : null;
        $booking = TripModel::where('uri', $uri)->first();
        $trips = TripModel::all();
        $activity = $booking->activities->first();
        $terms = PostModel::where('id', '134')->first();
        $data = PostTypeModel::where('id', '24')->first();
        $sidebar = PostModel::where(['post_type' => $data->id])->get();
        // dd($start_date,$booking,$trips,$activity,$terms);
        return view('themes.default.booking', compact('booking', 'terms', 'trips', 'activity', 'start_date', 'end_date', 'sidebar'));
    }


    public function showbookingsuccess()
    {
        return view('themes.default.booking-success');
    }

    public function customize_trip(Request $request)
    {
        if ($request->isMethod('get')) 
        {
            return view('themes.default.customize-trip');
        }

        if ($request->isMethod('post')) {
            dd('Custom trip submit');
            $setting = SettingModel::where('id', 1)->first();
            $g_recaptcha_response = $request->input('g_recaptcha_response');
            $result = $this->getCaptcha($g_recaptcha_response);
            if ($result->success == true) {
                if ($request->isMethod('post')) {
                    $request->validate([
                        'name' => 'required',
                        'phone' => 'required',
                        'email' => 'required',
                        'country' => 'required',
                        'trip_start_date' => 'required',
                    ]);
                    $data = $request->all();
                    $result = CustomizeModel::create($data);
                    if ($result) {
                        // Mail::send(new AdminCustomizeTrip());
                        Mail::send(new SendInquiry());
                        $name = $request->name;
                        $message = "<p>Thanks for your inquiry. One of our team will be in touch soon to discuss your interests and how we can help with your plans.</p>";
                        return view('themes.default.booking-success', compact('name', 'message'));
                    }
                }
            } else {
                return back()->with('error', 'You are a robot');
            }
        }
    }

    public function join_group()
    {
        return view('themes.default.join-group');
    }
    
    public function book_trip()
    {
        return view('themes.default.booking');
    }

    public function post_tripbooking(Request $request)
    {
        // dd($request->all());
        if ($request->isMethod('post')) {
            $request->validate([
                // Trip
                'trip_uri' => 'required|string',

                // Lead Traveler
                'lead-fullname' => 'required|string|max:255',
                'lead-gender' => 'required|string|in:male,female,Male,Female',
                'lead-email' => 'required|email|max:255',
                'lead-nationality' => 'required|string|max:100',
                'lead-dob' => 'required|date|before:today',
                'lead-mobile' => 'required|string|max:50',
                'lead-passport' => 'required|string|max:100',

                // Additional Travelers
                'travelers' => 'nullable|array',

                'travelers.*.full_name' => 'required|string|max:255',
                'travelers.*.gender' => 'required|string|in:male,female,Male,Female',
                'travelers.*.email' => 'required|email|max:255',
                'travelers.*.nationality' => 'required|string|max:100',
                'travelers.*.dob' => 'required|date|before:today',
                'travelers.*.mobile' => 'nullable|string|max:50',
                'travelers.*.passport' => 'nullable|string|max:100',

                // Flight
                'flight-status' => 'required|in:booked,not-booked',

                'arrival_date' => 'nullable|date',
                'arrival_flight_number' => 'nullable|string|max:100',
                'pickup' => 'nullable|in:yes,no',

                'departure_date' => 'nullable|date',
                'departure_flight_number' => 'nullable|string|max:100',
                'dropoff' => 'nullable|in:yes,no',

                // Insurance
                'insurance' => 'required|in:yes,no',

                // Find Us
                'find_us' => 'nullable|string|max:255',
                'find_us_specify' => 'nullable|string|max:255',

                // Terms
                'agree_terms' => 'required|accepted',
            ]);
            $trip = TripModel::where('uri', $request->trip_uri)->first();
            $setting = SettingModel::where('id', 1)->first();

            $data = BookingModel::create([

                'trip_id' => $trip->id,
                'title' => $trip->trip_title,
                'price' => $trip->price,

                // Lead traveler
                'full_name' => $request->input('lead-fullname'),
                'email' => $request->input('lead-email'),
                'gender' => $request->input('lead-gender'),
                'nationality' => $request->input('lead-nationality'),
                'phone' => $request->input('lead-mobile'),
                'dob' => $request->input('lead-dob'),
                'passport_number' => $request->input('lead-passport'),
                'message' => $request->input('message'),

                // Total travelers
                'total_travellers' => count($request->travelers ?? []) + 1,

                // Existing booking table fields
                'country' => $request->input('lead-nationality'),

                // Optional / not currently available in form
                'address' => null,
                'zip' => null,
                'tshirt_size' => null,
                'medication' => null,
                'restrictions' => null,
                'trip_start_date' => null,
                'trip_end_date' => null,
                'trip_days' => null,
                'passport_expire' => null,

                // Payment
                'payment_type' => null,

                // Hear about us
                'hear' => $request->find_us == 'Others'
                    ? $request->find_us_specify
                    : $request->find_us,

                // Payment status
                'paid_status' => 0,
                // Flight
                'flight_status' => $request->input('flight-status'),

                'arrival_date' => $request->input('arrival_date'),
                'arrival_flight_number' => $request->input('arrival_flight_number'),
                'pickup' => $request->input('pickup'),

                'departure_date' => $request->input('departure_date'),
                'departure_flight_number' => $request->input('departure_flight_number'),
                'dropoff' => $request->input('dropoff'),

                // Insurance
                'insurance' => $request->input('insurance'),

                // Terms
                'agree_terms' => $request->has('agree_terms') ? 1 : 0,
            ]);
            if (!empty($request->travelers)) {
                foreach ($request->travelers as $traveler) {

                    TripBookingTraveler::create([
                        'trip_booking_id' => $data->id,

                        'full_name' => $traveler['full_name'] ?? null,
                        'gender' => $traveler['gender'] ?? null,
                        'email' => $traveler['email'] ?? null,
                        'nationality' => $traveler['nationality'] ?? null,
                        'dob' => $traveler['dob'] ?? null,
                        'mobile' => $traveler['mobile'] ?? null,
                        'passport_no' => $traveler['passport'] ?? null,
                    ]);
                }
            }

            // return new AdminBookingMail($data);
            // return new BookTrip($data);
            Mail::to('info@summit8000.com')->send(new AdminBookingMail($data));

            try {
                Mail::to($data->email)->send(new BookTrip($data));
            } catch (\Exception $e) {
                Log::warning('User email failed: ' . $e->getMessage());
            }

            return back()->with([
                'success' => true,
                'message' => 'Booking form submitted successfully'
            ]);
            // return view('themes.default.booking-success', compact('name', 'message'));

        } else {

            return back()->with([
                'error' => true,
                'message' => 'You are robot.'
            ]);
        }
    }

    public function all_reviews()
    {

        return view('themes.default.review-list');
    }


    public function package($uri)
    {
        $item = ActivityModel::where('uri', $uri)->first();
        $data = ActivityModel::find($item->id)->trips()->where('status', '1')->orderBy('ordering', 'asc')->paginate(4);
        // dd($uri,$item,$data);
        return view('themes.default.package', compact('data', 'item'));
    }
    public function packageDetail($uri)
    {
        $item = TripModel::where('uri', $uri)->first();
        if ($item->id) {
            $itinerary = $item->itineraries()->orderBy('ordering', 'asc')->get();
        }
        $data = $item->activities()->first();
        $setting = SettingModel::where('id', 1)->first();
        // dd($uri,$item,$data);
        return view('themes.default.packagedetail', compact('item', 'data', 'itinerary', 'setting'));
    }

    public function activitylist()
    {
        $data = ActivityModel::where('activity_parent', 'activity')->orderBy('ordering', 'asc')->paginate(6);
        $trips = $data->flatMap(function ($activity) {
            return $activity->trips;
        })->take(3);
        // dd($data,$trips);
        return view('themes.default.activitylist', compact('data', 'trips'));
    }
    public function trekkinglist()
    {
        $parent = ActivityModel::where(['activity_parent' => 'activity', 'id' => '59'])->first();
        $data = ActivityModel::where('activity_parent', 'trekking')->orderBy('ordering', 'asc')->get();
        $trips = $data->flatMap(function ($activity) {
            return $activity->trips;
        })->take(3);
        return view('themes.default.trekkinglist', compact('parent', 'data', 'trips'));
    }
    public function expeditionlist()
    {
        $parent = ActivityModel::where(['activity_parent' => 'activity', 'id' => '58'])->first();
        $data = ActivityModel::where('activity_parent', 'expedition')->orderBy('ordering', 'asc')->get();
        $trips = $data->flatMap(function ($activity) {
            return $activity->trips;
        })->take(3);
        return view('themes.default.expeditionlist', compact('parent', 'data', 'trips'));
    }
    public function blog($uri)
    {
        $item = PostModel::where(['uri' => $uri])->first();
        $blog = PostTypeModel::where('id', $item->post_type)->first();
        $related = PostModel::where(['post_type' => $blog->id])->where('uri', '!=', $uri)->take(6)->get();
        return view('themes.default.blogdetail', compact('blog', 'related', 'item'));
    }
    public function relatedlist($tripId)
    {
        $item = TripModel::where('uri', $tripId)->first();
        if ($item) {
            $parent = ActivityModel::whereHas('trips', function ($query) use ($item) {
                $query->where('trip_id', $item->id);
            })->first();
        }
        $similar_tripsId = $item->relatedtrips()->pluck('related_trip_id');

        if ($similar_tripsId->isNotEmpty()) {
            $data = TripModel::whereIn('id', $similar_tripsId)->paginate(8);
        } else {
            $data = TripModel::where('uri', '!=', $tripId)->orderBy('ordering', 'desc')->paginate(8, ['*'], 'page', null, 16);
        }
        return view('themes.default.relatedlist', compact('data', 'item', 'parent'));
    }

    public function teamlist($uri)
    {
        $team = TeamCategory::where(['uri' => $uri])->first();
        $team_cat = TeamCategory::where('team_parent', '0')->get();
        $category2 = TeamCategory::where('team_parent', '4')->orderBy('ordering', 'asc')->get();
        $first_team = TeamModel::where(['category' => $team->id, 'status' => '1'])->orderBy('ordering', 'asc')->get();

        if ($team->id == '1') {
            return view('themes.default.template-team', compact('team', 'team_cat', 'first_team'));
        } elseif ($team->id == '2') {
            return view('themes.default.team-international', compact('team', 'team_cat', 'first_team'));
        } else {
            return view('themes.default.team-staffs', compact('team', 'team_cat', 'first_team', 'category2'));
        }
    }

    public function teamdetail($uri)
    {
        $data = TeamModel::where(['uri' => $uri])->orWhere('team_key', $uri)->first();

        $certificates = $data->certificates()->orderBy('ordering', 'asc')->get();
        $related = $relatedData = TeamModel::where('id', '!=', optional($data)->id)
            ->where('category', optional($data)->category)
            ->get();
        return view('themes.default.team-single', compact('data',  'certificates', 'related'));
    }

    public function sitemap()
    {
        $sitemap = Sitemap::create();

        $sitemap->add(
            Url::create(url('/'))
                ->setPriority(1.0)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
        );
        $sitemap->add(Url::create(url('/reviews'))->setPriority(0.8));

        $trips = TripModel::where('status', 1)->get();

        foreach ($trips as $trip) {

            $sitemap->add(
                Url::create("/trip/{$trip->uri}")
                    ->setLastModificationDate($trip->updated_at)
                    ->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            );
        }
        $posts = PostModel::where('status', 1)->get();

        foreach ($posts as $post) {
            $sitemap->add(
                Url::create("/blog/{$post->uri}")
                    ->setLastModificationDate($post->updated_at)
                    ->setPriority(0.8)
            );
        }

        return $sitemap->toResponse(request());
    }
}
