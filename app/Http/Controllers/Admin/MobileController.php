<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMobileRequest;
use App\Http\Requests\Admin\UpdateMobileRequest;
use App\Models\Mobile;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\MobileRepository;
use App\Repositories\SpecificationRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MobileController extends Controller
{
    public function __construct(
        private readonly MobileRepository $mobiles,
        private readonly BrandRepository $brands,
        private readonly CategoryRepository $categories,
        private readonly SpecificationRepository $specifications,
    ) {}

    public function index(): View
    {
        return view('admin.mobiles.index', ['title' => 'Manage Mobiles', 'mobiles' => $this->mobiles->allForAdmin()]);
    }

    public function create(): View
    {
        return view('admin.mobiles.create', ['title' => 'Add Mobile', 'brands' => $this->brands->allForSelection(), 'categories' => $this->categories->activeForSelection(), 'specifications' => $this->specifications->allForMobileEdit()]);
    }

    public function store(StoreMobileRequest $request): RedirectResponse
    {
        $this->mobiles->save($request->validated());
        return to_route('admin.mobiles')->with('status', 'Mobile created.');
    }

    public function edit(Mobile $mobile): View
    {
        return view('admin.mobiles.edit', ['title' => 'Edit ' . $mobile->model, 'mobile' => $mobile->load(['tags', 'images', 'specifications']), 'brands' => $this->brands->allForSelection(), 'categories' => $this->categories->activeForSelection(), 'specifications' => $this->specifications->allForMobileEdit()]);
    }

    public function update(UpdateMobileRequest $request, Mobile $mobile): RedirectResponse
    {
        $this->mobiles->save($request->validated(), $mobile);
        return to_route('admin.mobiles')->with('status', 'Mobile updated.');
    }

    public function destroy(Mobile $mobile): RedirectResponse
    {
        $this->mobiles->delete($mobile);
        return to_route('admin.mobiles')->with('status', 'Mobile deleted.');
    }
}
