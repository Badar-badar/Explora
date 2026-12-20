<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\AdminDashboardRepository;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly AdminDashboardRepository $dashboard) {}

    public function index(): View
    {
        return view('admin.admin', ['title' => 'Admin Dashboard'] + $this->dashboard->summary());
    }
}
