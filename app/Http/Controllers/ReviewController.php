<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Hospital;
use App\Models\Review;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    /**
     * Show the form for creating a new review
     */
    public function create()
    {
        $hospitals = Hospital::all();
        return view('reviews.create', compact('hospitals'));
    }

    /**
     * Store a newly created review
     */
    public function store(StoreReviewRequest $request)
    {
        $review = Review::create([
            'user_id' => auth()->id(),
            'hospital_id' => $request->hospital_id,
            'doctor_id' => $request->doctor_id,
            'treatment_type' => $request->treatment_type,
            'money_spent' => $request->money_spent,
            'medicines_text' => $request->medicines_text,
            'review_text' => $request->review_text,
            'rating' => $request->rating,
            'thread' => $request->thread,
        ]);

        // Handle bill uploads
        if ($request->hasFile('bills')) {
            foreach ($request->file('bills') as $bill) {
                $path = $bill->store('documents', 'public');
                $review->medicalDocuments()->create([
                    'file_path' => $path,
                    'type' => 'bill',
                    'verification_status' => 'pending',
                ]);
            }
        }

        // Handle prescription uploads
        if ($request->hasFile('prescriptions')) {
            foreach ($request->file('prescriptions') as $prescription) {
                $path = $prescription->store('documents', 'public');
                $review->medicalDocuments()->create([
                    'file_path' => $path,
                    'type' => 'prescription',
                    'verification_status' => 'pending',
                ]);
            }
        }

        return redirect()->route('hospitals.show', $review->hospital_id)
            ->with('success', 'Review submitted successfully.');
    }

    /**
     * Display the specified review
     */
    public function show(Review $review)
    {
        $review->load(['user', 'hospital', 'doctor', 'medicalDocuments']);
        
        // Get thread reviews if any
        $threadReviews = $review->getThreadReviews();

        return view('reviews.show', compact('review', 'threadReviews'));
    }

    /**
     * Remove the specified review
     */
    public function destroy(Review $review)
    {
        // Check if user owns the review or is a monitor
        if (auth()->id() !== $review->user_id && !auth()->user()->isMonitor()) {
            abort(403, 'Unauthorized action.');
        }

        $hospitalId = $review->hospital_id;

        // Delete associated documents
        foreach ($review->medicalDocuments as $document) {
            Storage::disk('public')->delete($document->file_path);
            $document->delete();
        }

        $review->delete();

        return redirect()->route('hospitals.show', $hospitalId)
            ->with('success', 'Review deleted successfully.');
    }
}
