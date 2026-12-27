<?php


namespace App\Models\Images;

use App\Models\Traits\HasSeo;
use Illuminate\Database\Eloquent\Model;

class ImageCategoryModel extends Model
{
    use HasSeo;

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
