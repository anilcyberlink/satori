<?php

namespace App\Http\Controllers\FrontendControllers;

use App\Models\Team\TeamCategory;
use App\Mail\AdminCustomizeTrip;
use App\Mail\AdminContactMail;
use App\Mail\UserCustomizeTrip;
use App\Model\Subscriber;
use App\Model\TripReview;
use App\Model\VerifyUser;
use Illuminate\Http\Request;
use App\Mail\AdminBookingMail;
use App\Mail\UserBookingMail;
use App\Mail\AdminInquiryMail;
use App\Models\Team\TeamModel;
use App\Models\Posts\PostModel;
use App\Models\Travels\TripModel;
use App\Models\Travels\TripScheduleModel;
use App\Models\Travels\PastTripModel;
use App\Models\Travels\TripBanner;
use App\Models\Banners\BannerModel;
use App\Models\Posts\PostTypeModel;
use App\Http\Controllers\Controller;
use App\Models\Inquiry\BookingModel;
use App\Models\Inquiry\TripBookingTraveler;
use Illuminate\Support\Facades\Mail;
use App\Models\Settings\SettingModel;
use App\Models\Travels\ActivityModel;
use App\Models\Travels\TripGearModel;
use App\Models\Cost\CostExcludesModel;
use App\Models\Cost\CostIncludesModel;
use App\Models\Inquiry\CustomizeModel;
use App\Models\Inquiry\TripInquiryModel;
use App\Models\Posts\AssociatedPostModel;
use Illuminate\Support\Facades\Validator;
use App\Models\Destinations\DestinationModel;
use App\Models\Destinations\DestinationCategoryModel;
use App\Models\Posts\PostImageModel;
use Illuminate\Support\Facades\Log;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Blogs\BlogModel;
use Illuminate\Validation\Rule;
use App\Model\TripReviewImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Pagination\LengthAwarePaginator;

/******************* Sangam starts *****************/

use App\Http\Controllers\HBLController;
use App\Model\Contact;
use App\Models\Blogs\BlogTypeModel;
use App\Models\Images\ImageCategoryModel;
use App\Models\Images\ImageModel;
use App\Models\Inquiry\EnrollmentModel;

/******************* Sangam ends *****************/

class FrontpageController extends Controller
{
    public function index()
    {
        $banners = BannerModel::where('status',1)->get();
        $about = PostTypeModel::where('id', 1)->first();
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
        $events = PostTypeModel::with(['posts' => function ($query) {
            $query->where('status', 1)
                ->whereRaw("LOWER(TRIM(author)) = ?", ['ongoing']);
        }])->where('id', 8)->first();
        $all_events = $events?->posts ?? collect();
        $blogs = BlogModel::where('status', 1)->orderByRaw('show_in_home DESC')->orderBy('blog_order', 'desc')->take(2)->get();
        $faqs = PostTypeModel::with('posts')->where('id', 6)->first();
        $all_faqs = collect();
        if ($faqs) {
            $all_faqs = $faqs->posts->take(3);
        }
        $gallery = PostTypeModel::with('posts')->where('id', 11)->first();
        $experienceVideos = ImageModel::with('category')->where('types', 'experience')->whereNotNull('video_link')->where('video_link', '!=', '')->orderBy('ordering', 'desc')->get();
        $diaryVideos = ImageModel::with('category')->where('types', 'diaries')->whereNotNull('video_link')->where('video_link', '!=', '')->orderBy('ordering', 'desc')->get();
        $images = ImageModel::with('category')->whereNotNull('image')->where('image', '!=', '')->orderBy('ordering', 'desc')->get();
        // $trip_review = TripReview::with('images')->where('status', 1)->take(4)->get();
        $google_reviews = TripReview::with('images')->where('status', 1)->where('review_type', 'Google')->orderBy('usefulness', 'desc')->take(4)->get();
        $tripadvisor_reviews = TripReview::with('images')->where('status', 1)->where('review_type', '!=', 'Google')->orderBy('usefulness', 'desc')->take(4)->get();

        // dd($events,$all_events);


        return view('themes.default.frontpage', compact('banners', 'about', 'eighters', 'seveners', 'sixers', 'trekking', 'featured', 'destination', 'tours', 'events', 'all_events', 'blogs', 'faqs', 'all_faqs', 'gallery', 'experienceVideos', 'diaryVideos', 'images', 'google_reviews', 'tripadvisor_reviews'));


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

        return view('themes.default.frontpage', compact('banner', 'about', 'expedition'));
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

        // Identify page type
        $isFaqPage = $data->template === 'posttypeTemplate-faqs';
        $isEventPage = $data->template === 'posttypeTemplate-events';

        // FAQ AND EVENT SEARCH / SORT
        if ($isFaqPage || $isEventPage) {

            // SEARCH
            if ($request->filled('q')) {
                $search = trim($request->q);

                $postsQuery->where(function ($q) use ($search) {
                    $q->where('post_title', 'LIKE', "%{$search}%")
                        ->orWhere('sub_title', 'LIKE', "%{$search}%")
                        ->orWhere('uri', 'LIKE', "%{$search}%");

                    // Search event status as well
                    $q->orWhere('author', 'LIKE', "%{$search}%");
                });
            }

            // SORT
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

            // AJAX SEARCH RESPONSE: USE SEPARATE PARTIALS
            if ($request->ajax()) {

                $view = $isEventPage
                    ? 'themes.default.layouts.event-search-results'
                    : 'themes.default.layouts.faq-search-results';

                return response()->json([
                    'html' => view($view, compact('posts', 'data'))->render()
                ]);
            }
        } else {
            $posts = $postsQuery->orderBy('post_order', 'asc')->get();
        }

        $categories = ImageCategoryModel::where('status', 1)->orderBy('ordering', 'asc')->get();
        $images = ImageModel::with('category')->whereNotNull('image')->where('image', '!=', '')->orderBy('ordering', 'desc')->get();
        $videos = ImageModel::with('category')->whereNotNull('video_link')->where('video_link', '!=', '')->orderBy('ordering', 'desc')->get();

        // dd($posts);

        return view('themes.default.' . $tmpl['template'] . '', compact('data', 'posts', 'sort', 'related', 'categories', 'images', 'videos'));


        // $query = PostModel::where(['post_type' => $data->id, 'status' => '1', 'post_parent' => '0'])->orderBy('post_order', 'asc');
        // $posts = $query->paginate($data->uri === 'blogs' ? 10 : 6);
        // $multiphotos = PostImageModel::where('post_id', $posts->first()?->id)->latest()->get();
        // $team_category = TeamCategory::where(['team_parent' => '0', 'status' => 1])->get();
        // $related_teams =  TeamModel::all()->groupBy('category');
        // $packages = ActivityModel::where('activity_parent', 'package')->orderBy('ordering', 'asc')->get();
        // $trips = TripModel::where('status', '1')->get();
    }

