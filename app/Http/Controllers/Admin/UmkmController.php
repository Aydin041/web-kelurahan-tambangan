<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUmkmRequest;
use App\Http\Requests\UpdateUmkmRequest;
use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $umkms = Umkm::with(['category', 'coverPhoto'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%");
                });
            })
            ->when($status === 'published', fn ($q) => $q->where('is_published', true))
            ->when($status === 'draft', fn ($q) => $q->where('is_published', false))
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.umkm.index', compact('umkms', 'search', 'status'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.umkm.create', compact('categories'));
    }

    public function store(StoreUmkmRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['whatsapp'] = Umkm::normalizeWhatsapp($data['whatsapp'] ?? null);
        $data['is_published'] = $request->boolean('is_published');

        $umkm = Umkm::create($data);

        return redirect()
            ->route('admin.umkm.edit', $umkm)
            ->with('success', 'UMKM berhasil ditambahkan. Silakan unggah foto jika diperlukan.');
    }

    public function edit(Umkm $umkm): View
    {
        $umkm->load('photos');
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.umkm.edit', compact('umkm', 'categories'));
    }

    public function update(UpdateUmkmRequest $request, Umkm $umkm): RedirectResponse
    {
        $data = $request->validated();
        if ($umkm->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $umkm->id);
        }
        $data['whatsapp'] = Umkm::normalizeWhatsapp($data['whatsapp'] ?? null);
        $data['is_published'] = $request->boolean('is_published');

        $umkm->update($data);

        return redirect()
            ->route('admin.umkm.edit', $umkm)
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        $umkm->delete();

        return redirect()
            ->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil dihapus.');
    }

    public function togglePublish(Umkm $umkm): RedirectResponse
    {
        $umkm->update(['is_published' => ! $umkm->is_published]);

        $message = $umkm->is_published ? 'UMKM berhasil diterbitkan.' : 'UMKM dijadikan draf.';

        return back()->with('success', $message);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'umkm';
        $slug = $base;
        $counter = 2;

        while (
            Umkm::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
