<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Review;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->isPatient() && $this->user()->isActive();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'treatment_type' => ['required', 'string', 'max:255'],
            'money_spent' => ['required', 'numeric', 'min:0'],
            'medicines_text' => ['nullable', 'string'],
            'review_text' => ['required', 'string', 'min:10'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'thread' => ['nullable', 'string', function ($attribute, $value, $fail) {
                $this->validateThreadIds($value, $fail);
            }],
            'bills' => ['nullable', 'array'],
            'bills.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'prescriptions' => ['nullable', 'array'],
            'prescriptions.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    /**
     * Validate thread IDs belong to the current user
     */
    private function validateThreadIds($value, $fail)
    {
        if (empty($value)) {
            return;
        }

        $threadIds = array_map('trim', explode(',', $value));
        
        foreach ($threadIds as $id) {
            if (!is_numeric($id)) {
                $fail("Thread ID '{$id}' is not valid.");
                return;
            }

            $review = Review::find($id);
            
            if (!$review) {
                $fail("Review with ID '{$id}' does not exist.");
                return;
            }

            if ($review->user_id !== auth()->id()) {
                $fail("Review with ID '{$id}' does not belong to you.");
                return;
            }
        }
    }
}