    public function pagedetail($parentUri, $uri)
    {
        if (!check_uri($uri)) {
            abort(404);
        }
        $data = PostModel::where('uri', $uri)->orWhere('page_key', $uri)->first();
        $post_type = PostTypeModel::where('id', $data['post_type'])->first();
        $associated_posts = AssociatedPostModel::where('post_id', $data['id'])->get();
        $related = PostModel::where('post_type', $data['post_type'])->where('uri', '!=', $data->uri)->where('post_parent', '=', 0)->orderBy('post_order', 'asc')->take('4')->get();

        $data->template = $data->template ?: 'single';
        $tmpl['template'] = $data->template;

        $data->visiter = $data->visiter + 1;
        $data->save();


        // dd($data ,$associated_posts);

        return view('themes.default.' . $tmpl['template'] . '', compact(
            'data',
            'post_type',
            'associated_posts',
            'related'
        ));

        $data_child = PostModel::where('post_parent', $data['id'])->orderBy('post_order', 'desc')->paginate(9);
        $related_child = PostModel::where('post_parent', $data['post_parent'])->orderBy('post_order', 'desc')->take(5)->get();
        $multiphotos = PostImageModel::where('post_id', $data['id'])->orderBy('id', 'desc')->get();
        $terms_policy = PostModel::where(['post_type' => '16', 'status' => '1', 'post_parent' => '0'])->get();
        $team = TeamModel::all();
        $faq =  AssociatedPostModel::where('post_id', '130')->get();

        $review = TripReview::where('status', '1')->orderBy('id', 'desc')->paginate(5);
        $setting = SettingModel::where('id', 1)->first();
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
        // Featured blog stays independent of pagination and sorting
        $featured = BlogModel::with('blogType')
            ->where('status', 1)
            ->where('is_featured', 1)
            ->first();

        if (!$featured) {
            $featured = BlogModel::with('blogType')
                ->where('status', 1)
                ->orderByDesc('blog_date')
                ->orderByDesc('id')
                ->first();
        }

        // Base query for all active blogs
        $query = BlogModel::with('blogType')->where('status', 1);

        // Search across all blogs
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('brief', 'LIKE', "%{$search}%")
                    ->orWhereHas('blogType', function ($typeQuery) use ($search) {
                        $typeQuery->where('title', 'LIKE', "%{$search}%");
                    });
            });
        }
        
        // Filter by blog type title
        if ($request->filled('blog_type')) {
            $blogType = $request->blog_type;

            $query->whereHas('blogType', function ($typeQuery) use ($blogType) {
                $typeQuery->where('title', $blogType);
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
            case 'za':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->orderByDesc('blog_date')->orderByDesc('id');
                break;
        }

        // Exclude featured blog from normal listing when not searching
        if (!$request->filled('q') && $featured) {
            $query->where('id', '!=', $featured->id);
        }

        // Each page displays 6 blogs: 3 recent + 6 lower cards
        $blogs = $query->paginate(9)->withQueryString();

        // First 3 blogs go to the recent sidebar
        $recent = $blogs->getCollection()->take(3);

        // Remaining 3 blogs go to the lower card section
        $blogs->setCollection($blogs->getCollection()->slice(3)->values());

        // AJAX search response
        if ($request->ajax()) {
            return response()->json([
                'html' => view('themes.default.layouts.blog-search-results', compact('recent'))->render()
            ]);
        }

        // Blog types with active blog counts
        $blogTypes = BlogTypeModel::withCount([
            'blogs' => function ($q) {
                $q->where('status', 1);
            }
        ])->orderBy('title', 'asc')->get();

        return view('themes.default.blog-list', compact(
            'featured',
            'recent',
            'blogs',
            'blogTypes',
            'sort'
        ));
    }

    public function blog_detail($uri)
    {
        $data = BlogModel::with('blogType')->where('uri', $uri)->where('status', 1)->firstOrFail();
        $related = BlogModel::where('status', 1)->where('uri', '!=', $uri)->orderByDesc('blog_date')->take(3)->get();
        // dd($data);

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

    public function tripdetail($uri)
    {
        $data = TripModel::where('uri', $uri)->orWhere('trip_code', $uri)->first();
        if (!$data) {
            abort(404);
        }
        $destination = DestinationModel::where('id', $data->destination_id)->first();
        $banners = TripBanner::where('trip_detail_id', $data->id)->orderBy('ordering', 'asc')->get();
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
        // only for conditining start
        $hasFullBoardService = $full_board_services && (
            !empty(trim($full_board_services->price_1 ?? '')) ||
            !empty(trim($full_board_services->price_2 ?? '')) ||
            !empty(trim(strip_tags($full_board_services->description ?? '')))
        );

        $hasBaseCampService = $base_camp_services && (
            !empty(trim($base_camp_services->price_1 ?? '')) ||
            !empty(trim($base_camp_services->price_2 ?? '')) ||
            !empty(trim(strip_tags($base_camp_services->description ?? '')))
        );

        $hasFullBoardDetails = $fullBoardIncludes->isNotEmpty() || $fullBoardExcludes->isNotEmpty();
        $hasBaseCampDetails = $baseCampIncludes->isNotEmpty() || $baseCampExcludes->isNotEmpty();

        $hasFullBoardData = $hasFullBoardService || $hasFullBoardDetails;
        $hasBaseCampData = $hasBaseCampService || $hasBaseCampDetails;

        $hasPackageOptions = $hasFullBoardData || $hasBaseCampData;
        // only for conditining till here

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
                                    return [
                                        'id' => $day->id,
                                        'day' => $day->day_label,
                                        'date' => $day->day_date,
                                        'title' => $day->day_title,
                                        'description' => $day->day_content,
                                        'meals' => $day->meals,
                                        'accommodation' => $day->accommodation,
                                        'max_altitude' => $day->max_altitude,
                                        'activities' => $day->activities,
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

        $similar_tripsId = $data->relatedtrips()->pluck('related_trip_id');
        if ($similar_tripsId->isNotEmpty()) {
            $similar_trips = TripModel::whereIn('id', $similar_tripsId)->take(6)->get();
        } else {
            $similar_trips = TripModel::where('uri', '!=', $uri)->orderBy('ordering', 'desc')->take(6)->get();
        }

        $contact = PostTypeModel::where(['id' => '9'])->first();
        $faq = PostTypeModel::where(['id' => '6'])->first();
        $infos = PostTypeModel::where(['id' => '10'])->first();
        $info_post = collect();
        if ($infos) {
            $info_post = $infos->posts->take(7);
        }
        $trip_review = TripReview::with('images')->where('trip_id', $data->id)->where('status', 1)->get();

        $tripFacts = DB::table('trip_fact_values')
            ->join('trip_facts', 'trip_facts.id', '=', 'trip_fact_values.trip_fact_id')
            ->where('trip_fact_values.trip_id', $data->id)
            ->where('trip_facts.status', 1)
            ->select('trip_facts.title', 'trip_facts.class', 'trip_fact_values.value')
            ->get();

        $visiter = $data->visiter + 1;
        $data->visiter = $visiter;
        $data->save();

        // dd($data);

        return view('themes.default.tripdetail', compact('data', 'banners', 'destination', 'fullBoardIncludes', 'fullBoardExcludes', 'baseCampIncludes', 'baseCampExcludes', 'full_board_services', 'base_camp_services', 'hasPackageOptions', 'hasFullBoardData', 'hasBaseCampData', 'highlights', 'milestones', 'similar_trips', 'schedules', 'faqs', 'photo_videos', 'multi_itinerary', 'past_trips', 'contact', 'faq', 'infos', 'info_post', 'trip_review', 'tripFacts'));


        $cost_excludes = CostExcludesModel::where('trip_detail_id', $data->id)->orderBy('ordering', 'asc')->get();
        $photos = TripGearModel::where('trip_detail_id', $data->id)->where('thumbnail', '!=', 'NULL')->orderBy('ordering', 'desc')->get();
        $videos = TripGearModel::where('trip_detail_id', $data->id)->where('video', '!=', 'NULL')->orderBy('ordering', 'asc')->get();
        $trip_review = TripReview::where('trip_id', $data->id)->where('status', 1)->get();
        $banner = TripBanner::where('trip_detail_id', $data->id)->orderBy('ordering', 'asc')->get();
        $activity = TripModel::find($data->id)->activities()->first();
        $reviews = TripReview::where('status', 1)->where('trip_id', $data->id)->get();
    }

    public function past_trip($trip_uri, $uri)
    {
        $trip = TripModel::where('uri', $trip_uri)->orWhere('trip_code', $trip_uri)->firstOrFail();
        $data = $trip->pastTrips()->with('pastimages')->where('uri', $uri)->firstOrFail();
        $pastImages = $data->pastimages->groupBy('category');

        // dd($trip_uri, $uri, $trip, $data);
        return view('themes.default.past-trips', compact('trip', 'data', 'pastImages'));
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
        
        $tripsQuery = $data->trips()->where('status', 1)->reorder();

        switch ($sort) {
            case 'price-low':
                // $tripsQuery->orderBy('price', 'asc');
                $tripsQuery->orderByRaw('CAST(cl_trip_details.price AS DECIMAL(10,2)) ASC');
                break;

            case 'price-high':
                // $tripsQuery->orderBy('price', 'desc');
                $tripsQuery->orderByRaw('CAST(cl_trip_details.price AS DECIMAL(10,2)) DESC');
                break;

            case 'name':
                $tripsQuery->orderBy('trip_title', 'asc');
                break;

            case 'name-desc':
                $tripsQuery->orderBy('trip_title', 'desc');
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

    // Pages till here

    public function searchTrips(Request $request)
    {
        $keyword = trim($request->get('q', ''));

        if (mb_strlen($keyword) < 3 || mb_strlen($keyword) > 100) {
            return response()->json([]);
        }

        // SEARCH TRIPS
        $trips = TripModel::where('status', 1)
            ->where('trip_title', 'LIKE', '%' . $keyword . '%')
            ->select('trip_title', 'uri')
            ->limit(8)
            ->get()
            ->map(function ($trip) {
                return [
                    'type' => 'trip',
                    'title' => $trip->trip_title,
                    'url' => route('trip.tripdetail', $trip->uri),
                ];
            });

        // SEARCH BLOGS
        $blogs = BlogModel::where('status', 1)
            ->where(function ($query) use ($keyword) {
                $query->where('title', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('brief', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('blogType', function ($typeQuery) use ($keyword) {
                        $typeQuery->where('title', 'LIKE', '%' . $keyword . '%');
                    });
            })
            ->latest('id')
            ->limit(8)
            ->get()
            ->map(function ($blog) {
                return [
                    'type' => 'blog',
                    'title' => $blog->title,
                    'url' => route('page.blogdetail', $blog->uri),
                ];
            });

        // IDENTIFY FAQ POST TYPE
        $faqType = PostTypeModel::where('template', 'posttypeTemplate-faqs')
            ->where('status', 1)
            ->first();

        // SEARCH FAQS
        $faqs = collect();

        if ($faqType) {
            $faqs = PostModel::where('post_type', $faqType->id)
                ->where('status', 1)
                ->where('post_parent', 0)
                ->where(function ($query) use ($keyword) {
                    $query->where('post_title', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('sub_title', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('uri', 'LIKE', '%' . $keyword . '%');
                })
                ->orderBy('post_order', 'asc')
                ->limit(8)
                ->get()
                ->map(function ($faq) use ($faqType) {
                    return [
                        'type' => 'faq',
                        'title' => $faq->post_title,
                        'url' => route('page.pagedetail', [
                            $faqType->uri,
                            $faq->uri,
                        ]),
                    ];
                });
        }

        // COMBINE RESULTS
        return response()->json(
            $trips->concat($blogs)->concat($faqs)->values()
        );
    }

    public function searchResults(Request $request)
    {
        $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        $keyword = trim($request->input('q'));

        // SEARCH TRIPS
        $trips = TripModel::where('status', 1)
            ->where('trip_title', 'LIKE', '%' . $keyword . '%')
            ->select('trip_title', 'uri', 'thumbnail')
            ->get()
            ->map(function ($trip) {
                return [
                    'type' => 'trip',
                    'title' => $trip->trip_title,
                    'url' => route('trip.tripdetail', $trip->uri),
                    'image' => $trip->thumbnail,
                    'date' => null,
                    'writer' => null,
                ];
            });

        // SEARCH BLOGS
        $blogs = BlogModel::where('status', 1)
            ->where(function ($query) use ($keyword) {
                $query->where('title', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('brief', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('blogType', function ($typeQuery) use ($keyword) {
                        $typeQuery->where('title', 'LIKE', '%' . $keyword . '%');
                    });
            })
            ->get()
            ->map(function ($blog) {
                return [
                    'type' => 'blog',
                    'title' => $blog->title,
                    'url' => route('page.blogdetail', $blog->uri),
                    'image' => $blog->thumbnail,
                    'date' => $blog->blog_date,
                    'writer' => $blog->blog_writer,
                ];
            });

        // IDENTIFY FAQ POST TYPE
        $faqType = PostTypeModel::where('template', 'posttypeTemplate-faqs')
            ->where('status', 1)
            ->first();

        // SEARCH FAQS
        $faqs = collect();

        if ($faqType) {
            $faqs = PostModel::where('post_type', $faqType->id)
                ->where('status', 1)
                ->where('post_parent', 0)
                ->where(function ($query) use ($keyword) {
                    $query->where('post_title', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('sub_title', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('uri', 'LIKE', '%' . $keyword . '%');
                })
                ->get()
                ->map(function ($faq) use ($faqType) {
                    return [
                        'type' => 'faq',
                        'title' => $faq->post_title,
                        'url' => route('page.pagedetail', [
                            $faqType->uri,
                            $faq->uri,
                        ]),
                        'image' => $faq->page_thumbnail,
                        'date' => null,
                        'writer' => null,
                    ];
                });
        }

        // COMBINE ALL RESULTS
        $allResults = $trips->concat($blogs)->concat($faqs)->values();

        // PAGINATION
        $perPage = 9;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $results = new LengthAwarePaginator(
            $allResults->forPage($currentPage, $perPage)->values(),
            $allResults->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('themes.default.search-result', compact(
            'results',
            'keyword'
        ));
    }

    public function contact_us(Request $request)
    {
        $g_recaptcha_response = $request->input('g_recaptcha_response');

        // Verify reCAPTCHA
        if (!$this->getCaptcha($g_recaptcha_response, 'contact')) {
            return back()->with([
                'error' => true,
                'message' => 'Please try again.',
            ]);
        }
        // dd('test');
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'country' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'question' => 'required|string|max:5000',
            'preferred_contact_method' => 'required|in:WhatsApp,Viber,Phone Call,Email',
        ]);

        $contact = Contact::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'number' => $request->phone,
            'country' => $request->country,
            'message' => $request->question,
            'title' => $request->preferred_contact_method,
        ]);
        $setting = SettingModel::where('id', 1)->first();

        // return new AdminContactMail($contact);
        // Mail::to($setting->email_primary)->send(new AdminContactMail($contact));

        return back()->with('success', 'Your message has been sent successfully. Thank you for contacting us!');
    
    }

    public function all_reviews()
    {
        $reviews = TripReview::with('images')->orderBy('usefulness', 'desc')->where('status', 1)->get();
        $trips = TripModel::where('status', 1)->get();
        $countries = TripReview::where('status', 1)
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->distinct()
            ->orderBy('country', 'asc')
            ->pluck('country');

        return view('themes.default.client-reviews', compact('reviews', 'trips', 'countries'));
    }
    
    public function review_helpful($id)
    {
        $review = TripReview::where('status', 1)->findOrFail($id);

        TripReview::where('id', $review->id)->update([
            'usefulness' => DB::raw('COALESCE(usefulness, 0) + 1')
        ]);

        $review->refresh();

        return response()->json([
            'success' => true,
            'usefulness' => $review->usefulness
        ]);
    }

    public function review_post(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'trip_uri'             => 'required||exists:cl_trip_details,uri',
            'trip_name'            => 'nullable|string|max:150',
            'name'                 => 'required|string|max:100',
            'review_title'         => 'required|string|max:150',
            'email'                => 'required|email|max:150',
            'country'              => 'nullable|string|max:80',
            'travel_date'          => 'nullable|date|before_or_equal:today',
            'travel_type'          => 'nullable|string|max:50',
            'rating'               => 'required|integer|min:1|max:5',
            'message'              => 'required|string|max:3000',
            'highlight'            => 'nullable|string|max:250',
            'guide_rating'         => 'nullable|integer|min:1|max:5',
            'accommodation_rating' => 'nullable|integer|min:1|max:5',
            'safety_rating'        => 'nullable|integer|min:1|max:5',
            'recommend'            => 'nullable|in:yes,maybe,no',
            'social_url'           => 'nullable|url|max:300',
            'profile_photo'        => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'photos'               => 'nullable|array|max:6',
            'photos.*'             => 'image|mimes:jpg,jpeg,png,webp',
            'publish_consent'      => 'required|accepted',
            'contact_consent'      => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->with([
                'error' => true,
                'message' => $validator->errors()->first()
            ])->withInput();
        }

        // dd('test');
        $uploadedFiles = [];

        $trip = TripModel::where('uri', $request->trip_uri)->first();
        if (!$trip) {
            return back()->with([
                'error' => true,
                'message' => 'No trip Found'
            ])->withInput();
        }
        try {

            DB::transaction(function () use ($request, $trip, &$uploadedFiles) {

                // PROFILE PHOTO
                $profilePhoto = null;

                if ($request->hasFile('profile_photo')) {
                    $fileName = pathinfo($request->file('profile_photo')->getClientOriginalName(), PATHINFO_FILENAME);
                    $fileName = Str::slug($fileName) . '-' . Str::random(5) . '.webp';
                    $profilePhoto = 'reviews/profile/' . $fileName;

                    $image = Image::make($request->file('profile_photo'))->encode('webp', 80);

                    if (!Storage::disk('public')->put($profilePhoto, (string) $image)) {
                        throw new \Exception('Unable to upload profile photo.');
                    }

                    $uploadedFiles[] = $profilePhoto;
                }

                // CREATE REVIEW
                $review = TripReview::create([
                    'trip_id'              => $trip->id,
                    'trip_title'           => $trip->trip_title,
                    'full_name'            => $request->name,
                    'title'                => $request->review_title,
                    'country'              => $request->country,
                    'email'                => $request->email,
                    'rating'               => $request->rating,
                    'image'                => $profilePhoto,
                    'message'              => $request->message,
                    'travel_date'          => $request->travel_date,
                    'travel_type'          => $request->travel_type,
                    'review_type'          => 'Google',
                    'highlight'            => $request->highlight,
                    'guide_rating'         => $request->guide_rating,
                    'accommodation_rating' => $request->accommodation_rating,
                    'safety_rating'        => $request->safety_rating,
                    'recommend'            => $request->recommend,
                    'social_url'           => $request->social_url,
                    'consent'              => $request->publish_consent ? 1 : 0,
                    'contact_consent'      => $request->contact_consent ? 1 : 0,
                    'status'               => 0,
                ]);

                // MULTIPLE TRAVEL PHOTOS
                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photo) {

                        $fileName = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                        $fileName = Str::slug($fileName) . '-' . Str::random(5) . '.webp';
                        $photoPath = 'reviews/travel/' . $fileName;

                        $image = Image::make($photo)->encode('webp', 85);

                        if (!Storage::disk('public')->put($photoPath, (string) $image)) {
                            throw new \Exception('Unable to upload travel photo.');
                        }

                        $uploadedFiles[] = $photoPath;

                        $review->images()->create([
                            'image' => $photoPath,
                        ]);
                    }
                }
            });

            return back()->with([
                'success' => true,
                'message' => 'Review submitted successfully.'
            ]);
        } catch (\Throwable $e) {

            // Remove uploaded files if database transaction fails
            if (!empty($uploadedFiles)) {
                Storage::disk('public')->delete($uploadedFiles);
            }

            Log::error('Review submission failed: ' . $e->getMessage());

            return back()->with([
                'error' => true,
                'message' => 'Unable to submit your review. Please try again.'
            ])->withInput();
        }
    }


    // Booking Start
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
                // Mail::to($setting->email_primary)->send(new AdminInquiryMail($data));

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

    public function customize_trip(Request $request)
    {
        if ($request->isMethod('get')) {
            $destination = DestinationModel::where('status', 1)->get();
            return view('themes.default.customize-trip', compact('destination'));
        }

        $v = $request->validate([
            'destination'      => 'required|string|max:255',
            'destinationOther' => 'required_if:destination,Other|nullable|string|max:255',

            'tripType'         => 'required|array|min:1',
            'tripType.*'       => 'string|max:100',
            'tripTypeOther'    => [Rule::requiredIf(fn() => in_array('Other', $request->input('tripType', []))), 'nullable', 'string', 'max:255'],
            'specificPlace'    => 'nullable|string|max:255',

            'timeOption'       => 'required|in:roughly,exact,flexible,not_sure',
            'travelMonth'      => 'required_if:timeOption,roughly|nullable|in:January,February,March,April,May,June,July,August,September,October,November,December',
            'arrivalDate'      => 'required_if:timeOption,exact|nullable|date|after_or_equal:today',
            'departureDate'    => 'required_if:timeOption,exact|nullable|date|after_or_equal:arrivalDate',
            'flexibleDuration' => 'required_if:timeOption,flexible|nullable|in:1-4 Days,5-7 Days,8-14 Days,15-21 Days,3+ Weeks',

            'travelParty'      => 'required|in:Solo,Couple,Family,Friends,Group,Not Sure',
            'travelerCount'    => 'required|integer|min:1|max:100',
            'adults'           => 'required_if:travelParty,Family|nullable|integer|min:1|max:100',
            'kids'             => 'nullable|integer|min:0|max:100',

            'experience'       => 'nullable|string|max:100',
            'travelStyle'      => 'required|string|max:100',
            'arrangement'      => 'required|in:Private Trip,Group Joining,Either Is Fine',
            'pace'             => 'required|in:Relaxed Pace,Moderate Pace,Active Pace',
            'accommodation'    => 'required|string|max:100',
            'matters'          => 'required|array|min:1',
            'matters.*'        => 'string|max:100',

            'additionalNotes'  => 'nullable|string|max:5000',

            'fullName'         => 'required|string|max:255',
            'emailAddress'     => 'required|email|max:255',
            'phoneWhatsApp'    => ['required', 'string', 'max:30'],
            'country'          => 'required|string|max:100',
        ], [
            'tripType.required' => 'Please select at least one trip type.',
            'matters.required'  => 'Please select at least one option under "What matters to you?".',
        ]);

        $isOtherDest = $v['destination'] === 'Other';
        $isFamily    = $v['travelParty'] === 'Family';
        $opt         = $v['timeOption'];

        $g_recaptcha_response = $request->input('g_recaptcha_response');

        // Verify reCAPTCHA
        if (!$this->getCaptcha($g_recaptcha_response, 'customize')) {
            return back()->with([
                'error' => true,
                'message' => 'Please try again.',
            ]);
        }
        // dd($request->all());

        $customize = CustomizeModel::create([
            'destination'       => $isOtherDest ? ($v['destinationOther'] ?? 'Other') : $v['destination'],
            'destination_other' => $isOtherDest ? $v['destinationOther'] : null,
            'trip_types'        => $v['tripType'],
            'trip_type_other'   => in_array('Other', $v['tripType']) ? ($v['tripTypeOther'] ?? null) : null,
            'specific_place'    => $v['specificPlace'] ?? null,

            // store only the fields that match the chosen timing option
            'time_option'       => $opt,
            'travel_month'      => $opt === 'roughly'  ? $v['travelMonth'] : null,
            'arrival_date'      => $opt === 'exact'    ? $v['arrivalDate'] : null,
            'departure_date'    => $opt === 'exact'    ? $v['departureDate'] : null,
            'flexible_duration' => $opt === 'flexible' ? $v['flexibleDuration'] : null,

            'travel_party'      => $v['travelParty'],
            'traveler_count'    => $isFamily ? ($v['adults'] + ($v['kids'] ?? 0)) : $v['travelerCount'],
            'adults'            => $isFamily ? $v['adults'] : null,
            'kids'              => $isFamily ? ($v['kids'] ?? 0) : null,

            'experience'        => $v['experience'] ?? null,
            'travel_style'      => $v['travelStyle'],
            'arrangement'       => $v['arrangement'],
            'pace'              => $v['pace'],
            'accommodation'     => $v['accommodation'],
            'matters'           => $v['matters'],
            'additional_notes'  => $v['additionalNotes'] ?? null,

            'full_name'         => $v['fullName'],
            'email'             => $v['emailAddress'],
            'phone'             => $v['phoneWhatsApp'],
            'country'           => $v['country'],
            'ip_address'        => $request->ip(),
        ]);

        $setting = SettingModel::where('id', 1)->first();

        try {
            // return new UserCustomizeTrip($customize);
            // Mail::to($setting->email_primary)->send(new AdminCustomizeTrip($customize));
            return new UserCustomizeTrip($customize);
            // Mail::to($customize->email)->send(new UserCustomizeTrip($customize));
        } catch (\Exception $e) {
            Log::warning('User email failed: ' . $e->getMessage());
        }

        return back()->with([
            'success' => true,
            'message' => 'Customized Trip Booking form submitted successfully'
        ]);
    }

    public function join_group()
    {
        $schedules = TripScheduleModel::where('availability', 'AVAILABLE')
            ->whereHas('trip', function ($query) {
                $query->where('status', 1);
            })
            ->with(['trip.activities', 'trip.regions'])
            ->orderBy('ordering', 'asc')
            ->paginate(9);

        // dd($schedules);
        return view('themes.default.join-group', compact('schedules'));
    }

    // booking page
    public function book_trip(Request $request)
    {
        $request->validate([
            'schedule' => 'nullable|integer|exists:cl_trip_schedule,id',
            'trip_uri' => 'nullable|string|max:255|exists:cl_trip_details,uri',
            'booking_type' => 'nullable|in:full_board,base_camp',
        ]);

        $schedule = null;
        $trip = null;
        $bookingType = $request->booking_type;

        if ($request->filled('schedule')) {
            $schedule = TripScheduleModel::with('trip')->findOrFail($request->schedule);
            $trip = $schedule->trip;
        } elseif ($request->filled('trip_uri')) {
            $trip = TripModel::where('uri', $request->trip_uri)->firstOrFail();
        }
        $terms = PostTypeModel::where('id' ,7)->first();

        // dd($request->all(), $schedule, $trip);

        return view('themes.default.booking', compact('schedule', 'trip', 'terms', 'bookingType'));
    }

    // booking submit
    public function post_tripbooking(Request $request)
    {
        $g_recaptcha_response = $request->input('g_recaptcha_response');

        // Verify reCAPTCHA
        if (!$this->getCaptcha($g_recaptcha_response, 'booking')) {
            return back()->with([
                'error' => true,
                'message' => 'Please try again.',
            ]);
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                // Trip
                'schedule_id' => 'nullable|integer|exists:cl_trip_schedule,id',
                'trip_uri' => 'required|string|exists:cl_trip_details,uri',
                'booking_type' => 'nullable|in:full_board,base_camp',

                // Personal details
                'full_name' => 'required|string|min:2|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:30',
                'address' => 'required|string|max:500',
                'country' => 'required|string|max:150',

                // Travellers
                'travellers' => 'required|integer|min:1|max:50',
                'adult_pax' => 'required|integer|min:1|max:50',
                'children_pax' => 'required|integer|min:0|max:50',

                // Contact details
                'whatsapp_viber' => 'nullable|string|max:30',
                'preferred_contact_method' => 'required|in:whatsapp,viber,phone_call,email',
                'preferred_contact_detail' => 'nullable|string|max:255',

                // Payment
                'payment_method' => 'nullable',
                'payment_option' => 'nullable',

                // Travel dates
                'arrival_date' => 'required|date|after_or_equal:today',
                'departure_date' => 'required|date|after:arrival_date',

                // Additional details
                'remark' => 'nullable|string|max:2000',

                // Agreements
                'terms' => 'required|accepted',
                'captcha_check' => 'required|accepted',
            ]);

            if ($validator->fails()) {
                return back()->with([
                    'error' => true,
                    'message' => $validator->errors()->first()
                ])->withInput();
            }

            $validated = $validator->validated();
            // dd($request->all(), $validated);


            $trip = TripModel::where('uri', $validated['trip_uri'])->firstOrFail();

            $data = BookingModel::create([
                'trip_id' => $trip->id,
                'schedule_id' => $validated['schedule_id'] ?? null,
                'type' => $validated['booking_type'] ?? null,
                'trip_title' => $trip->trip_title,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'country' => $validated['country'],
                'total_travellers' => $validated['travellers'],
                'adult_pax' => $validated['adult_pax'],
                'children_pax' => $validated['children_pax'],
                'whatsapp_viber' => $validated['whatsapp_viber'] ?? null,
                'preferred_contact_method' => $validated['preferred_contact_method'],
                'preferred_contact_detail' => $validated['preferred_contact_detail'] ?? null,
                'payment_method' => $validated['payment_method'] ?? null,
                'payment_option' => $validated['payment_option'] ?? null,
                'arrival_date' => $validated['arrival_date'],
                'departure_date' => $validated['departure_date'],
                'remark' => $validated['remark'] ?? null,
                'terms_accepted' => 1,
                'status' => 'pending',
            ]);

            
            try {
                // return new AdminBookingMail($data);
                // Mail::to('test@test.com')->send(new AdminBookingMail($data));
                
                // return new UserBookingMail($data);
                // Mail::to($data->email)->send(new UserBookingMail($data));
            } catch (\Exception $e) {
                Log::warning('User email failed: ' . $e->getMessage());
            }

            return back()->with([
                'success' => true,
                'message' => 'Booking form submitted successfully'
            ]);

        } else {

            return back()->with([
                'error' => true,
                'message' => 'Please Try Again!'
            ]);
        }
    }

    public function subscribe(Request $request)
    {
        $g_recaptcha_response = $request->input('g_recaptcha_response');

        // Verify reCAPTCHA
        if (!$this->getCaptcha($g_recaptcha_response, 'subscribe')) {
            return back()->with([
                'error' => true,
                'message' => 'Please try again.',
            ]);
        }

        $request->validate([
            'email' => 'required|email',
        ]);

        // dd($request->all());
        Subscriber::create([
            'email' => $request->email
        ]);

        return back()->with([
            'success' => true,
            'message' => 'Newsletter Subscribed Successfully!'
        ]);
        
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

    // Extra
    private function getCaptcha__($secretKey)
    {
        $secret_key = env('SECRET_KEY');
        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=" . $secret_key . "&response={$secretKey}");
        $result = json_decode($response);
        return $result;
    }

    private function getCaptcha($token, $expectedAction = 'contact')
    {
        if (empty($token)) {
            return false;
        }

        try {
            $response = \Illuminate\Support\Facades\Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => env('SECRET_KEY'),
                    'response' => $token,
                    'remoteip' => request()->ip(),
                ]);
            // dd($response->json());
            if (!$response->successful()) {
                return false;
            }

            $result = $response->json();

            return ($result['success'] ?? false) === true
                && ($result['action'] ?? '') === $expectedAction
                && ($result['score'] ?? 0) >= 0.5;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('reCAPTCHA verification failed: ' . $e->getMessage());

            return false;
        }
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
