<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Statistik Sekolah"
        :createRoute="route('admin.stats.create')"
        createLabel="Tambah Statistik"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Ikon</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Label</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Angka</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Urutan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($stats as $i => $stat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            <i class="{{ $stat->icon }} text-primary text-xl"></i>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $stat->label }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 font-semibold">{{ $stat->number }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $stat->sort_order }}</td>
                        <td class="px-4 py-3 text-sm space-x-2 flex items-center">
                            <a href="{{ route('admin.stats.edit', $stat) }}"
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/70 font-medium text-xs bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors"><i class="bi bi-pencil text-xs"></i>Edit</a>
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.stats.destroy', $stat) }}', label: {{ json_encode($stat->label) }} })"
                                class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                <i class="bi bi-trash3 text-xs"></i>Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data statistik.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
