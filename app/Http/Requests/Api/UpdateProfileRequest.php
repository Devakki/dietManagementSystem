<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'mobile_number' => ['sometimes', 'string', 'max:255'],
            'weight' => ['sometimes', 'numeric', 'min:0', 'max:500'],
            'height' => ['sometimes', 'numeric', 'min:0', 'max:300'],
        ];
    }
}
