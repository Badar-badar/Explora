<?php

namespace App\Http\Requests\Admin;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateSpecificationRequest extends StoreSpecificationRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('group') && $this->filled('key')) {
            $this->merge(['slug' => Str::slug($this->input('group') . ' ' . $this->input('key'))]);
        }
    }

    public function rules(): array
    {
        $specification = $this->route('specification');
        return [
            'group' => ['required', 'string', 'max:100'],
            'key' => ['required', 'string', 'max:100', Rule::unique('specifications', 'key')->where(fn ($query) => $query->where('group', $this->input('group')))->ignore($specification)],
            'slug' => ['required', 'string', 'alpha_dash', 'max:150', Rule::unique('specifications', 'slug')->ignore($specification)],
            'type' => ['required', Rule::in(['Text', 'Number', 'Boolean'])],
            'unit' => ['nullable', 'string', 'max:40'], 'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
