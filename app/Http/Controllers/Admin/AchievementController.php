<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::orderByDesc('year')->orderByDesc('month')->get();
        return view('admin.achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.achievements.form', ['achievement' => new Achievement()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'category'    => 'required|string|max:100',
            'level'       => 'nullable|string|max:100',
            'year'        => 'required|integer|min:2000|max:2100',
            'month'       => 'nullable|integer|min:1|max:12',
            'description' => 'nullable|string|max:500',
            'is_featured' => 'boolean',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['month']       = $request->filled('month') ? $request->month : null;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('achievements', 'public');
        }

        Achievement::create($data);
        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.form', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:200',
            'category'     => 'required|string|max:100',
            'level'        => 'nullable|string|max:100',
            'year'         => 'required|integer|min:2000|max:2100',
            'month'        => 'nullable|integer|min:1|max:12',
            'description'  => 'nullable|string|max:500',
            'is_featured'  => 'boolean',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_photo' => 'nullable|boolean',
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['month']       = $request->filled('month') ? $request->month : null;

        // Remove existing photo if requested
        if ($request->boolean('remove_photo')) {
            if ($achievement->photo) {
                Storage::disk('public')->delete($achievement->photo);
            }
            $data['photo'] = null;
        }

        // Replace with new upload
        if ($request->hasFile('photo')) {
            if ($achievement->photo) {
                Storage::disk('public')->delete($achievement->photo);
            }
            $data['photo'] = $request->file('photo')->store('achievements', 'public');
        }

        unset($data['remove_photo']);
        $achievement->update($data);
        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement)
    {
        if ($achievement->photo) {
            Storage::disk('public')->delete($achievement->photo);
        }
        $achievement->delete();
        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi berhasil dihapus.');
    }
}
