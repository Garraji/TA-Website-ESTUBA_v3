<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="'Kelola Foto: ' . $gallery->title"
        :backUrl="route('admin.galleries.index')"
    />

    {{-- Upload Form --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <h3 class="text-base font-semibold text-gray-700 mb-4">Unggah Foto Baru</h3>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.galleries.photos.store', $gallery) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4" x-data="{ fileCount: 0 }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Foto <span class="text-red-500">*</span></label>
                <label class="flex flex-col items-center justify-center cursor-pointer bg-gray-50 hover:bg-primary/5 border-2 border-dashed border-gray-300 hover:border-primary/50 rounded-xl p-8 transition-colors group">
                    <i class="bi bi-cloud-upload text-3xl text-gray-400 group-hover:text-primary mb-2 transition-colors"></i>
                    <span class="text-sm font-medium text-gray-600 group-hover:text-primary transition-colors"
                          x-text="fileCount > 0 ? fileCount + ' foto dipilih' : 'Klik di sini untuk memilih foto'"></span>
                    <span class="text-xs text-gray-400 mt-1">Bisa pilih lebih dari satu foto sekaligus &bull; JPG, PNG &bull; maks. 5 MB/foto</span>
                    <input type="file" name="photos[]" multiple accept="image/*" required class="hidden"
                           @change="fileCount = $event.target.files.length">
                </label>
                <p x-show="fileCount > 0" class="text-xs text-green-600 mt-1.5 font-medium" x-cloak
                   x-text="fileCount + ' foto siap diunggah'"></p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Foto (opsional)</label>
                <input type="text" name="caption" value="{{ old('caption') }}"
                       placeholder="Keterangan untuk semua foto yang diunggah (opsional)"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
            </div>
            <button type="submit"
                    class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                Unggah Foto
            </button>
        </form>
    </div>

    {{-- Foto yang Ada --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-gray-700">Foto dalam Galeri ({{ count($photos) }})</h3>
        </div>

        @if($photos->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($photos as $photo)
                    <div class="relative group rounded-lg overflow-hidden border border-gray-200">
                        <img src="{{ $photo->src_url }}" class="w-full h-32 object-cover rounded-lg">
                        @if($photo->caption)
                            <p class="text-xs text-gray-500 px-2 py-1 truncate">{{ $photo->caption }}</p>
                        @endif
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-lg">
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.gallery-photos.destroy', $photo) }}', label: 'Foto ini' })"
                                class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium flex items-center gap-1">
                                <i class="bi bi-trash3"></i>Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <i class="bi bi-images text-4xl mb-2 block"></i>
                <p class="text-sm">Belum ada foto dalam galeri ini.</p>
            </div>
        @endif
    </div>
</x-admin.layouts.app>
