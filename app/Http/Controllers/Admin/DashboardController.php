<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Organization_Reviews;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'articleCount' => Article::count(),
            'reviewCount' => Organization_Reviews::count(),
            'pendingReviewCount' => Organization_Reviews::where('status', 0)->count(),
        ]);
    }
}
