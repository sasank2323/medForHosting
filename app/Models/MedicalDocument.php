<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MedicalDocument extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'review_id',
        'file_path',
        'type',
        'verification_status',
    ];

    /**
     * Get the review that owns the document
     */
    public function review()
    {
        return $this->belongsTo(Review::class);
    }

    /**
     * Get full file URL
     */
    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    /**
     * Check if document is a bill
     */
    public function isBill(): bool
    {
        return $this->type === 'bill';
    }

    /**
     * Check if document is a prescription
     */
    public function isPrescription(): bool
    {
        return $this->type === 'prescription';
    }

    /**
     * Check if document is pending
     */
    public function isPending(): bool
    {
        return $this->verification_status === 'pending';
    }

    /**
     * Check if document is approved
     */
    public function isApproved(): bool
    {
        return $this->verification_status === 'approved';
    }

    /**
     * Check if document is rejected
     */
    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }
}
