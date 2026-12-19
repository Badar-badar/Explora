<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreCategoryRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('name')) $this->merge(['slug' => Str::slug($this->input('name'))]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:100', 'unique:categories,name'], 'slug' => ['required', 'string', 'max:120', 'alpha_dash', 'unique:categories,slug'], 'icon' => ['nullable', 'string', 'max:100']];
    }
}
