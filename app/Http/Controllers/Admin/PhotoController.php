<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadPhotoRequest;
use App\Models\Umkm;
use App\Models\UmkmPhoto;
use App\Services\PhotoService;
use Illuminate\Http\RedirectResponse;

class PhotoController extends Controller
{
    public function __construct(private readonly PhotoService $photoService) {}

    public function store(UploadPhotoRequest $request, Umkm $umkm): RedirectResponse
    {
        if ($umkm->photos()->count() >= 4) {
            return back()->with('error', 'Maksimal 4 foto per UMKM.');
        }

        $path = $this->photoService->store($request->file('photo'), $umkm->id);
        $hasCover = $umkm->photos()->where('is_cover', true)->exists();
        $nextOrder = (int) $umkm->photos()->max('sort_order') + 1;

        $umkm->photos()->create([
            'path' => $path,
            'caption' => $request->validated('caption'),
            'is_cover' => ! $hasCover,
            'sort_order' => $nextOrder,
        ]);

        return back()->with('success', 'Foto berhasil diunggah.');
    }

    public function destroy(UmkmPhoto $photo): RedirectResponse
    {
        $umkmId = $photo->umkm_id;
        $wasCover = $photo->is_cover;

        $this->photoService->delete($photo->path);
        $photo->delete();

        if ($wasCover) {
            $nextPhoto = UmkmPhoto::where('umkm_id', $umkmId)->orderBy('sort_order')->first();
            $nextPhoto?->update(['is_cover' => true]);
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function setCover(UmkmPhoto $photo): RedirectResponse
    {
        UmkmPhoto::where('umkm_id', $photo->umkm_id)->update(['is_cover' => false]);
        $photo->update(['is_cover' => true]);

        return back()->with('success', 'Foto sampul berhasil diperbarui.');
    }
}
