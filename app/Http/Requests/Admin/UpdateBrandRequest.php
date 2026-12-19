<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateBrandRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('name')) $this->merge(['slug' => Str::slug($this->input('name'))]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $brand = $this->route('brand');
        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('brands', 'name')->ignore($brand)],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('brands', 'slug')->ignore($brand)],
            'country' => ['nullable', 'string', 'max:120'],
            'founded_year' => ['nullable', 'integer', 'min:1000', 'max:' . now()->year],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
