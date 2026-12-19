<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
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
        ];
    }
}
