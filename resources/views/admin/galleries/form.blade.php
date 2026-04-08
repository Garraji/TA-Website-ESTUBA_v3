<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$gallery->exists ? 'Edit Galeri' : 'Tambah Galeri'"
        :backUrl="route('admin.galleries.index')"
    />

    <div class="max-w-2xl bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if($gallery->exists)
                @method('PUT')
            @endif

            {{-- Judul --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $gallery->title ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    <option value="">— Pilih Kategori —</option>
                    @foreach(['Akademik', 'Ekstra', 'Kegiatan', 'Olahraga', 'Organisasi', 'Seni', 'Upacara'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $gallery->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('description', $gallery->description ?? '') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Gambar Sampul --}}
            @php $initCover = ($gallery->exists && $gallery->cover_image_url) ? $gallery->cover_image_url : ''; @endphp
            <div class="mb-4" x-data="{ preview: {{ json_encode($initCover) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Sampul</label>
                <div x-show="preview" class="mb-3" x-cloak>
                    <img :src="preview" class="w-full h-48 rounded-xl object-cover border border-gray-100 shadow-sm" alt="Preview sampul">
                    @if($gallery->exists && $gallery->cover_image_url)
                    <p class="text-xs text-gray-400 mt-1.5">Sampul saat ini. Pilih file baru untuk menggantinya.</p>
                    @endif
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 hover:bg-primary/5 border border-dashed border-gray-300 hover:border-primary/50 rounded-xl px-4 py-2.5 transition-colors group">
                    <i class="bi bi-cloud-upload text-primary text-sm"></i>
                    <span class="text-sm text-gray-600 font-medium">Pilih Gambar Sampul</span>
                    <span class="text-xs text-gray-400">(JPG, PNG, maks. 5 MB)</span>
                    <input type="file" name="cover_image" accept="image/*" class="hidden"
                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                </label>
                @error('cover_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tanggal --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kegiatan</label>
                <input type="date" name="date" value="{{ old('date', $gallery->exists ? ($gallery->date?->format('Y-m-d') ?? '') : '') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Terbitkan --}}
            <div class="mb-6" x-data="{ on: {{ old('is_published', $gallery->is_published ?? false) ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Visibilitas</label>
                <input type="hidden" name="is_published" :value="on ? '1' : '0'">
                <div class="flex items-center gap-3">
                    <button type="button"
                            @click="on = !on"
                            class="relative w-11 h-6 rounded-full transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                            :class="on ? 'bg-primary' : 'bg-gray-300'"
                            role="switch" :aria-checked="on.toString()">
                        <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200"
                              :class="on ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-sm text-gray-700" x-text="on ? 'Terbit — galeri terlihat oleh pengunjung' : 'Draft — galeri disembunyikan dari publik'"></span>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    {{ $gallery->exists ? 'Simpan Perubahan' : 'Buat Galeri' }}
                </button>
                <a href="{{ route('admin.galleries.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
