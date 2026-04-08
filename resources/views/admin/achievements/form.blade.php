<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$achievement->exists ? 'Edit Prestasi' : 'Tambah Prestasi'"
        :backUrl="route('admin.achievements.index')"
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
            action="{{ $achievement->exists ? route('admin.achievements.update', $achievement) : route('admin.achievements.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if($achievement->exists)
                @method('PUT')
            @endif

            {{-- Judul --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Prestasi <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $achievement->title ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                <select name="category" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    <option value="">— Pilih Kategori —</option>
                    @foreach(['Agama', 'Akademik', 'Lingkungan', 'Olahraga', 'Penghargaan Umum', 'Seni', 'Teknologi'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $achievement->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tingkat --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tingkat <span class="text-red-500">*</span></label>
                <input type="text" name="level" value="{{ old('level', $achievement->level ?? '') }}"
                       placeholder="Contoh: Kecamatan, Kabupaten, Nasional"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tahun & Bulan --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                    <input type="number" name="year" value="{{ old('year', $achievement->year ?? date('Y')) }}"
                           required min="2000" max="2100"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bulan <span class="text-gray-400 text-xs font-normal">(opsional)</span></label>
                    <select name="month"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        <option value="">— Semua Bulan —</option>
                        @php
                            $months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        @endphp
                        @foreach($months as $m => $name)
                            <option value="{{ $m + 1 }}" {{ old('month', $achievement->month ?? '') == ($m + 1) ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    @error('month') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('description', $achievement->description ?? '') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Unggulan --}}
            <div class="mb-4" x-data="{ on: {{ old('is_featured', $achievement->is_featured ?? false) ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Prestasi Unggulan</label>
                <input type="hidden" name="is_featured" :value="on ? '1' : '0'">
                <div class="flex items-center gap-3">
                    <button type="button"
                            @click="on = !on"
                            class="relative w-11 h-6 rounded-full transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                            :class="on ? 'bg-accent' : 'bg-gray-300'"
                            role="switch" :aria-checked="on.toString()">
                        <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200"
                              :class="on ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-sm text-gray-700" x-text="on ? 'Unggulan — ditampilkan di halaman depan' : 'Biasa — hanya muncul di daftar prestasi'"></span>
                </div>
            </div>

            {{-- Foto Prestasi --}}
            @php $initPhoto = $achievement->photo_url ?? ''; @endphp
            <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl"
                 x-data="{ preview: {{ json_encode($initPhoto) }}, removePhoto: false }">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="bi bi-image text-amber-500 mr-1"></i> Foto Prestasi
                    <span class="text-xs font-normal text-gray-500 ml-1">(direkomendasikan untuk prestasi unggulan)</span>
                </label>
                <p class="text-xs text-gray-500 mb-3">Foto akan tampil di kartu prestasi pada halaman publik. Format JPG/PNG/WEBP, maks. 2 MB.</p>

                <input type="hidden" name="remove_photo" :value="removePhoto ? '1' : '0'">

                {{-- Current photo preview --}}
                <div class="flex items-start gap-4">
                    <div class="w-28 h-20 rounded-xl overflow-hidden flex-shrink-0 border border-gray-200 bg-gray-100">
                        <img x-show="preview && !removePhoto" :src="preview" class="w-full h-full object-cover" alt="Preview foto" x-cloak>
                        <div x-show="!preview || removePhoto" class="w-full h-full flex flex-col items-center justify-center gap-1">
                            <i class="bi bi-image text-gray-300 text-2xl"></i>
                            <span class="text-[10px] text-gray-400">Belum ada foto</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white hover:bg-primary/5 border border-dashed border-gray-300 hover:border-primary/50 rounded-xl px-4 py-2.5 transition-colors">
                            <i class="bi bi-cloud-upload text-primary text-sm"></i>
                            <span class="text-sm text-gray-600 font-medium" x-text="preview && !removePhoto ? 'Ganti Foto' : 'Pilih Foto'"></span>
                            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="hidden"
                                   @change="removePhoto = false; preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                        </label>

                        @if($achievement->exists && $achievement->photo)
                        <button type="button"
                                @click="removePhoto = true; preview = ''"
                                x-show="!removePhoto"
                                class="inline-flex items-center gap-1.5 text-xs text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-2 rounded-xl transition-colors">
                            <i class="bi bi-trash3 text-xs"></i> Hapus Foto
                        </button>
                        <button type="button"
                                @click="removePhoto = false; preview = {{ json_encode($initPhoto) }}"
                                x-show="removePhoto"
                                class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-200 px-3 py-2 rounded-xl transition-colors">
                            <i class="bi bi-arrow-counterclockwise text-xs"></i> Batal Hapus
                        </button>
                        @endif
                    </div>
                </div>
                @error('photo') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    {{ $achievement->exists ? 'Simpan Perubahan' : 'Tambah Prestasi' }}
                </button>
                <a href="{{ route('admin.achievements.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
