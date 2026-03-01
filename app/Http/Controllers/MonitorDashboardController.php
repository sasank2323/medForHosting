<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Doctor;
use App\Models\Review;
use App\Models\MedicalDocument;
use App\Models\User;
use Illuminate\Http\Request;

class MonitorDashboardController extends Controller
{
    /**
     * Display monitor dashboard
     */
    public function index()
    {
        $stats = [
            'total_hospitals' => Hospital::count(),
            'total_doctors' => Doctor::count(),
            'total_reviews' => Review::count(),
            'total_users' => User::where('role', 'patient')->count(),
            'pending_documents' => MedicalDocument::where('verification_status', 'pending')->count(),
        ];

        return view('monitor.dashboard', compact('stats'));
    }

    /**
     * Display hospitals management
     */
    public function hospitals()
    {
        $hospitals = Hospital::withCount('doctors', 'reviews')->paginate(10);
        return view('monitor.hospitals', compact('hospitals'));
    }

    /**
     * Display doctors management
     */
    public function doctors()
    {
        $doctors = Doctor::with('hospital')->paginate(10);
        return view('monitor.doctors', compact('doctors'));
    }

    /**
     * Display reviews moderation
     */
    public function reviews()
    {
        $reviews = Review::with(['user', 'hospital'])->latest()->paginate(10);
        return view('monitor.reviews', compact('reviews'));
    }

    /**
     * Display documents moderation
     */
    public function documents()
    {
        $documents = MedicalDocument::with(['review.user', 'review.hospital'])
            ->latest()
            ->paginate(10);
        return view('monitor.documents', compact('documents'));
    }

    /**
     * Display users management
     */
    public function users()
    {
        $users = User::where('role', 'patient')->paginate(10);
        return view('monitor.users', compact('users'));
    }

    /**
     * Suspend a user
     */
    public function suspendUser(User $user)
    {
        if ($user->isMonitor()) {
            return back()->with('error', 'Cannot suspend a monitor user.');
        }

        $user->update(['status' => 'suspended']);

        return back()->with('success', 'User suspended successfully.');
    }

    /**
     * Activate a user
     */
    public function activateUser(User $user)
    {
        $user->update(['status' => 'active']);

        return back()->with('success', 'User activated successfully.');
    }
}
