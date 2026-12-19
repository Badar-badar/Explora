<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Specification extends Model
{
    protected $fillable = ['group', 'key', 'slug', 'type', 'unit', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function mobiles(): BelongsToMany
    {
        return $this->belongsToMany(Mobile::class, 'mobile_specification')
            ->withPivot('value')->withTimestamps();
    }
}
