<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use App\Models\Brand;
use App\Repositories\BrandRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function __construct(private readonly BrandRepository $brands) {}

    public function index(): View
    {
        return view('admin.brands.index', ['title' => 'Manage Brands', 'brands' => $this->brands->allForAdmin()]);
    }

    public function store(StoreBrandRequest $request): RedirectResponse
    {
        $this->brands->create($request->validated(), $request->file('image'));
        return to_route('admin.brands')->with('status', 'Brand created.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.edit', ['title' => 'Edit ' . $brand->name, 'brand' => $brand]);
    }

    public function update(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        $this->brands->update($brand, $request->validated(), $request->file('image'));
        return to_route('admin.brands')->with('status', 'Brand updated.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if (!$this->brands->delete($brand)) return back()->withErrors(['brand' => 'Move or delete this brand\'s mobiles before deleting it.']);
        return to_route('admin.brands')->with('status', 'Brand deleted.');
    }
}
