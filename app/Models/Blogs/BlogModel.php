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
}
