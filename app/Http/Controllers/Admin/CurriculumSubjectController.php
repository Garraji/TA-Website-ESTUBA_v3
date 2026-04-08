<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurriculumSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CurriculumSubjectController extends Controller
{
    public function index()
    {
        $this->normalizeIpasSubject();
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

    private function normalizeIpasSubject(): void
    {
        DB::transaction(function (): void {
            $allSubjects = CurriculumSubject::ordered()->get();

            $ipaSubjects = $allSubjects->filter(fn($subject) => preg_match('/\bIPA\b/i', $subject->name) === 1)->values();
            $ipsSubjects = $allSubjects->filter(fn($subject) => preg_match('/\bIPS\b/i', $subject->name) === 1)->values();
            $ipas       = $allSubjects->first(fn($subject) => preg_match('/\bIPAS\b/i', $subject->name) === 1);

            if ($ipaSubjects->isEmpty() && $ipsSubjects->isEmpty()) {
                return;
            }

            $base = $ipas
                ?: $ipaSubjects->first()
                ?: $ipsSubjects->first();

            if (!$base) {
                return;
            }

            $sortOrder = min(
                $ipaSubjects->min('sort_order') ?? 999,
                $ipsSubjects->min('sort_order') ?? 999,
                $ipas?->sort_order ?? 999
            );

            $base->update([
                'name'           => 'Ilmu Pengetahuan Alam dan Sosial (IPAS)',
                'icon'           => $ipas?->icon ?: $ipaSubjects->first()?->icon ?: $ipsSubjects->first()?->icon ?: 'bi bi-globe',
                'description'    => 'Integrasi pembelajaran sains dan sosial untuk memahami fenomena alam serta kehidupan bermasyarakat secara kontekstual',
                'grade'          => $ipas?->grade ?: $ipaSubjects->first()?->grade ?: $ipsSubjects->first()?->grade ?: 'Kelas 3–6',
                'hours_per_week' => '5 Jam/Minggu',
                'sort_order'     => $sortOrder === 999 ? 5 : $sortOrder,
            ]);

            $idsToDelete = $ipaSubjects
                ->merge($ipsSubjects)
                ->pluck('id')
                ->filter(fn($id) => $id !== $base->id)
                ->unique()
                ->values();

            if ($ipas && $ipas->id !== $base->id) {
                $idsToDelete->push($ipas->id);
            }

            if ($idsToDelete->isNotEmpty()) {
                CurriculumSubject::whereIn('id', $idsToDelete->all())->delete();
            }
        });
    }
}
