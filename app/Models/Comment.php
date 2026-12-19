<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = ['mobile_id', 'user_id', 'name', 'email', 'body', 'rating', 'status', 'likes', 'parent_id'];

    protected function casts(): array
    {
        return ['rating' => 'decimal:1', 'likes' => 'integer'];
    }

    public function mobile(): BelongsTo
    {
        return $this->belongsTo(Mobile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
