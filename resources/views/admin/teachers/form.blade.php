<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$teacher->exists ? 'Edit Data Guru' : 'Tambah Guru'"
        :backUrl="route('admin.teachers.index')"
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
            action="{{ $teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if($teacher->exists)
                @method('PUT')
            @endif

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $teacher->name ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Mata Pelajaran --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran / Jabatan</label>
                <input type="text" name="subject" value="{{ old('subject', $teacher->subject ?? '') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Pendidikan --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pendidikan Terakhir</label>
                <input type="text" name="education" value="{{ old('education', $teacher->education ?? '') }}"
                       placeholder="Contoh: S1 Pendidikan Matematika"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('education') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Pengalaman --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pengalaman Mengajar</label>
                <input type="text" name="experience" value="{{ old('experience', $teacher->experience ?? '') }}"
                       placeholder="Contoh: 10 tahun"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('experience') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Foto --}}
            @php $initPhoto = ($teacher->exists && $teacher->photo_url) ? $teacher->photo_url : ''; @endphp
            <div class="mb-4" x-data="{ preview: {{ json_encode($initPhoto) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto</label>
                <div class="flex items-center gap-4">
                    {{-- Circle preview --}}
                    <div class="w-20 h-20 rounded-full overflow-hidden flex-shrink-0 border-2 transition-colors"
                         :class="preview ? 'border-primary/30' : 'border-dashed border-gray-300'">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" alt="Preview" x-cloak>
                        <div x-show="!preview" class="w-full h-full bg-gray-100 flex items-center justify-center">
                            <i class="bi bi-person text-gray-400 text-2xl"></i>
                        </div>
                    </div>
                    <div>
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 hover:bg-primary/5 border border-dashed border-gray-300 hover:border-primary/50 rounded-xl px-4 py-2.5 transition-colors group">
                            <i class="bi bi-cloud-upload text-primary text-sm"></i>
                            <span class="text-sm text-gray-600 font-medium">Pilih Foto</span>
                            <input type="file" name="photo" accept="image/*" class="hidden"
                                   @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                        </label>
                        <p class="text-xs text-gray-400 mt-1.5">JPG, PNG &bull; maks. 3 MB</p>
                    </div>
                </div>
                @error('photo') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            {{-- Urutan --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $teacher->sort_order ?? 0) }}"
                       min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Status Aktif --}}
            <div class="mb-6" x-data="{ on: {{ old('is_active', $teacher->is_active ?? true) ? 'true' : 'false' }} }">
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
                    {{ $teacher->exists ? 'Simpan Perubahan' : 'Tambah Guru' }}
                </button>
                <a href="{{ route('admin.teachers.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
