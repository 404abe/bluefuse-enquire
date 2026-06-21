<?php

namespace App\Http\Requests;

use App\Models\Enquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:50'],
            'service'   => ['required', Rule::in(Enquiry::SERVICES)],
            'message'   => ['required', 'string', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'service.in'  => 'Please select a valid service.',
            'message.min' => 'Please provide a little more detail (at least 10 characters).',
        ];
    }
}
