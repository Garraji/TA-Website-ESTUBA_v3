<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class KontakController extends Controller
{
    public function index()
    {
        $seo = SeoService::forPage('kontak', route('kontak'));
        return view('pages.kontak', compact('seo'));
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

        $message = ContactMessage::create($validated);

        $recipient = config('mail.to_address') ?: config('mail.from.address');
        if ($recipient) {
            try {
                Mail::to($recipient)->send(new ContactMessageReceived($message));
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email notifikasi kontak.', [
                    'contact_message_id' => $message->id,
                    'recipient' => $recipient,
                    'mailer' => config('mail.default'),
                    'exception' => $e,
                ]);
            }
        }

        return redirect()->route('kontak')
            ->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
