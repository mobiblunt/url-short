<?php



namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShortenUrlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules
     * 
     * Single Responsibility: Request validation separated from controller
     */
    public function rules(): array
    {
        return [
            'url' => ['required', 'url', 'max:2048'],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.required' => 'The URL field is required.',
            'url.url' => 'The URL must be a valid URL.',
            'url.max' => 'The URL must not exceed 2048 characters.',
            'expires_in_days.integer' => 'Expiration days must be a number.',
            'expires_in_days.min' => 'Expiration must be at least 1 day.',
            'expires_in_days.max' => 'Expiration cannot exceed 365 days.',
        ];
    }
}