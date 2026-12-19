<?php

namespace App\Repositories;

use App\Models\Specification;

class SpecificationRepository
{
    public function all()
    {
        return Specification::orderBy('sort_order')->orderBy('group')->orderBy('key')->get();
    }

    public function allForMobileEdit()
    {
        return $this->all()->groupBy('group');
    }
}
