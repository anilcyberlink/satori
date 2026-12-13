<?php

namespace App\Models\Images;

use Illuminate\Database\Eloquent\Model;

class ImageCategoryModel extends Model
{
    protected $table = 'cl_image_categories';

    protected $fillable = [
        'title',
        'uri',
        'brief',
        'banner',
        'banner_alt',
        'status',
        'ordering',
    ];
    public function images()
    {
        return $this->hasMany(ImageModel::class, 'category_id');
    }
}
