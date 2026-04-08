<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Fasilitas Sekolah"
        :createRoute="route('admin.facilities.create')"
        createLabel="Tambah Fasilitas"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Gambar</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Kapasitas</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Deskripsi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($facilities as $i => $facility)
                    <tr class="hover:bg-gray-50 align-top">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-20 h-14 rounded-lg object-cover border border-gray-200">
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $facility->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $facility->capacity ?: '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 max-w-sm">{{ \Illuminate\Support\Str::limit($facility->description, 120) }}</td>
                        <td class="px-4 py-3">
                            @if($facility->is_active)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Non-aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm space-x-2 flex items-center">
                            <a href="{{ route('admin.facilities.edit', $facility) }}"
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/70 font-medium text-xs bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors"><i class="bi bi-pencil text-xs"></i>Edit</a>
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.facilities.destroy', $facility) }}', label: {{ json_encode($facility->name) }} })"
                                class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                <i class="bi bi-trash3 text-xs"></i>Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="w-12 h-12 bg-sky-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="bi bi-building text-sky-500 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">Belum ada data fasilitas</p>
                            <p class="text-xs text-gray-400 mb-3">Tambahkan fasilitas agar tampil di halaman beranda.</p>
                            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="bi bi-plus-lg"></i>Tambah Fasilitas
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
