<?php

namespace App\Models\Images;

use App\Models\Traits\HasSeo;
use Illuminate\Database\Eloquent\Model;

class ImageModel extends Model
{
    use HasSeo;

    protected $table = 'cl_images';

    protected $fillable = [
        'title',
        'uri',
        'brief',
        'types',
        'category_id',
        'video_link',
        'image',
        'image_alt',
        'status',
        'ordering',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'status' => 'boolean',
        'ordering' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(ImageCategoryModel::class, 'category_id');
    }
}
