<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaMetadata extends Model
{
    protected $fillable = [
        'file_path',
        'caption',
        'alt_text',
    ];
}