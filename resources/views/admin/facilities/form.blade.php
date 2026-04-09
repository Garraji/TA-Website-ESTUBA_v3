<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas'"
        :backUrl="route('admin.facilities.index')"
    />

    <div class="max-w-3xl bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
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
            action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if($facility->exists)
                @method('PUT')
            @endif

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $facility->name ?? '') }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('description', $facility->description ?? '') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas</label>
                    <input type="text" name="capacity" value="{{ old('capacity', $facility->capacity ?? '') }}"
                           placeholder="Contoh: 80 siswa"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $facility->sort_order ?? 0) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            @php $initImg = ($facility->exists && $facility->image_url) ? $facility->image_url : ''; @endphp
            <div class="mb-4" x-data="{ preview: {{ json_encode($initImg) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Cover</label>
                <div x-show="preview" class="mb-3" x-cloak>
                    <img :src="preview" class="w-full h-48 rounded-xl object-cover border border-gray-100 shadow-sm" alt="Preview gambar">
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 hover:bg-primary/5 border border-dashed border-gray-300 hover:border-primary/50 rounded-xl px-4 py-2.5 transition-colors group">
                    <i class="bi bi-cloud-upload text-primary text-sm"></i>
                    <span class="text-sm text-gray-600 font-medium">Pilih Gambar Cover</span>
                    <span class="text-xs text-gray-400">(JPG, PNG, maks. 5 MB)</span>
                    <input type="file" name="image" accept="image/*" class="hidden"
                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                </label>
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6" x-data="{ on: {{ old('is_active', $facility->is_active ?? true) ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Tampil</label>
                <input type="hidden" name="is_active" :value="on ? '1' : '0'">
                <div class="flex items-center gap-3">
                    <button type="button"
                            @click="on = !on"
                            class="relative w-11 h-6 rounded-full transition-colors duration-200"
                            :class="on ? 'bg-primary' : 'bg-gray-300'">
                        <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200"
                              :class="on ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-sm text-gray-700" x-text="on ? 'Aktif — tampil di beranda' : 'Non-aktif — disembunyikan dari beranda'"></span>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    {{ $facility->exists ? 'Simpan Perubahan' : 'Tambah Fasilitas' }}
                </button>
                <a href="{{ route('admin.facilities.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
