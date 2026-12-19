<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileImage extends Model
{
    protected $fillable = ['mobile_id', 'path', 'alt_text', 'sort_order', 'is_primary'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer', 'is_primary' => 'boolean'];
    }

    public function mobile(): BelongsTo
    {
        return $this->belongsTo(Mobile::class);
    }
}
