<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[\pL\s\'-]+$/u'],
            'email' => ['prohibited'],
            'phone' => ['required', 'string', 'regex:/^\+\d{1,3}\d{7,12}$/'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => 'full name',
            'phone' => 'phone number',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'The :attribute may only contain letters, spaces, apostrophes, and hyphens.',
            'email.prohibited' => 'Email address cannot be changed from this page.',
            'phone.regex' => 'The :attribute must include a country code (e.g. +91) followed by 7-12 digits.',
        ];
    }
}
