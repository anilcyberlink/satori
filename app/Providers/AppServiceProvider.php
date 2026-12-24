<?php

namespace App\Providers;

use App\Models\Destinations\DestinationModel;
use App\Models\Posts\PostModel;
use App\Models\Travels\TripModel;
use App\Models\Settings\SettingModel;
use App\Models\Travels\RegionModel;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Posts\PostTypeModel;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */

    public function boot()
    {
        // Avoid querying application tables during automated tests.
        if ($this->app->runningInConsole() && $this->app->runningUnitTests()) {
            return;
        }

        $setting = SettingModel::where('id', 1)->first();
        $related_posttype = PostTypeModel::where(['is_footer' => '0', 'status' => 1])
            ->where('id', '!=', 13)
            ->orderBy('ordering', 'asc')
            ->get();

        $expeditions = DestinationModel::get();
        $regions = RegionModel::get();
        $partners = PostModel::where('post_type', 6)->get();
        $footers = PostModel::where('post_type', 7)->get();

        $popular = TripModel::where('visiter', '>', 0)
            ->orderBy('visiter', 'desc')
            ->limit(5)
            ->get();

        View::share([
            'setting' => $setting,
            'related_posttype' => $related_posttype,
            'expeditions' => $expeditions,
            'regions' => $regions,
            'partners' => $partners,
            'footers' => $footers,
            'popular' => $popular,
        ]);
    }
}
