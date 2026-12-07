<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class LoginUserRequest extends FormRequest
{
    // Determine if users role is able to make request

    public function authorize(): bool
    {
        return true;
    }

    // Get validation rules that apply to the request
    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string
     */

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:8']
        ];
    }

}
