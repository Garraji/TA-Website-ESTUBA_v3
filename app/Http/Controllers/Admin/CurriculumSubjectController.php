<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurriculumSubject;
use Illuminate\Http\Request;

class CurriculumSubjectController extends Controller
{
    public function index()
    {
        $subjects = CurriculumSubject::ordered()->get();
        return view('admin.curriculum.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.curriculum.form', ['subject' => new CurriculumSubject()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'icon'          => 'required|string|max:100',
            'description'   => 'nullable|string|max:400',
            'grade'         => 'required|string|max:100',
            'hours_per_week'=> 'required|string|max:50',
            'sort_order'    => 'required|integer|min:0',
        ]);
        CurriculumSubject::create($data);
        return redirect()->route('admin.curriculum.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(CurriculumSubject $subject)
    {
        return view('admin.curriculum.form', compact('subject'));
    }

    public function update(Request $request, CurriculumSubject $subject)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'icon'          => 'required|string|max:100',
            'description'   => 'nullable|string|max:400',
            'grade'         => 'required|string|max:100',
            'hours_per_week'=> 'required|string|max:50',
            'sort_order'    => 'required|integer|min:0',
        ]);
        $subject->update($data);
        return redirect()->route('admin.curriculum.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(CurriculumSubject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.curriculum.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
