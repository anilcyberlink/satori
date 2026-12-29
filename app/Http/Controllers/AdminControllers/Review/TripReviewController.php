<?php

namespace App\Http\Controllers\AdminControllers\Review;

use App\Http\Controllers\Controller;
use App\Model\TripReview;
use App\Model\TripReviewImage;
use App\Models\Travels\TripModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TripReviewController extends Controller
{
    public function trip_review(Request $request)
    {
        $review = TripReview::with('trips')->orderBy('id', 'desc')->get();

        return view('admin.trip-reviews.index', compact('review'));
    }


    public function post_trip_review(Request $request)
    {
        if ($request->isMethod('get')) {
            $trip = TripModel::all();
            $ord = TripReview::max('ordering');
            $ordering = ($ord + 1);

            return view('admin.trip-reviews.create', compact('trip', 'ordering'));
        }
        
        $request->validate([
            'trip_id'       => 'required|integer|exists:cl_trip_details,id',
            'full_name'     => 'required|string|max:255',
            'country'       => 'required|string|max:100',
            'email'         => 'nullable|email|max:255',
            'contact'       => 'nullable|string|max:50',
            'title'         => 'required|string|max:255',
            'rating'        => 'required|integer|min:1|max:5',
            'message'       => 'required|string',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'trip_photos'   => 'nullable|array|max:5',
            'trip_photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $trip = TripModel::findOrFail($request->trip_id);

        $destinationPath = public_path('uploads/reviews');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $trip, $destinationPath, &$uploadedFiles) {

                // CREATE REVIEW
                $review = new TripReview();
                $review->trip_id = $trip->id;
                $review->trip_title = $trip->trip_title;
                $review->full_name = $request->full_name;
                $review->country = $request->country;
                $review->email = $request->email;
                $review->review_type = $request->review_type;
                $review->contact = $request->contact;
                $review->title = $request->title;
                $review->rating = $request->rating;
                $review->ordering = $request->ordering;
                $review->message = $request->message;
                $review->status = 0;
                $review->consent = 1;
                $review->usefulness = 1;

                // PROFILE PHOTO
                if ($request->hasFile('photo')) {
                    $filename = $this->storeReviewImage($request->file('photo'), $destinationPath);
                    $uploadedFiles[] = $filename;
                    $review->image = $filename;
                }

                $review->save();

                // MULTIPLE TRIP PHOTOS
                if ($request->hasFile('trip_photos')) {
                    foreach ($request->file('trip_photos') as $photo) {
                        $filename = $this->storeReviewImage($photo, $destinationPath);
                        $uploadedFiles[] = $filename;

                        $review->images()->create([
                            'image' => $filename,
                        ]);
                    }
                }
            });

            return redirect()->back()->with('success', 'Review Created Successfully');
        } catch (\Throwable $e) {

            // CLEANUP UPLOADED FILES IF DATABASE SAVE FAILS
            foreach ($uploadedFiles as $filename) {
                $path = $destinationPath . '/' . $filename;

                if (file_exists($path)) {
                    unlink($path);
                }
            }

            \Log::error('Trip review creation failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Unable to create review. Please try again.')->withInput();
        }
    }


    public function view_trip_review($id)
    {
        $data = TripReview::with('images')->findOrFail($id);
        // dd($data);

        return view('admin.trip-reviews.show', compact('data'));
    }

    public function review_status(Request $request)
    {
        $review = TripReview::findOrFail($request->status);
        $review->status = $request->status_value;
        $review->save();
        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }

    public function delete_trip_review_image($id)
    {
        $img = TripReviewImage::findOrFail($id);
        $this->deleteReviewImageFile($img->image);
        $img->delete();

        return response()->json(['success' => true]);
    }


    public function edit_trip_review(Request $request, $id)
    {
        if ($request->isMethod('get')) {
            $trip = TripModel::all();
            $data = TripReview::with('images')->findOrFail($id);
            $ord = TripReview::max('ordering');
            $ordering = $data->ordering ?? ($ord + 1);

            // dd($ordering);
            return view('admin.trip-reviews.edit', compact('trip', 'data', 'ordering'));
        }

        $review = TripReview::with('images')->findOrFail($id);

        $request->validate([
            'trip_id'       => 'required|integer|exists:cl_trip_details,id',
            'full_name'     => 'required|string|max:255',
            'country'       => 'required|string|max:100',
            'email'         => 'nullable|email|max:255',
            'contact'       => 'nullable|string|max:50',
            'title'         => 'required|string|max:255',
            'rating'        => 'required|integer|min:1|max:5',
            'message'       => 'required|string',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'trip_photos'   => 'nullable|array',
            'trip_photos.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $newPhotos = $request->file('trip_photos', []);
        if ($review->images()->count() + count($newPhotos) > 5) {
            return back()->withErrors(['trip_photos' => 'Maximum 5 images allowed in total.'])->withInput();
        }

        $trip = TripModel::findOrFail($request->trip_id);
        $destinationPath = public_path('uploads/reviews');
        if (!file_exists($destinationPath)) mkdir($destinationPath, 0755, true);

        $uploadedFiles = [];
        $oldProfileImage = $review->image;

        try {
            DB::transaction(function () use ($request, $review, $trip, $newPhotos, $destinationPath, &$uploadedFiles) {
                $review->trip_id = $trip->id;
                $review->trip_title = $trip->trip_title;
                $review->full_name = $request->full_name;
                $review->country = $request->country;
                $review->review_type = $request->review_type;
                $review->email = $request->email;
                $review->contact = $request->contact;
                $review->title = $request->title;
                $review->rating = $request->rating;
                $review->usefulness = $request->usefulness;
                $review->message = $request->message;
                $review->ordering = $request->ordering;

                if ($request->hasFile('photo')) {
                    $filename = $this->storeReviewImage($request->file('photo'), $destinationPath);
                    $uploadedFiles[] = $filename;
                    $review->image = $filename;
                }

                $review->save();

                foreach ($newPhotos as $photo) {
                    $filename = $this->storeReviewImage($photo, $destinationPath);
                    $uploadedFiles[] = $filename;
                    $review->images()->create(['image' => $filename]);
                }
            });

            // Delete the old profile image only after successful database update.
            if ($request->hasFile('photo') && $oldProfileImage) {
                $this->deleteReviewImageFile($oldProfileImage);
            }

            return redirect()->back()->with('success', 'Review Updated Successfully');
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $filename) {
                $path = $destinationPath . '/' . $filename;
                if (file_exists($path)) unlink($path);
            }

            \Log::error('Trip review update failed: ' . $e->getMessage());
            return back()->with('error', 'Unable to update review. Please try again.')->withInput();
        }
    }


    public function delete_trip_review(Request $request)
    {
        $id = $request->id;
        $review = TripReview::with('images')->findOrFail($id);

        // Delete profile image file
        $this->deleteReviewImageFile($review->image);

        // Delete trip photo files and their rows
        foreach ($review->images as $img) {
            $this->deleteReviewImageFile($img->image);
            $img->delete();
        }

        $review->delete();

        return redirect()->back()->with('success', 'Review deleted successfully');
    }

    /**
     * Store a review image as WebP in the public reviews folder and return only its filename.
     */
    private function storeReviewImage($file, string $destinationPath): string
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename = Str::slug($originalName) . '-' . Str::random(5) . '.webp';

        Image::make($file)->encode('webp', 80)->save($destinationPath . '/' . $filename);

        return $filename;
    }

    /**
     * Delete a review image from either the public storage disk or public/uploads/reviews.
     */
    private function deleteReviewImageFile(?string $imagePath): void
    {
        if (empty($imagePath)) {
            return;
        }

        if (strpos($imagePath, 'reviews/') === 0) {
            Storage::disk('public')->delete($imagePath);
            return;
        }

        $fullPath = public_path('uploads/reviews/' . $imagePath);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
