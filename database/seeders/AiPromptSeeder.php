<?php

namespace Database\Seeders;

use App\Models\AiPrompt;
use Illuminate\Database\Seeder;

class AiPromptSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Sample AI prompts cannot be seeded in production.');
        }

        foreach (\App\Support\MockData::prompts() as $prompt) {
            AiPrompt::firstOrCreate(['slug' => $prompt['slug']], [
                'text' => $prompt['text'], 'category' => $prompt['category'], 'uses' => $prompt['uses'], 'is_active' => true,
            ]);
        }
    }
}
