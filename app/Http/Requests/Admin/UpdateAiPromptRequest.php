<?php

namespace App\Http\Requests\Admin;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateAiPromptRequest extends StoreAiPromptRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('text')) $this->merge(['slug' => Str::slug($this->input('text'))]);
    }

    public function rules(): array
    {
        $prompt = $this->route('aiPrompt');
        return [
            'text' => ['required', 'string', 'max:60'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:150', Rule::unique('ai_prompts', 'slug')->ignore($prompt)],
            'category' => ['required', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
