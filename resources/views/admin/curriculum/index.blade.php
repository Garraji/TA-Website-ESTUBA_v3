<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Mata Pelajaran / Kurikulum"
        :createRoute="route('admin.curriculum.create')"
        createLabel="Tambah Mata Pelajaran"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Ikon</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Kelas</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Jam/Minggu</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Urutan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($subjects as $i => $subject)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            <i class="{{ $subject->icon }} text-primary text-xl"></i>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $subject->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $subject->grade }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $subject->hours_per_week }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $subject->sort_order }}</td>
                        <td class="px-4 py-3 text-sm space-x-2 flex items-center">
                            <a href="{{ route('admin.curriculum.edit', $subject) }}"
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/70 font-medium text-xs bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors"><i class="bi bi-pencil text-xs"></i>Edit</a>
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.curriculum.destroy', $subject) }}', label: {{ json_encode($subject->name) }} })"
                                class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                <i class="bi bi-trash3 text-xs"></i>Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada data mata pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
