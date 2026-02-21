<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_address' => ['required', 'string'],
            'latitude' => ['nullable', 'between:-90,90'],
            'longitude' => ['nullable', 'between:-180,180'],
            'service_type_id' => ['required', Rule::exists('service_types', 'id')],
            'service_team_id' => ['required', Rule::exists('service_teams', 'id')],
            'description' => ['nullable', 'string'],
            'status_id' => ['nullable', Rule::exists('statuses', 'id')],
        ];
    }
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Customer name is required',
            'customer_phone.required' => 'Customer phone is required',
            'customer_email.required' => 'Customer email is required',
            'customer_email.email' => 'Please enter a valid email address',
            'customer_address.required' => 'Customer address is required',
            'service_type_id.required' => 'Please select a service type',
            'service_type_id.exists' => 'Selected service type is invalid',
            'service_team_id.required' => 'Please select a service team',
            'service_team_id.exists' => 'Selected service team is invalid',
            'latitude.between' => 'Latitude must be between -90 and 90',
            'longitude.between' => 'Longitude must be between -180 and 180',
        ];
    }
}
