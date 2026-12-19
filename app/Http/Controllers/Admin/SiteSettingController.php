<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingsRequest;
use App\Repositories\SiteSettingRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function __construct(private readonly SiteSettingRepository $settings) {}

    public function edit(): View
    {
        return view('admin.settings.index', ['title' => 'Admin Settings', 'settings' => $this->settings->publicValues()]);
    }

    public function update(UpdateSiteSettingsRequest $request): RedirectResponse
    {
        $this->settings->save($request->validated());
        return to_route('admin.settings')->with('status', 'Settings saved.');
    }
}
