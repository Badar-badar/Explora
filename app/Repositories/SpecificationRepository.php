<?php

namespace App\Repositories;

use App\Models\Specification;

class SpecificationRepository
{
    public function allForAdmin()
    {
        return Specification::withCount('mobiles')->orderBy('sort_order')->orderBy('group')->orderBy('key')->get();
    }

    public function all()
    {
        return Specification::orderBy('sort_order')->orderBy('group')->orderBy('key')->get();
    }

    public function allForMobileEdit()
    {
        return $this->all()->groupBy('group');
    }

    public function findBySlug(string $slug): Specification
    {
        return Specification::where('slug', $slug)->firstOrFail();
    }

    public function create(array $data): Specification
    {
        return Specification::create($data);
    }

    public function update(Specification $specification, array $data): Specification
    {
        $specification->update($data);
        return $specification->refresh();
    }

    public function delete(Specification $specification): void
    {
        $specification->delete();
    }
}
