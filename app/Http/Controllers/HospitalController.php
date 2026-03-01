<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHospitalRequest;
use App\Http\Requests\UpdateHospitalRequest;
use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * Display a listing of hospitals (Home Page)
     */
    public function index(Request $request)
    {
        $query = Hospital::query();

        if ($request->has('search') && !empty($request->search)) {
            $query->search($request->search);
        }

        $hospitals = $query->paginate(12);

        return view('hospitals.index', compact('hospitals'));
    }

    /**
     * Show the form for creating a new hospital
     */
    public function create()
    {
        return view('hospitals.create');
    }

    /**
     * Store a newly created hospital
     */
    public function store(StoreHospitalRequest $request)
    {
        $hospital = Hospital::create($request->validated());

        return redirect()->route('hospitals.show', $hospital)
            ->with('success', 'Hospital created successfully.');
    }

    /**
     * Display the specified hospital
     */
    public function show(Hospital $hospital)
    {
        $hospital->load(['doctors', 'reviews.user', 'reviews.medicalDocuments']);
        
        $averageRating = $hospital->averageRating();
        $totalReviews = $hospital->totalReviews();

        return view('hospitals.show', compact('hospital', 'averageRating', 'totalReviews'));
    }

    /**
     * Show the form for editing the hospital
     */
    public function edit(Hospital $hospital)
    {
        return view('hospitals.edit', compact('hospital'));
    }

    /**
     * Update the specified hospital
     */
    public function update(UpdateHospitalRequest $request, Hospital $hospital)
    {
        $hospital->update($request->validated());

        return redirect()->route('hospitals.show', $hospital)
            ->with('success', 'Hospital updated successfully.');
    }

    /**
     * Remove the specified hospital
     */
    public function destroy(Hospital $hospital)
    {
        $hospital->delete();

        return redirect()->route('hospitals.index')
            ->with('success', 'Hospital deleted successfully.');
    }
}
