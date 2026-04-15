<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('sort_order')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.form', ['teacher' => new Teacher()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'subject'    => 'required|string|max:100',
            'education'  => 'nullable|string|max:100',
            'experience' => 'nullable|string|max:100',
            'photo'      => 'nullable|image|max:3072',
            'sort_order' => 'required|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->storeCompressedImage($request->file('photo'), 'teachers');
        }

        $data['is_active'] = $request->boolean('is_active');
        Teacher::create($data);
        return redirect()->route('admin.teachers.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.form', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'subject'    => 'required|string|max:100',
            'education'  => 'nullable|string|max:100',
            'experience' => 'nullable|string|max:100',
            'photo'      => 'nullable|image|max:3072',
            'sort_order' => 'required|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            if ($teacher->photo) Storage::disk('public')->delete($teacher->photo);
            $data['photo'] = $this->storeCompressedImage($request->file('photo'), 'teachers');
        } else {
            unset($data['photo']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $teacher->update($data);
        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->photo) Storage::disk('public')->delete($teacher->photo);
        $teacher->delete();
        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }
}
