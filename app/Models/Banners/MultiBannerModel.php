<?php

namespace App\Models\Banners;

use Illuminate\Database\Eloquent\Model;

class MultiBannerModel extends Model
{
    protected $table = 'cl_model_banners';

    protected $fillable = [
        'title',
        'image',
        'status',
    ];

    public function bannerable()
    {
        return $this->morphTo();
    }

    protected static function booted()
    {
        static::deleting(function ($banner) {
            $path = public_path('uploads/original/' . $banner->image);

            if ($banner->image && file_exists($path)) {
                unlink($path);
            }
        });
    }
}
