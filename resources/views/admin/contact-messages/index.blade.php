<x-admin.layouts.app>
    <x-admin.components.page-header title="Pesan Masuk" />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Subjek</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Pesan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($messages as $i => $msg)
                    <tr class="hover:bg-gray-50 {{ !$msg->is_read ? 'border-l-4 border-primary' : '' }}">
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ ($messages->currentPage() - 1) * $messages->perPage() + $i + 1 }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">
                            @if(!$msg->is_read)
                                <span class="inline-block w-2 h-2 rounded-full bg-primary mr-1 align-middle"></span>
                            @endif
                            {{ $msg->name }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $msg->email }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $msg->subjekLabel }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 max-w-xs">
                            {{ Str::limit($msg->message, 60) }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                            {{ $msg->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            @if($msg->is_read)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Dibaca</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-primary/10 text-primary">Belum Dibaca</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm space-x-2 flex items-center">
                            <a href="{{ route('admin.contact-messages.show', $msg) }}"
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/70 text-xs font-semibold bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors"><i class="bi bi-eye text-xs"></i>Lihat</a>
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.contact-messages.destroy', $msg) }}', label: 'Pesan dari ' + {{ json_encode($msg->name) }} })"
                                class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                <i class="bi bi-trash3 text-xs"></i>Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="bi bi-envelope text-gray-400 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">Belum ada pesan masuk</p>
                            <p class="text-xs text-gray-400">Pesan dari pengunjung website akan muncul di sini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($messages->hasPages())
        <div class="mt-4">
            {{ $messages->links() }}
        </div>
    @endif
</x-admin.layouts.app>
