<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'hospital_id',
        'name',
        'specialization',
        'experience',
    ];

    /**
     * Get the hospital that owns the doctor
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Get all reviews for the doctor
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
