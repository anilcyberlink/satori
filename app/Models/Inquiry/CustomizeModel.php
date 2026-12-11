<?php

namespace App\Models\Inquiry;

use Illuminate\Database\Eloquent\Model;

class CustomizeModel extends Model
{
    protected $table = 'cl_trip_customize';
    
    protected $fillable = [
        'destination',
        'destination_other',
        'trip_types',
        'trip_type_other',
        'specific_place',
        'time_option',
        'travel_month',
        'arrival_date',
        'departure_date',
        'flexible_duration',
        'travel_party',
        'traveler_count',
        'adults',
        'kids',
        'experience',
        'travel_style',
        'arrangement',
        'pace',
        'accommodation',
        'matters',
        'additional_notes',
        'full_name',
        'email',
        'phone',
        'country',
        'status',
        'ip_address',
    ];

    protected $casts = [
        'trip_types' => 'array',
        'matters'    => 'array',
        'arrival_date'   => 'date',
        'departure_date' => 'date',
    ];
}


