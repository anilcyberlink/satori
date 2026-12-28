<?php

namespace App\Models\Traits;

use App\Models\Banners\MultiBannerModel;

trait HasMultiBanners
{
    public function multiBanners()
    {
        return $this->morphMany(MultiBannerModel::class, 'bannerable');
    }

    protected static function bootHasMultiBanners()
    {
        static::deleting(function ($model) {
            $model->multiBanners()->each(function ($banner) {
                $banner->delete();
            });
        });
    }
}
