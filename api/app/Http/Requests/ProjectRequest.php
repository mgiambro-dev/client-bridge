<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'client_id' => 'required|exists:users,id',
        ];

        // Skip client ID validation if onboarding
        if (!$this->boolean('onboarding')) {
            $rules['freelancer_id'] = 'required|exists:users,id';
        }

        return $rules;
    }
}
