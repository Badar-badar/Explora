<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository
{
    public function allForAdmin()
    {
        return Category::withCount('mobiles')->orderBy('name')->get();
    }

    public function activeForPublic()
    {
        return Category::where('is_active', true)->orderBy('name')->get();
    }

    public function footerLinks(int $limit = 6)
    {
        return Category::where('is_active', true)->orderBy('name')->limit($limit)->get(['name', 'slug']);
    }

    public function activeForSelection()
    {
        return Category::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug', 'icon']);
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->refresh();
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }
}
