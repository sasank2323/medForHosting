<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    /**
     * Display user dashboard
     */
    public function index()
    {
        $user = auth()->user();
        $reviews = $user->reviews()->with(['hospital', 'medicalDocuments'])->latest()->get();

        return view('dashboard.index', compact('reviews'));
    }
}
