<?php

namespace App\Repositories;

use App\Models\AiPrompt;

class AiPromptRepository
{
    public function allForAdmin()
    {
        return AiPrompt::orderBy('category')->orderBy('text')->get();
    }

    public function activePrompts()
    {
        return AiPrompt::where('is_active', true)->orderBy('category')->orderBy('text')->get();
    }

    public function findBySlug(string $slug): AiPrompt
    {
        return AiPrompt::where('slug', $slug)->firstOrFail();
    }

    public function create(array $data): AiPrompt
    {
        $data['uses'] = 0;
        $data['is_active'] = $data['is_active'] ?? true;
        return AiPrompt::create($data);
    }

    public function update(AiPrompt $prompt, array $data): AiPrompt
    {
        $data['is_active'] = $data['is_active'] ?? false;
        $prompt->update($data);
        return $prompt->refresh();
    }

    public function recordUse(AiPrompt $prompt): void
    {
        if ($prompt->is_active) $prompt->increment('uses');
    }

    public function delete(AiPrompt $prompt): void
    {
        $prompt->delete();
    }
}
