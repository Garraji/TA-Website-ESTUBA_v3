<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Detail Pesan"
        :backUrl="route('admin.contact-messages.index')"
        backLabel="Kembali ke Daftar"
    />

    <div class="max-w-2xl space-y-4">
        {{-- Card Pesan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">{{ $message->subjekLabel }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Dikirim pada {{ $message->created_at->format('d F Y, H:i') }} WIB
                    </p>
                </div>
                @if($message->is_read)
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Sudah Dibaca</span>
                @else
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-primary/10 text-primary">Belum Dibaca</span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-1">Nama Pengirim</p>
                    <p class="text-sm text-gray-800 font-semibold">{{ $message->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-1">Email</p>
                    <a href="mailto:{{ $message->email }}" class="text-sm text-primary hover:text-primary/70 hover:underline">{{ $message->email }}</a>
                </div>
                @if($message->phone)
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase mb-1">Nomor Telepon</p>
                        <p class="text-sm text-gray-800">{{ $message->phone }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-1">Label / Keperluan</p>
                    <p class="text-sm text-gray-800">{{ $message->subjekLabel }}</p>
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500 uppercase mb-2">Isi Pesan</p>
                <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 leading-relaxed border border-gray-100">
                    {!! nl2br(e($message->message)) !!}
                </div>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.contact-messages.index') }}"
               class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                <i class="bi bi-arrow-left"></i>Kembali ke Daftar
            </a>
            <button type="button"
                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.contact-messages.destroy', $message) }}', label: 'Pesan dari ' + {{ json_encode($message->name) }} })"
                class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                <i class="bi bi-trash3"></i>Hapus Pesan
            </button>
        </div>
    </div>
</x-admin.layouts.app>
