<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TripReviewImage extends Model
{
    protected $table = 'trip_review_images';
    protected $fillable = [
        'review_id',
        'image',
    ];

    public function review()
    {
        return $this->belongsTo(TripReview::class, 'review_id');
    }

    /**
     * Resolve the public URL for the review gallery image.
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
