<?php

namespace App\Models\Blogs;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasSeo;

class BlogModel extends Model
{
    use HasSeo;

    protected $table = 'cl_blogs';

    protected $fillable = [
        'title',
        'uri',
        'is_featured',
        'show_in_home',
        'home_selected_at',
        'status',
        'sub_title',
        'associated_title',
        'brief',
        'description',
        'banner',
        'thumbnail',
        'blog_order',
        'blog_writer',
        'blog_type',
        'blog_date',
    ];

    public function blogType()
    {
        return $this->belongsTo(\App\Models\Blogs\BlogTypeModel::class, 'blog_type', 'id');
    }
}
