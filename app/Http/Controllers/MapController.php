<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $focusSlug = trim((string) $request->query('fokus', ''));

        return view('map.index', compact('categories', 'focusSlug'));
    }

    public function data(Request $request): JsonResponse
    {
        $categorySlug = trim((string) $request->query('kategori', ''));

        $markers = Umkm::published()
            ->with('category')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->get()
            ->map(fn (Umkm $umkm) => [
                'id' => $umkm->id,
                'name' => $umkm->name,
                'slug' => $umkm->slug,
                'category' => $umkm->category->name,
                'category_slug' => $umkm->category->slug,
                'latitude' => $umkm->latitude,
                'longitude' => $umkm->longitude,
                'address' => $umkm->address,
                'url' => route('umkm.show', $umkm->slug),
            ]);

        return response()->json($markers);
    }
}
