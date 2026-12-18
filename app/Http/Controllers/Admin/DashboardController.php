<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUmkm = Umkm::count();
        $publishedCount = Umkm::where('is_published', true)->count();
        $draftCount = Umkm::where('is_published', false)->count();
        $withMenuCount = Umkm::whereNotNull('menu_url')->where('menu_url', '!=', '')->count();

        $recentUmkms = Umkm::with('category')
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUmkm',
            'publishedCount',
            'draftCount',
            'withMenuCount',
            'recentUmkms'
        ));
    }
}
