<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'guest_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'suite_id' => ['nullable', 'exists:suites,id'],
            'arrival_date' => ['required', 'date', 'after_or_equal:today'],
            'nights' => ['required', 'integer', 'min:1'],
            'dates_flexible' => ['boolean'],
            'notes' => ['nullable', 'string'],
        ];
    }
}