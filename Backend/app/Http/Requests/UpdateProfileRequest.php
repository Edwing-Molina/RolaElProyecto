<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'patient.description' => 'nullable|string',
            'patient.birth' => 'nullable|date',
            'patient.gender' => 'nullable|string',
            'patient.blood_type' => 'nullable|string',
            'patient.emergency_contact_name' => 'nullable|string|max:255',
            'patient.emergency_contact_phone' => 'nullable|string|max:15',
            'patient.nss_number' => 'nullable|string|max:20',
            'doctor.description' => 'nullable|string',
            'doctor.license_number' => 'nullable|string|max:50',
            'doctor.profile_picture_url' => 'nullable|string|max:255',
        ];
    }

}
