<?php

namespace App\Models\Travels;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasSeo;
use App\Models\Banners\MultiBannerModel;

class ActivityModel extends Model
{
    use HasSeo;
    protected $table = 'cl_trip_activities';
    protected $fillable = ['activity_parent', 'title', 'sub_title', 'template', 'uri', 'thumbnail', 'banner', 'excerpt', 'content', 'external_link', 'meta_keyword', 'meta_description', 'ordering', 'status', 'isdefault', 'category_video', 'thumbnail_alt', 'banner_alt'];

    public function trips()
    {
        return $this->belongsToMany('App\Models\Travels\TripModel', 'cl_trip_activity_rel', 'activity_id', 'trip_id')->orderBy('ordering', 'desc');
    }

    public function regions()
    {
        return $this->belongsToMany('App\Models\Travels\RegionModel', 'cl_trip_activity_region_rel', 'activity_id', 'region_id');
    }
    public function relatedActivities()
    {
        return $this->belongsToMany('App\Models\Travels\ActivityModel', 'cl_trip_activity_rel', 'activity_id', 'trip_id');
    }
    public function multiBanners()
    {
        return $this->morphMany(MultiBannerModel::class, 'bannerable');
    }
}
