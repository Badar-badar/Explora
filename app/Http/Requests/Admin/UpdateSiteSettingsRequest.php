<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use App\Repositories\SiteSettingRepository;

class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $rules = [
            'site_name' => ['required', 'string', 'max:80'],
            'contact_email' => ['required', 'email', 'max:255'],
            'enable_ai' => ['required', 'boolean'],
            'show_upcoming' => ['required', 'boolean'],
            'popular_searches' => ['nullable', 'array', 'max:8'],
            'popular_searches.*' => ['nullable', 'string', 'max:120'],
            'testimonials' => ['nullable', 'array', 'max:6'],
            'testimonials.*.name' => ['nullable', 'string', 'max:80'],
            'testimonials.*.role' => ['nullable', 'string', 'max:80'],
            'testimonials.*.quote' => ['nullable', 'string', 'max:500'],
            'testimonials.*.avatar' => ['nullable', 'url', 'max:500'],
            'price_ranges' => ['required', 'array:under-30000,under-50000,under-100000,premium,best-value'],
            'price_ranges.*' => ['required', 'array:label,description,min,max'],
            'price_ranges.*.label' => ['required', 'string', 'max:80'],
            'price_ranges.*.description' => ['required', 'string', 'max:200'],
            'price_ranges.*.min' => ['nullable', 'integer', 'min:0'],
            'price_ranges.*.max' => ['nullable', 'integer', 'min:1'],
            'social_links' => ['nullable', 'array', 'max:6'],
            'social_links.*.label' => ['nullable', 'string', 'max:40'],
            'social_links.*.url' => ['nullable', 'url', 'max:500'],
            'social_links.*.icon' => ['nullable', Rule::in(['bi-twitter-x', 'bi-instagram', 'bi-facebook', 'bi-youtube', 'bi-linkedin', 'bi-github'])],
        ];

        foreach (array_keys(SiteSettingRepository::homepageCopyDefaults()) as $key) {
            $rules["homepage_copy.{$key}"] = ['required', 'string', 'max:220'];
        }

        $rules['homepage_copy'] = ['required', 'array:'.implode(',', array_keys(SiteSettingRepository::homepageCopyDefaults()))];

        return $rules;
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $ranges = $this->input('price_ranges', []);
            if (! is_array($ranges)) {
                return;
            }

            foreach ($ranges as $key => $range) {
                if (! is_array($range)) {
                    continue;
                }
                $min = $range['min'] ?? null;
                $max = $range['max'] ?? null;

                if (($min === null || $min === '') && ($max === null || $max === '')) {
                    $validator->errors()->add("price_ranges.{$key}.max", 'Enter a minimum or maximum price.');
                } elseif ($min !== null && $min !== '' && $max !== null && $max !== '' && (float) $min >= (float) $max) {
                    $validator->errors()->add("price_ranges.{$key}.max", 'Maximum price must be greater than the minimum price.');
                }
            }
        }];
    }
}
