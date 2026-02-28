<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function edit()
    {
        $announcement = Announcement::first() ?? new Announcement([
            'is_active' => false, 'text' => '', 'link' => '#', 'label' => '', 'type' => 'info',
        ]);
        return view('admin.announcement.edit', compact('announcement'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'is_active' => 'boolean',
            'text'      => 'nullable|string|max:300',
            'link'      => 'nullable|url|max:255',
            'label'     => 'nullable|string|max:50',
            'type'      => 'required|in:info,success,warning',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Announcement::updateOrCreate(['id' => 1], $data);

        return redirect()->route('admin.announcement.edit')->with('success', 'Pengumuman berhasil diperbarui.');
    }
}
