<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;

class StatController extends Controller
{
    public function index()
    {
        $stats = Stat::ordered()->get();
        return view('admin.stats.index', compact('stats'));
    }

    public function create()
    {
        return view('admin.stats.form', ['stat' => new Stat()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label'      => 'required|string|max:100',
            'number'     => 'required|integer|min:0',
            'icon'       => 'required|string|max:100',
            'sort_order' => 'required|integer|min:0',
        ]);
        Stat::create($data);
        return redirect()->route('admin.stats.index')->with('success', 'Statistik berhasil ditambahkan.');
    }

    public function edit(Stat $stat)
    {
        return view('admin.stats.form', compact('stat'));
    }

    public function update(Request $request, Stat $stat)
    {
        $data = $request->validate([
            'label'      => 'required|string|max:100',
            'number'     => 'required|integer|min:0',
            'icon'       => 'required|string|max:100',
            'sort_order' => 'required|integer|min:0',
        ]);
        $stat->update($data);
        return redirect()->route('admin.stats.index')->with('success', 'Statistik berhasil diperbarui.');
    }

    public function destroy(Stat $stat)
    {
        $stat->delete();
        return redirect()->route('admin.stats.index')->with('success', 'Statistik berhasil dihapus.');
    }
}
