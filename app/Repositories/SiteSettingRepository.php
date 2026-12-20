<?php

namespace App\Repositories;

use App\Models\SiteSetting;

class SiteSettingRepository
{
    private const DEFAULT_PRICE_RANGES = [
        'under-30000' => ['label' => 'Mobiles Under 30,000', 'description' => 'Great picks for tight budgets.', 'min' => null, 'max' => 30000],
        'under-50000' => ['label' => 'Mobiles Under 50,000', 'description' => 'Solid mid-range devices.', 'min' => null, 'max' => 50000],
        'under-100000' => ['label' => 'Mobiles Under 100,000', 'description' => 'Premium features without top-tier pricing.', 'min' => null, 'max' => 100000],
        'premium' => ['label' => 'Premium Mobiles', 'description' => 'Flagship experience, no compromises.', 'min' => 100000, 'max' => null],
        'best-value' => ['label' => 'Best Value Mobiles', 'description' => 'Balanced performance and price.', 'min' => 30000, 'max' => 80000],
    ];

    private const DEFAULTS = [
        'site_name' => 'Explora',
        'contact_email' => 'hello@explora.test',
        'enable_ai' => true,
        'show_upcoming' => true,
        'popular_searches' => [],
        'testimonials' => [],
        'price_ranges' => self::DEFAULT_PRICE_RANGES,
        'homepage_copy' => [
            'hero_title' => 'Discover the phone built for the way you live.',
            'hero_description' => 'Filter with precision, compare side-by-side, and let AI recommend your perfect match in seconds.',
            'stats_catalog_label' => 'Mobiles catalogued', 'stats_brands_label' => 'Top brands', 'stats_ai_label' => 'AI prompts', 'stats_guides_label' => 'Editor guides',
            'use_cases_eyebrow' => 'Browse by use case', 'use_cases_title' => 'What are you looking for?', 'use_cases_description' => 'Shortcut to the phones that match your priorities.',
            'brands_eyebrow' => 'Top manufacturers', 'brands_title' => 'Shop by brand',
            'latest_eyebrow' => 'Just launched', 'latest_title' => 'Latest mobiles', 'latest_description' => 'Freshly announced devices worth watching.',
            'features_compare_title' => 'Compare side-by-side', 'features_compare_description' => 'Pick up to 4 phones and see specs, pros and cons, and an AI verdict.',
            'features_guides_title' => 'Editor guides', 'features_guides_description' => 'Curated buying guides for gaming, camera, budget and more.',
            'features_ai_title' => 'AI recommendations', 'features_ai_description' => 'Chat your requirements and get tailored picks with reasoning.',
            'popular_eyebrow' => 'Trending now', 'popular_title' => 'Popular right now', 'budget_eyebrow' => 'Best value',
            'comparisons_eyebrow' => 'Head to head', 'comparisons_title' => 'Popular comparisons', 'comparisons_description' => 'See how flagship rivals stack up on specs, price, and value.',
            'spotlight_eyebrow' => 'Spotlight', 'spotlight_title' => 'Flagships worth every rupee', 'spotlight_description' => 'Hand-picked devices leading the charts on performance, imaging, and design.',
            'testimonials_eyebrow' => 'Loved by shoppers', 'testimonials_title' => 'What people say', 'testimonials_description' => 'Testimonials managed in site settings.',
            'upcoming_eyebrow' => 'Coming soon', 'upcoming_title' => 'Upcoming mobiles',
            'guides_eyebrow' => 'From the blog', 'guides_title' => 'Latest guides & reviews',
            'cta_title' => 'Not sure which phone to buy?', 'cta_description' => 'Tell us what matters to you and find a phone that fits.',
        ],
        'social_links' => [],
    ];

    public static function homepageCopyDefaults(): array
    {
        return self::DEFAULTS['homepage_copy'];
    }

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

        $priceRanges = [];
        foreach (array_keys(self::DEFAULT_PRICE_RANGES) as $key) {
            $range = $data['price_ranges'][$key] ?? self::DEFAULT_PRICE_RANGES[$key];
            $priceRanges[$key] = [
                'label' => trim($range['label']),
                'description' => trim($range['description']),
                'min' => ($range['min'] ?? null) === '' || ($range['min'] ?? null) === null ? null : (int) $range['min'],
                'max' => ($range['max'] ?? null) === '' || ($range['max'] ?? null) === null ? null : (int) $range['max'],
            ];
        }
        SiteSetting::updateOrCreate(['key' => 'price_ranges'], ['value' => $priceRanges, 'type' => 'json']);

        $homepageCopy = array_replace(self::DEFAULTS['homepage_copy'], $data['homepage_copy'] ?? []);
        SiteSetting::updateOrCreate(['key' => 'homepage_copy'], ['value' => $homepageCopy, 'type' => 'json']);

        $socialLinks = collect($data['social_links'] ?? [])
            ->map(fn ($link) => array_map(fn ($value) => trim((string) $value), $link))
            ->filter(fn ($link) => ($link['label'] ?? '') !== '' && ($link['url'] ?? '') !== '' && ($link['icon'] ?? '') !== '')
            ->values()->all();
        SiteSetting::updateOrCreate(['key' => 'social_links'], ['value' => $socialLinks, 'type' => 'json']);
    }
}
