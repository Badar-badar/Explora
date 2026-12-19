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
    }
}
