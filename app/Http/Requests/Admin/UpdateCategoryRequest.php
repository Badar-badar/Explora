<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('name')) $this->merge(['slug' => Str::slug($this->input('name'))]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $category = $this->route('category');
        return ['name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category)], 'slug' => ['required', 'string', 'max:120', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($category)], 'icon' => ['nullable', 'string', 'max:100'], 'is_active' => ['sometimes', 'boolean']];
    }
}
