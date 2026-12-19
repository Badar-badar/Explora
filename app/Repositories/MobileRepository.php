<?php

namespace App\Repositories;

use App\Models\Mobile;
use Illuminate\Support\Facades\DB;

class MobileRepository
{
    public function allForAdmin()
    {
        return Mobile::with('brand')->orderByDesc('created_at')->get();
    }

    public function catalog(array $filters = [])
    {
        $query = Mobile::with(['brand', 'tags', 'images', 'specifications', 'comments.user'])->where('is_published', true);
        if (!empty($filters['search'])) $query->where(fn ($q) => $q->where('model', 'like', '%' . $filters['search'] . '%')->orWhere('processor', 'like', '%' . $filters['search'] . '%')->orWhereHas('brand', fn ($b) => $b->where('name', 'like', '%' . $filters['search'] . '%'))->orWhereHas('tags', fn ($tag) => $tag->where('name', 'like', '%' . $filters['search'] . '%')));
        if (!empty($filters['brand'])) $query->whereHas('brand', fn ($q) => $q->whereIn('name', (array) $filters['brand']));
        foreach (['ram' => 'ram_gb', 'storage' => 'storage_gb', 'network' => 'network', 'status' => 'status', 'refresh' => 'refresh_rate_hz'] as $key => $column) {
            if (!empty($filters[$key])) $query->whereIn($column, (array) $filters[$key]);
        }
        if (!empty($filters['category'])) $query->whereHas('tags', fn ($q) => $q->whereIn('slug', (array) $filters['category'])->orWhereIn('name', (array) $filters['category']));
        if (!empty($filters['rating'])) $query->where('rating', '>=', max((array) $filters['rating']));
        if (isset($filters['price'])) $query->where('price', '<=', $filters['price']);
        $sorts = ['price_asc' => ['price', 'asc'], 'price_desc' => ['price', 'desc'], 'popularity' => ['popularity', 'desc'], 'rating' => ['rating', 'desc']];
        [$column, $direction] = $sorts[$filters['sort'] ?? ''] ?? ['created_at', 'desc'];
        return $query->orderBy($column, $direction)->get()->map(fn (Mobile $mobile) => $this->legacy($mobile));
    }

    public function findPublished(string $slug): ?array
    {
        $mobile = Mobile::with(['brand', 'tags', 'images', 'specifications', 'comments.user'])->where('slug', $slug)->where('is_published', true)->first();
        return $mobile ? $this->legacy($mobile) : null;
    }

    public function findPublishedModel(string $slug): ?Mobile
    {
        return Mobile::where('slug', $slug)->where('is_published', true)->first();
    }

    public function findBySlug(string $slug): ?Mobile { return Mobile::where('slug', $slug)->first(); }

    public function save(array $data, ?Mobile $mobile = null): Mobile
    {
        $categoryIds = $data['category_ids'] ?? [];
        $galleryUrls = preg_split('/[\r\n,]+/', $data['gallery_urls'] ?? '', -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $specificationValues = $data['specifications'] ?? [];
        $data['colors'] = isset($data['colors']) ? array_values(array_filter(array_map('trim', explode(',', $data['colors'])))) : [];
        foreach (['pros', 'cons'] as $list) $data[$list] = isset($data[$list]) ? array_values(array_filter(array_map('trim', preg_split('/[\r\n]+/', $data[$list])))) : [];
        unset($data['category_ids'], $data['gallery_urls'], $data['specifications']);
        return DB::transaction(function () use ($data, $categoryIds, $galleryUrls, $specificationValues, $mobile) {
            $mobile ??= new Mobile();
            $mobile->fill($data);
            if ($galleryUrls !== []) $mobile->image = array_shift($galleryUrls);
            $mobile->save();
            $mobile->tags()->sync($categoryIds);
            $mobile->images()->delete();
            $images = array_values(array_unique(array_filter(array_merge([$mobile->image], $galleryUrls))));
            foreach ($images as $position => $path) $mobile->images()->create(['path' => trim($path), 'sort_order' => $position, 'is_primary' => $position === 0]);
            $sync = [];
            foreach ($specificationValues as $id => $value) if (trim((string) $value) !== '') $sync[$id] = ['value' => trim($value)];
            $mobile->specifications()->sync($sync);
            return $mobile;
        });
    }

    public function delete(Mobile $mobile): void { $mobile->delete(); }

    public function specificationsFor(Mobile $mobile): array
    {
        return $mobile->specifications->mapWithKeys(fn ($spec) => [$spec->id => $spec->pivot->value])->all();
    }

    public function legacy(Mobile $mobile): array
    {
        $data = $mobile->toArray();
        $data['brand'] = $mobile->brand->name;
        $data['oldPrice'] = $mobile->old_price;
        $data['old'] = $mobile->old_price;
        $data['ram'] = $mobile->ram_gb;
        $data['storage'] = $mobile->storage_gb;
        $data['battery'] = $mobile->battery_mah;
        $data['refreshRate'] = $mobile->refresh_rate_hz;
        $data['rearCamera'] = $mobile->rear_camera;
        $data['camera'] = $mobile->rear_camera;
        $data['frontCamera'] = $mobile->front_camera;
        $data['displaySize'] = (float) $mobile->display_size;
        $data['display'] = (string) $mobile->display_size;
        $data['displayType'] = $mobile->display_type;
        $data['os'] = $mobile->operating_system;
        $data['simType'] = $mobile->sim_type;
        $data['releaseDate'] = $mobile->release_date?->format('Y-m-d') ?? 'TBA';
        $data['expectedLaunch'] = $mobile->release_date?->format('M Y') ?? 'TBA';
        $data['charging'] = $mobile->charging_w ?? 0;
        $data['weight'] = $mobile->weight_g ?? 0;
        $data['colors'] = $mobile->colors ?? [];
        $data['pros'] = $mobile->pros ?? [];
        $data['cons'] = $mobile->cons ?? [];
        $data['tags'] = $mobile->tags->pluck('name')->all();
        $data['gallery'] = $mobile->images->pluck('path')->prepend($mobile->image)->filter()->values()->all() ?: [$mobile->image];
        $data['specs'] = [];
        $data['aiSummary'] = $mobile->ai_summary ?? '';
        $data['specs'] = $mobile->specifications->mapWithKeys(fn ($spec) => [$spec->key => $spec->pivot->value])->all();
        $data['reviews'] = $mobile->comments->where('status', 'Active')->map(fn ($comment) => [
            'name' => $comment->name ?: $comment->user?->name ?: 'Guest', 'rating' => (float) $comment->rating,
            'text' => $comment->body, 'date' => $comment->created_at?->format('Y-m-d'),
        ])->values()->all();
        return $data;
    }
}
