<?php

namespace App\Repositories;

use App\Models\SiteSetting;

class SiteSettingRepository
{
    private const DEFAULTS = [
        'site_name' => 'Explora',
        'contact_email' => 'hello@explora.test',
        'enable_ai' => true,
        'show_upcoming' => true,
        'popular_searches' => [],
        'testimonials' => [],
    ];

    public function publicValues(): array
    {
        $values = self::DEFAULTS;
        foreach (SiteSetting::whereIn('key', array_keys(self::DEFAULTS))->get() as $setting) {
            $values[$setting->key] = $setting->value;
        }
        return $values;
    }

    public function save(array $data): void
    {
        foreach (['site_name', 'contact_email'] as $key) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $data[$key], 'type' => 'string']);
        }

        foreach (['enable_ai', 'show_upcoming'] as $key) {
            $value = (bool) ($data[$key] ?? false);
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => 'boolean']);
        }

        $popularSearches = array_values(array_filter(array_map('trim', $data['popular_searches'] ?? [])));
        SiteSetting::updateOrCreate(['key' => 'popular_searches'], ['value' => $popularSearches, 'type' => 'json']);

        $testimonials = collect($data['testimonials'] ?? [])
            ->map(fn ($testimonial) => array_map(fn ($value) => trim((string) $value), $testimonial))
            ->filter(fn ($testimonial) => ($testimonial['name'] ?? '') !== '' && ($testimonial['quote'] ?? '') !== '')
            ->values()->all();
        SiteSetting::updateOrCreate(['key' => 'testimonials'], ['value' => $testimonials, 'type' => 'json']);
    }
}
