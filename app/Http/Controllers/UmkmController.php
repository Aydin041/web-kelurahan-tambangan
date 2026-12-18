<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Umkm;
use App\Services\QrService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));

        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        $umkms = Umkm::published()
            ->with(['category', 'coverPhoto'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('umkm.index', compact('umkms', 'categories', 'search', 'categorySlug'));
    }

    public function show(string $slug, QrService $qrService): View
    {
        $umkm = Umkm::published()
            ->with(['category', 'photos'])
            ->where('slug', $slug)
            ->firstOrFail();

        $qrSvg = $umkm->menu_url ? $qrService->generateSvg($umkm->menu_url, 220) : null;

        $relatedUmkms = Umkm::published()
            ->with(['category', 'coverPhoto'])
            ->where('category_id', $umkm->category_id)
            ->where('id', '!=', $umkm->id)
            ->latest()
            ->take(3)
            ->get();

        return view('umkm.show', compact('umkm', 'qrSvg', 'relatedUmkms'));
    }
}
