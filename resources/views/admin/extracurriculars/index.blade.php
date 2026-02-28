<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Ekstrakurikuler"
        :createRoute="route('admin.extracurriculars.create')"
        createLabel="Tambah Ekstrakurikuler"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Ikon</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Hari</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Waktu</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Pembina</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($extracurriculars as $i => $ekskul)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            <i class="{{ $ekskul->icon }} text-purple-600 text-xl"></i>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $ekskul->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $ekskul->day }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $ekskul->time_slot }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $ekskul->instructor }}</td>
                        <td class="px-4 py-3">
                            @if($ekskul->is_active)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Non-aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm space-x-2 flex items-center">
                            <a href="{{ route('admin.extracurriculars.edit', $ekskul) }}"
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/70 font-medium text-xs bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors"><i class="bi bi-pencil text-xs"></i>Edit</a>
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.extracurriculars.destroy', $ekskul) }}', label: {{ json_encode($ekskul->name) }} })"
                                class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                <i class="bi bi-trash3 text-xs"></i>Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="bi bi-lightning-charge text-purple-500 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">Belum ada data ekstrakurikuler</p>
                            <p class="text-xs text-gray-400 mb-3">Tambahkan kegiatan ekstrakurikuler yang tersedia di sekolah.</p>
                            <a href="{{ route('admin.extracurriculars.create') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="bi bi-plus-lg"></i>Tambah Ekstrakurikuler
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
