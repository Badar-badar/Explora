<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSpecificationRequest;
use App\Http\Requests\Admin\UpdateSpecificationRequest;
use App\Models\Specification;
use App\Repositories\SpecificationRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SpecificationController extends Controller
{
    public function __construct(private readonly SpecificationRepository $specifications) {}

    public function index(): View
    {
        return view('admin.specifications.index', ['title' => 'Manage Specifications', 'specifications' => $this->specifications->allForAdmin()]);
    }

    public function store(StoreSpecificationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= 0;
        $this->specifications->create($data);
        return to_route('admin.specifications')->with('status', 'Specification added.');
    }

    public function edit(string $slug): View
    {
        $specification = $this->specifications->findBySlug($slug);
        return view('admin.specifications.edit', ['title' => 'Edit ' . $specification->key, 'specification' => $specification]);
    }

    public function update(UpdateSpecificationRequest $request, Specification $specification): RedirectResponse
    {
        $this->specifications->update($specification, $request->validated());
        return to_route('admin.specifications')->with('status', 'Specification updated.');
    }

    public function destroy(Specification $specification): RedirectResponse
    {
        $this->specifications->delete($specification);
        return to_route('admin.specifications')->with('status', 'Specification deleted.');
    }
}
