<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Prestasi Sekolah"
        :createRoute="route('admin.achievements.create')"
        createLabel="Tambah Prestasi"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Foto</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Tingkat</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Tahun/Bulan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Unggulan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($achievements as $i => $achievement)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            @if($achievement->photo_url)
                            <img src="{{ $achievement->photo_url }}" alt="Foto" class="w-12 h-9 object-cover rounded-lg border border-gray-200">
                            @else
                            <div class="w-12 h-9 rounded-lg bg-gray-100 flex items-center justify-center">
                                <i class="bi bi-image text-gray-300 text-sm"></i>
                            </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $achievement->title }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-primary/10 text-primary">
                                {{ $achievement->category }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $achievement->level }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $achievement->year }}
                            @if($achievement->month)
                                / {{ str_pad($achievement->month, 2, '0', STR_PAD_LEFT) }}
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($achievement->is_featured)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Unggulan</span>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm space-x-2 flex items-center">
                            <a href="{{ route('admin.achievements.edit', $achievement) }}"
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/70 font-medium text-xs bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors"><i class="bi bi-pencil text-xs"></i>Edit</a>
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.achievements.destroy', $achievement) }}', label: {{ json_encode($achievement->title) }} })"
                                class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                <i class="bi bi-trash3 text-xs"></i>Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="bi bi-trophy text-amber-500 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">Belum ada data prestasi</p>
                            <p class="text-xs text-gray-400 mb-3">Tambahkan prestasi yang telah diraih sekolah.</p>
                            <a href="{{ route('admin.achievements.create') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="bi bi-plus-lg"></i>Tambah Prestasi
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
