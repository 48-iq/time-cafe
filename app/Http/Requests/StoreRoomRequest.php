<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price_per_hour' => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:10240'],
            'required_options' => ['nullable', 'array'],
            'required_options.*' => ['integer', 'exists:options,id'],
            'additional_options' => ['nullable', 'array'],
            'additional_options.*' => ['integer', 'exists:options,id'],
        ];
    }
}
