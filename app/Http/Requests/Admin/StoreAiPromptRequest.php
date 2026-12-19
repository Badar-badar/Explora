<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreAiPromptRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('text')) $this->merge(['slug' => Str::slug($this->input('text'))]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'max:60'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:150', 'unique:ai_prompts,slug'],
            'category' => ['required', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
