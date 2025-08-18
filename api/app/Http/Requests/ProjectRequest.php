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
        $user = $this->user(); // currently authenticated user

        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'client_id' => 'required|exists:users,id',
            'freelancer_id' => $user->role === 'client'
                ? 'nullable|exists:users,id'
                : 'required|exists:users,id',
        ];
    }
}
