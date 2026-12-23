<?php

namespace App\Models\Blogs;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasSeo;

class BlogTypeModel extends Model
{
    use HasSeo;

    protected $table = 'cl_blog_types';

    protected $fillable = [
        'title'
    ];

    public function blogs()
    {
        return $this->hasMany(\App\Models\Blogs\BlogModel::class, 'blog_type', 'id');
    }
}
