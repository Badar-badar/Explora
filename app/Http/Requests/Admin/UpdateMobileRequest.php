<?php

namespace App\Http\Requests\Admin;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateMobileRequest extends StoreMobileRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('model')) {
            $brand = \App\Models\Brand::find($this->input('brand_id'));
            $this->merge(['slug' => Str::slug(($brand?->name ?? '') . ' ' . $this->input('model'))]);
        }
    }
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['image_upload'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
        $mobile = $this->route('mobile');
        $rules['slug'] = ['required', 'alpha_dash', 'max:180', Rule::unique('mobiles', 'slug')->ignore($mobile)];
        return $rules;
    }
}
