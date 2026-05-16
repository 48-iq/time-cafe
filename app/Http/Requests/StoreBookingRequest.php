<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'starts_at' => ['required', 'date', 'after:now', function (string $attr, mixed $value, \Closure $fail): void {
                $dt = \Carbon\Carbon::parse($value);
                if ($dt->minute !== 0 || $dt->second !== 0) {
                    $fail('Бронирование возможно только с начала часа.');
                }
            }],
            'ends_at' => ['required', 'date', 'after:starts_at', function (string $attr, mixed $value, \Closure $fail): void {
                $start = \Carbon\Carbon::parse($this->input('starts_at'));
                $end = \Carbon\Carbon::parse($value);
                $diffHours = $start->diffInHours($end);
                if ($diffHours < 1 || $diffHours > 24) {
                    $fail('Длительность бронирования должна быть от 1 до 24 часов.');
                }
                if ($end->minute !== 0 || $end->second !== 0) {
                    $fail('Окончание бронирования должно быть в начале часа.');
                }
            }],
            'people_count' => ['required', 'integer', 'min:1'],
            'option_ids' => ['nullable', 'array'],
            'option_ids.*' => ['integer', 'exists:options,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
