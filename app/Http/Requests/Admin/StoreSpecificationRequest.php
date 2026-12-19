<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreSpecificationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('group') && $this->filled('key')) {
            $this->merge(['slug' => Str::slug($this->input('group') . ' ' . $this->input('key'))]);
        }
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'group' => ['required', 'string', 'max:100'],
            'key' => ['required', 'string', 'max:100', Rule::unique('specifications', 'key')->where(fn ($query) => $query->where('group', $this->input('group')))],
            'slug' => ['required', 'string', 'alpha_dash', 'max:150', 'unique:specifications,slug'],
            'type' => ['required', Rule::in(['Text', 'Number', 'Boolean'])],
            'unit' => ['nullable', 'string', 'max:40'], 'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
