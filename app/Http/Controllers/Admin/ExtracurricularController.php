<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::orderBy('sort_order')->get();
        return view('admin.extracurriculars.index', compact('extracurriculars'));
    }

    public function create()
    {
        return view('admin.extracurriculars.form', ['ekskul' => new Extracurricular()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'icon'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'day'         => 'required|string|max:100',
            'time_slot'   => 'required|string|max:50',
            'instructor'  => 'nullable|string|max:100',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        Extracurricular::create($data);
        return redirect()->route('admin.extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function edit(Extracurricular $extracurricular)
    {
        return view('admin.extracurriculars.form', ['ekskul' => $extracurricular]);
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'icon'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'day'         => 'required|string|max:100',
            'time_slot'   => 'required|string|max:50',
            'instructor'  => 'nullable|string|max:100',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $extracurricular->update($data);
        return redirect()->route('admin.extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();
        return redirect()->route('admin.extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}
