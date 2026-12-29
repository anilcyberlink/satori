<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TripReview extends Model
{
    protected $table = 'trip_reviews';

    protected $fillable = [
        'trip_id',
        'trip_title',
        'full_name',
        'title',
        'country',
        'email',
        'rating',
        'image',
        'message',
        'status',
        'ordering',
        'contact',
        'consent',
        'usefulness',
        'travel_date',
        'travel_type',
        'review_type',
        'highlight',
        'guide_rating',
        'accommodation_rating',
        'safety_rating',
        'recommend',
        'social_url',
        'contact_consent'
    ];

    public function images()
    {
        return $this->hasMany(TripReviewImage::class, 'review_id');
    }

    public function trips()
    {
        return $this->belongsTo('App\Models\Travels\TripModel', 'trip_id');
    }

    /**
     * Resolve the public URL for the reviewer's profile image.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        return strpos($this->image, 'reviews/') === 0
            ? asset('storage/' . $this->image)
            : asset('uploads/reviews/' . $this->image);
    }
}
