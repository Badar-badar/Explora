<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiPrompt extends Model
{
    protected $fillable = ['text', 'slug', 'category', 'uses', 'is_active'];

    protected function casts(): array
    {
        return ['uses' => 'integer', 'is_active' => 'boolean'];
    }
}
