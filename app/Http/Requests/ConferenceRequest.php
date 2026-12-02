<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConferenceRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'date' => ['required', 'date'],
            'address' => ['required', 'string', 'max:255'],
            'participants_count' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => __('conferences.fields.title'),
            'description' => __('conferences.fields.description'),
            'date' => __('conferences.fields.date'),
            'address' => __('conferences.fields.address'),
            'participants_count' => __('conferences.fields.participants_count'),
        ];
    }
}
