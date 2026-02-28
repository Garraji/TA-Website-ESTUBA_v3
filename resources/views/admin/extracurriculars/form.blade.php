<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$ekskul->exists ? 'Edit Ekstrakurikuler' : 'Tambah Ekstrakurikuler'"
        :backUrl="route('admin.extracurriculars.index')"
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
            action="{{ $ekskul->exists ? route('admin.extracurriculars.update', $ekskul) : route('admin.extracurriculars.store') }}"
            method="POST"
        >
            @csrf
            @if($ekskul->exists)
                @method('PUT')
            @endif

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ekstrakurikuler <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $ekskul->name ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Ikon --}}
            <div class="mb-4" x-data="{ iconClass: '{{ old('icon', $ekskul->icon ?? 'bi bi-trophy') }}' }">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ikon (Bootstrap Icons)</label>
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center flex-shrink-0 border border-purple-100">
                        <i :class="iconClass" class="text-purple-600 text-xl"></i>
                    </div>
                    <input type="text" name="icon" x-model="iconClass"
                           required
                           placeholder="Contoh: bi bi-trophy"
                           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <p class="text-xs text-gray-400 mt-1.5">Format: <code class="bg-gray-100 px-1 py-0.5 rounded">bi bi-trophy</code> &mdash; Cari ikon di <a href="https://icons.getbootstrap.com" target="_blank" class="text-primary hover:underline">icons.getbootstrap.com</a></p>
                @error('icon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('description', $ekskul->description ?? '') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Hari & Waktu --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hari Pelaksanaan</label>
                    <input type="text" name="day" value="{{ old('day', $ekskul->day ?? '') }}"
                           placeholder="Contoh: Sabtu"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('day') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
                    <input type="text" name="time_slot" value="{{ old('time_slot', $ekskul->time_slot ?? '') }}"
                           placeholder="Contoh: 13.00 - 15.00"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('time_slot') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Pembina --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pembina / Instruktur</label>
                <input type="text" name="instructor" value="{{ old('instructor', $ekskul->instructor ?? '') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('instructor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Urutan --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $ekskul->sort_order ?? 0) }}"
                       min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Status Aktif --}}
            <div class="mb-6" x-data="{ on: {{ old('is_active', $ekskul->is_active ?? true) ? 'true' : 'false' }} }">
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
                    {{ $ekskul->exists ? 'Simpan Perubahan' : 'Tambah Ekstrakurikuler' }}
                </button>
                <a href="{{ route('admin.extracurriculars.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
