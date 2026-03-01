<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Show the form for creating a new doctor
     */
    public function create()
    {
        $hospitals = Hospital::all();
        return view('doctors.create', compact('hospitals'));
    }

    /**
     * Store a newly created doctor
     */
    public function store(StoreDoctorRequest $request)
    {
        $doctor = Doctor::create($request->validated());

        return redirect()->route('hospitals.show', $doctor->hospital_id)
            ->with('success', 'Doctor added successfully.');
    }

    /**
     * Show the form for editing the doctor
     */
    public function edit(Doctor $doctor)
    {
        $hospitals = Hospital::all();
        return view('doctors.edit', compact('doctor', 'hospitals'));
    }

    /**
     * Update the specified doctor
     */
    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'experience' => ['required', 'integer', 'min:0'],
        ]);

        $doctor->update($validated);

        return redirect()->route('hospitals.show', $doctor->hospital_id)
            ->with('success', 'Doctor updated successfully.');
    }

    /**
     * Remove the specified doctor
     */
    public function destroy(Doctor $doctor)
    {
        $hospitalId = $doctor->hospital_id;
        $doctor->delete();

        return redirect()->route('hospitals.show', $hospitalId)
            ->with('success', 'Doctor deleted successfully.');
    }
}
