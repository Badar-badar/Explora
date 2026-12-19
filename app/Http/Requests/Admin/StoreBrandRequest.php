<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreBrandRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('name')) $this->merge(['slug' => Str::slug($this->input('name'))]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', 'unique:brands,name'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', 'unique:brands,slug'],
            'country' => ['nullable', 'string', 'max:120'],
            'founded_year' => ['nullable', 'integer', 'min:1000', 'max:' . now()->year],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
