<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::withCount('photos')->orderByDesc('date')->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.form', ['gallery' => new Gallery()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:200',
            'category'     => 'required|string|max:100',
            'description'  => 'nullable|string|max:500',
            'cover_image'  => 'nullable|image|max:5120',
            'date'         => 'required|date',
            'is_published' => 'boolean',
        ]);

        $data['slug']         = Gallery::generateSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('galleries/covers', 'public');
        }

        $gallery = Gallery::create($data);
        return redirect()->route('admin.galleries.photos', $gallery)->with('success', 'Album berhasil dibuat. Silakan tambahkan foto.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:200',
            'category'     => 'required|string|max:100',
            'description'  => 'nullable|string|max:500',
            'cover_image'  => 'nullable|image|max:5120',
            'date'         => 'required|date',
            'is_published' => 'boolean',
        ]);

        $data['slug']         = Gallery::generateSlug($data['title'], $gallery->id);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover_image')) {
            if ($gallery->cover_image) Storage::disk('public')->delete($gallery->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('galleries/covers', 'public');
        } else {
            unset($data['cover_image']);
        }

        $gallery->update($data);
        return redirect()->route('admin.galleries.index')->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        foreach ($gallery->photos as $photo) {
            if ($photo->src) Storage::disk('public')->delete($photo->src);
        }
        if ($gallery->cover_image) Storage::disk('public')->delete($gallery->cover_image);
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Album berhasil dihapus.');
    }

    // ── Photo management ─────────────────────────────────────────────────────

    public function photos(Gallery $gallery)
    {
        $photos = $gallery->photos()->orderBy('sort_order')->get();
        return view('admin.galleries.photos', compact('gallery', 'photos'));
    }

    public function storePhoto(Request $request, Gallery $gallery)
    {
        $request->validate([
            'photos'     => 'required|array|min:1',
            'photos.*'   => 'image|max:5120',
            'caption'    => 'nullable|string|max:200',
        ]);

        $lastOrder = $gallery->photos()->max('sort_order') ?? 0;
        foreach ($request->file('photos') as $i => $file) {
            $path = $file->store('galleries/' . $gallery->id, 'public');
            GalleryPhoto::create([
                'gallery_id'  => $gallery->id,
                'src'         => $path,
                'caption'     => $request->caption,
                'sort_order'  => $lastOrder + $i + 1,
            ]);
        }

        return redirect()->route('admin.galleries.photos', $gallery)->with('success', 'Foto berhasil ditambahkan.');
    }

    public function destroyPhoto(GalleryPhoto $photo)
    {
        $gallery = $photo->gallery;
        if ($photo->src) Storage::disk('public')->delete($photo->src);
        $photo->delete();
        return redirect()->route('admin.galleries.photos', $gallery)->with('success', 'Foto dihapus.');
    }
}
