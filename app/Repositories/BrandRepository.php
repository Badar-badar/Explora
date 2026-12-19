<?php

namespace App\Repositories;

use App\Models\Brand;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BrandRepository
{
    public function allForAdmin()
    {
        return Brand::withCount('mobiles')->withAvg('mobiles', 'rating')->orderBy('name')->get();
    }

    public function activeForPublic()
    {
        return Brand::where('is_active', true)
            ->withCount(['mobiles' => fn ($query) => $query->where('is_published', true)])
            ->with(['mobiles' => fn ($query) => $query->where('is_published', true)->latest()->limit(1)])
            ->orderBy('name')->get();
    }

    public function activeNames()
    {
        return Brand::where('is_active', true)->orderBy('name')->pluck('name');
    }

    public function navigationLinks(int $limit = 8)
    {
        return Brand::where('is_active', true)->orderBy('name')->limit($limit)->get(['name', 'slug']);
    }

    public function footerLinks(int $limit = 5)
    {
        return $this->navigationLinks($limit);
    }

    public function allForSelection()
    {
        return Brand::orderBy('name')->get(['id', 'name']);
    }

    public function findPublic(string $slug): Brand
    {
        return Brand::where('slug', $slug)->where('is_active', true)
            ->with(['mobiles' => fn ($query) => $query->where('is_published', true)->latest()])
            ->firstOrFail();
    }

    public function create(array $data, ?UploadedFile $image = null): Brand
    {
        if ($image) $data['image'] = $image->store('brands', 'public');
        return Brand::create($data);
    }

    public function update(Brand $brand, array $data, ?UploadedFile $image = null): Brand
    {
        if ($image) {
            $this->deleteImage($brand->image);
            $data['image'] = $image->store('brands', 'public');
        }
        $brand->update($data);
        return $brand->refresh();
    }

    public function delete(Brand $brand): bool
    {
        if ($brand->mobiles()->exists()) return false;
        $this->deleteImage($brand->image);
        $brand->delete();
        return true;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && !str_starts_with($path, 'http')) Storage::disk('public')->delete($path);
    }
}
