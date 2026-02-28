<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Galeri Foto"
        :createRoute="route('admin.galleries.create')"
        createLabel="Tambah Galeri"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Sampul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Jumlah Foto</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($galleries as $i => $gallery)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            @if($gallery->cover_image_url)
                                <img src="{{ $gallery->cover_image_url }}" class="w-16 h-10 object-cover rounded">
                            @else
                                <div class="w-16 h-10 bg-gray-100 rounded flex items-center justify-center">
                                    <i class="bi bi-image text-gray-400"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $gallery->title }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $gallery->category }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $gallery->date ? \Carbon\Carbon::parse($gallery->date)->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            <span class="font-semibold">{{ $gallery->photos_count ?? 0 }}</span> foto
                        </td>
                        <td class="px-4 py-3">
                            @if($gallery->is_published)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Terbit</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex items-center gap-2 flex-wrap">
                                <a href="{{ route('admin.galleries.photos', $gallery) }}"
                                   class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold text-xs bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-lg transition-colors">
                                   <i class="bi bi-camera text-xs"></i>Kelola Foto
                                </a>
                                <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                   class="inline-flex items-center gap-1 text-primary hover:text-primary/70 text-xs font-semibold bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors">
                                   <i class="bi bi-pencil text-xs"></i>Edit
                                </a>
                                <button type="button"
                                    @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.galleries.destroy', $gallery) }}', label: {{ json_encode($gallery->title) }} })"
                                    class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                    <i class="bi bi-trash3 text-xs"></i>Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="bi bi-images text-indigo-500 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">Belum ada galeri foto</p>
                            <p class="text-xs text-gray-400 mb-3">Buat album foto untuk mendokumentasikan kegiatan sekolah.</p>
                            <a href="{{ route('admin.galleries.create') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="bi bi-plus-lg"></i>Buat Album
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
