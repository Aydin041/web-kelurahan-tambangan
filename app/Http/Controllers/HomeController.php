<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Umkm;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $publishedCount = Umkm::published()->count();
        $categoryCount = Category::count();
        $menuCount = Umkm::published()->whereNotNull('menu_url')->where('menu_url', '!=', '')->count();

        $latestUmkms = Umkm::published()
            ->with(['category', 'coverPhoto'])
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('home.index', compact(
            'publishedCount',
            'categoryCount',
            'menuCount',
            'latestUmkms',
            'categories'
        ));
    }
}
