<?php

namespace App\Http\ViewComposers;

use Illuminate\Contracts\View\View;
use App\Models\Travels\ActivityModel;
use App\Models\Posts\PostTypeModel;

class FooterComposer{

	 public function __construct()
    {
        // Dependencies automatically resolved by service container...
    }

	public function compose(View $view)
    {
        $view->with('company', PostTypeModel::where(['is_footer' => '1', 'status' => 1])->orderBy('ordering', 'asc')->get());
        $view->with('expedition', ActivityModel::where('activity_parent', 'expedition')->orderBy('ordering', 'asc')->get());
        $view->with('trekking', ActivityModel::where('activity_parent', 'trekking')->orderBy('ordering', 'asc')->get());


	}
}
