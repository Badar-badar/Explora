<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;
use App\Models\Specification;

class StoreMobileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('model')) {
            $brand = \App\Models\Brand::find($this->input('brand_id'));
            $this->merge(['slug' => Str::slug(($brand?->name ?? '') . ' ' . $this->input('model'))]);
        }
    }
    public function authorize(): bool { return true; }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $ids = array_map('intval', array_keys($this->input('specifications', [])));
            if ($ids && Specification::whereIn('id', $ids)->count() !== count(array_unique($ids))) {
                $validator->errors()->add('specifications', 'One or more selected specification fields are invalid.');
            }
        });
    }
    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'exists:brands,id'], 'model' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'alpha_dash', 'max:180', 'unique:mobiles,slug'],
            'processor' => ['nullable', 'string', 'max:150'], 'gpu' => ['nullable', 'string', 'max:150'],
            'operating_system' => ['nullable', 'string', 'max:150'], 'price' => ['required', 'integer', 'min:0'],
            'old_price' => ['nullable', 'integer', 'min:0'], 'status' => ['required', 'in:Latest,Popular,Upcoming,Discontinued'],
            'rating' => ['nullable', 'numeric', 'between:0,5'], 'ram_gb' => ['nullable', 'integer', 'min:1', 'max:1024'],
            'storage_gb' => ['nullable', 'integer', 'min:1', 'max:8192'], 'battery_mah' => ['nullable', 'integer', 'min:1'],
            'refresh_rate_hz' => ['nullable', 'integer', 'min:1'], 'rear_camera' => ['nullable', 'string', 'max:150'],
            'front_camera' => ['nullable', 'string', 'max:150'], 'display_size' => ['nullable', 'numeric', 'between:1,20'],
            'display_type' => ['nullable', 'string', 'max:150'], 'resolution' => ['nullable', 'string', 'max:100'],
            'network' => ['nullable', 'in:2G,3G,4G,5G'], 'build' => ['nullable', 'string', 'max:255'],
            'weight_g' => ['nullable', 'integer', 'min:1'], 'colors' => ['nullable', 'string', 'max:500'],
            'release_date' => ['nullable', 'date'], 'sim_type' => ['nullable', 'string', 'max:100'],
            'warranty' => ['nullable', 'string', 'max:150'], 'description' => ['nullable', 'string'],
            'ai_summary' => ['nullable', 'string'],
            'image_upload' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_uploads' => ['nullable', 'array', 'max:10'],
            'gallery_uploads.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'charging_w' => ['nullable', 'integer', 'min:1', 'max:500'], 'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'], 'is_published' => ['sometimes', 'boolean'],
            'specifications' => ['nullable', 'array'],
            'specifications.*' => ['nullable', 'string', 'max:2000'],
            'pros' => ['nullable', 'string', 'max:4000'], 'cons' => ['nullable', 'string', 'max:4000'],
        ];
    }
}
