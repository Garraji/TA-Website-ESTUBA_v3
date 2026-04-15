<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->get();
        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero-slides.form', ['slide' => new HeroSlide()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:200',
            'subtitle'   => 'nullable|string|max:300',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:min_width=1200,min_height=675,ratio=16/9',
            'sort_order' => 'required|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeCompressedImage($request->file('image'), 'slides');
        }

        $data['is_active'] = $request->boolean('is_active');
        HeroSlide::create($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero-slides.form', ['slide' => $heroSlide]);
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:200',
            'subtitle'   => 'nullable|string|max:300',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:min_width=1200,min_height=675,ratio=16/9',
            'sort_order' => 'required|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($heroSlide->image) Storage::disk('public')->delete($heroSlide->image);
            $data['image'] = $this->storeCompressedImage($request->file('image'), 'slides');
        } else {
            unset($data['image']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->image) Storage::disk('public')->delete($heroSlide->image);
        $heroSlide->delete();
        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil dihapus.');
    }
}
