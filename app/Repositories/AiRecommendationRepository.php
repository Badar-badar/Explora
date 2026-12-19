<?php

namespace App\Repositories;

class AiRecommendationRepository
{
    public function __construct(private readonly MobileRepository $mobiles) {}

    public function recommend(string $query): array
    {
        $normalized = mb_strtolower($query);
        preg_match('/(\d{2,7})/', $normalized, $matches);
        $budget = isset($matches[1]) ? (int) $matches[1] : null;
        $catalog = $this->mobiles->catalog();
        $results = $catalog;
        $category = 'general';

        if (preg_match('/gaming|game/', $normalized)) {
            $results = $results->filter(fn ($mobile) => $this->hasTag($mobile, 'Gaming') || $mobile['refreshRate'] >= 120);
            $category = 'gaming';
        } elseif (preg_match('/camera|photo/', $normalized)) {
            $results = $results->filter(fn ($mobile) => $this->hasTag($mobile, 'Camera') || (int) $mobile['rearCamera'] >= 50);
            $category = 'camera';
        } elseif (preg_match('/battery|endurance/', $normalized)) {
            $results = $results->filter(fn ($mobile) => $mobile['battery'] >= 4500 || $this->hasTag($mobile, 'Battery'));
            $category = 'battery';
        } elseif (preg_match('/student|budget|cheap|affordable/', $normalized)) {
            $results = $results->filter(fn ($mobile) => $mobile['price'] < 60000 || $this->hasTag($mobile, 'Student') || $this->hasTag($mobile, 'Budget'));
            $category = 'budget';
        } elseif (preg_match('/business|work/', $normalized)) {
            $results = $results->filter(fn ($mobile) => $this->hasTag($mobile, 'Business') || $this->hasTag($mobile, 'Premium'));
            $category = 'business';
        } elseif (preg_match('/iphone|apple/', $normalized)) {
            $results = $results->filter(fn ($mobile) => $mobile['brand'] === 'Apple');
        } elseif (preg_match('/samsung|galaxy/', $normalized)) {
            $results = $results->filter(fn ($mobile) => $mobile['brand'] === 'Samsung');
        }

        if ($budget) {
            $results = $results->filter(fn ($mobile) => $mobile['price'] <= $budget);
        }

        $recommendations = $results
            ->sortByDesc(fn ($mobile) => $mobile['rating'] + ($mobile['popularity'] / 100))
            ->take(3)
            ->values();

        $text = $recommendations->isNotEmpty()
            ? 'Here are my top picks for '.($category === 'general' ? 'your query' : "the best {$category} phones").($budget ? ' under PKR '.number_format($budget) : '').':'
            : "I couldn't find matches. Try broadening your budget or category.";

        return ['text' => $text, 'matches' => $recommendations->all()];
    }

    private function hasTag(array $mobile, string $tag): bool
    {
        return in_array($tag, $mobile['tags'] ?? [], true);
    }
}
