<?php

namespace App\Models\Models\Travels;

use Illuminate\Database\Eloquent\Model;

class TripFactModel extends Model
{
    protected $table = 'trip_facts';

    protected $fillable = [
        'title',
        'class',
        'icon',
        'status',
        'created_at',
        'updated_at',
    ];
}
