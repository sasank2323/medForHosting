<?php

namespace App\Http\Controllers;

use App\Models\MedicalDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicalDocumentController extends Controller
{
    /**
     * Update document verification status (Monitor only)
     */
    public function updateStatus(Request $request, MedicalDocument $document)
    {
        if (!auth()->user()->isMonitor()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'verification_status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $document->update($validated);

        return back()->with('success', 'Document status updated successfully.');
    }

    /**
     * Remove the specified document
     */
    public function destroy(MedicalDocument $document)
    {
        // Check if user owns the review or is a monitor
        if (auth()->id() !== $document->review->user_id && !auth()->user()->isMonitor()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }
}
