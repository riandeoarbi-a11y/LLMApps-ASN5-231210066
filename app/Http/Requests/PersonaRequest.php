<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi persona AI (ASN 5 - Soal 2 no. 4).
 * Request JSON yang gagal validasi otomatis dibalas HTTP 422.
 */
class PersonaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_default' => $this->boolean('is_default'),
            'default_model' => $this->filled('default_model') ? $this->input('default_model') : null,
            'max_tokens' => $this->filled('max_tokens') ? $this->input('max_tokens') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'system_prompt' => ['required', 'string', 'max:5000'],
            'default_model' => ['nullable', 'string', 'max:100'],
            'temperature' => ['required', 'numeric', 'between:0,2'],
            'top_p' => ['required', 'numeric', 'between:0,1'],
            'num_ctx' => ['required', 'integer', 'min:512', 'max:32768'],
            'max_tokens' => ['nullable', 'integer', 'min:1'],
            'is_default' => ['boolean'],
        ];
    }
}
