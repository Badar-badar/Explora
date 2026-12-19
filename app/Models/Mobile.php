<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mobile extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id', 'model', 'slug', 'processor', 'gpu', 'operating_system', 'price', 'old_price',
        'currency', 'status', 'rating', 'popularity', 'ram_gb', 'storage_gb', 'battery_mah',
        'refresh_rate_hz', 'rear_camera', 'front_camera', 'display_size', 'display_type', 'resolution', 'charging_w',
        'network', 'build', 'weight_g', 'colors', 'release_date', 'sim_type', 'warranty', 'description',
        'ai_summary', 'image', 'is_published', 'pros', 'cons',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer', 'old_price' => 'integer', 'rating' => 'decimal:1',
            'popularity' => 'integer', 'ram_gb' => 'integer', 'storage_gb' => 'integer',
            'battery_mah' => 'integer', 'refresh_rate_hz' => 'integer', 'display_size' => 'decimal:1',
            'weight_g' => 'integer', 'charging_w' => 'integer', 'colors' => 'array', 'pros' => 'array', 'cons' => 'array', 'release_date' => 'date', 'is_published' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(MobileImage::class)->orderBy('sort_order');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_mobile');
    }

    public function specifications(): BelongsToMany
    {
        return $this->belongsToMany(Specification::class, 'mobile_specification')
            ->withPivot('value')->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
