<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('pages.kontak');
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'telepon' => 'nullable|string|max:20',
            'subjek'  => 'required|in:pendaftaran,pertanyaan,keluhan,lainnya',
            'pesan'   => 'required|string|min:10|max:500',
        ], [
            'nama.required'    => 'Nama lengkap wajib diisi.',
            'email.required'   => 'Alamat email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'subjek.required'  => 'Subjek pesan wajib dipilih.',
            'subjek.in'        => 'Subjek tidak valid.',
            'pesan.required'   => 'Isi pesan wajib diisi.',
            'pesan.min'        => 'Pesan minimal 10 karakter.',
            'pesan.max'        => 'Pesan maksimal 500 karakter.',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('kontak')
            ->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
