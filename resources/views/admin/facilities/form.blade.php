<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas'"
        :backUrl="route('admin.facilities.index')"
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
                <input type="text" name="name" value="{{ old('name', $facility->name ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            @php $initImage = ($facility->exists && $facility->image_url) ? $facility->image_url : ''; @endphp
            <div class="mb-4" x-data="{ preview: {{ json_encode($initImage) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Fasilitas</label>
                <div class="space-y-3">
                    <div class="w-full max-w-sm h-44 rounded-xl overflow-hidden border-2 transition-colors"
                         :class="preview ? 'border-primary/30' : 'border-dashed border-gray-300'">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" alt="Preview" x-cloak>
                        <div x-show="!preview" class="w-full h-full bg-gray-100 flex items-center justify-center">
                            <i class="bi bi-image text-gray-400 text-3xl"></i>
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 hover:bg-primary/5 border border-dashed border-gray-300 hover:border-primary/50 rounded-xl px-4 py-2.5 transition-colors group">
                        <i class="bi bi-cloud-upload text-primary text-sm"></i>
                        <span class="text-sm text-gray-600 font-medium">Pilih Gambar</span>
                        <input type="file" name="image" accept="image/*" class="hidden"
                               @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                    </label>
                    <p class="text-xs text-gray-400">JPG, PNG, WEBP • maks. 3 MB</p>
                </div>
                @error('image') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas / Keterangan Ringkas</label>
                <input type="text" name="capacity" value="{{ old('capacity', $facility->capacity ?? '') }}"
                       placeholder="Contoh: 32 unit"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('description', $facility->description ?? '') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $facility->sort_order ?? 0) }}"
                       min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6" x-data="{ on: {{ old('is_active', $facility->is_active ?? true) ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <input type="hidden" name="is_active" :value="on ? '1' : '0'">
                <div class="flex items-center gap-3">
                    <button type="button"
                            @click="on = !on"
                            class="relative w-11 h-6 rounded-full transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                            :class="on ? 'bg-primary' : 'bg-gray-300'"
                            role="switch" :aria-checked="on.toString()">
                        <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200"
                              :class="on ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-sm text-gray-700" x-text="on ? 'Aktif — ditampilkan di website' : 'Non-aktif — disembunyikan dari website'"></span>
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
