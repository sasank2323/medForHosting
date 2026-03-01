<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'hospital_id',
        'doctor_id',
        'treatment_type',
        'money_spent',
        'medicines_text',
        'review_text',
        'rating',
        'thread',
    ];

    /**
     * Get the user that owns the review
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the hospital that owns the review
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Get the doctor that owns the review (nullable)
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get all medical documents for the review
     */
    public function medicalDocuments()
    {
        return $this->hasMany(MedicalDocument::class);
    }

    /**
     * Get thread reviews as array of IDs
     */
    public function getThreadIdsAttribute()
    {
        if (empty($this->thread)) {
            return [];
        }
        return array_map('trim', explode(',', $this->thread));
    }

    /**
     * Get connected thread reviews
     */
    public function getThreadReviews()
    {
        $threadIds = $this->getThreadIdsAttribute();
        if (empty($threadIds)) {
            return collect();
        }
        return Review::whereIn('id', $threadIds)
            ->where('user_id', $this->user_id)
            ->with(['hospital'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get bills for the review
     */
    public function bills()
    {
        return $this->medicalDocuments()->where('type', 'bill');
    }

    /**
     * Get prescriptions for the review
     */
    public function prescriptions()
    {
        return $this->medicalDocuments()->where('type', 'prescription');
    }
}
