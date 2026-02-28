<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$subject->exists ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran'"
        :backUrl="route('admin.curriculum.index')"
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
            action="{{ $subject->exists ? route('admin.curriculum.update', $subject) : route('admin.curriculum.store') }}"
            method="POST"
        >
            @csrf
            @if($subject->exists)
                @method('PUT')
            @endif

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $subject->name ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Ikon --}}
            <div class="mb-4" x-data="{ iconClass: '{{ old('icon', $subject->icon ?? 'bi bi-book') }}' }">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ikon (Bootstrap Icons)</label>
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0 border border-primary/10">
                        <i :class="iconClass" class="text-primary text-xl"></i>
                    </div>
                    <input type="text" name="icon" x-model="iconClass"
                           placeholder="Contoh: bi bi-book"
                           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <p class="text-xs text-gray-400 mt-1.5">Format: <code class="bg-gray-100 px-1 py-0.5 rounded">bi bi-book</code> &mdash; Cari ikon di <a href="https://icons.getbootstrap.com" target="_blank" class="text-primary hover:underline">icons.getbootstrap.com</a></p>
                @error('icon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('description', $subject->description ?? '') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Kelas & Jam --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <input type="text" name="grade" value="{{ old('grade', $subject->grade ?? '') }}"
                           placeholder="Contoh: 1-6 / Semua Kelas"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('grade') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam/Minggu</label>
                    <input type="text" name="hours_per_week" value="{{ old('hours_per_week', $subject->hours_per_week ?? '') }}"
                           placeholder="Contoh: 4 jam"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('hours_per_week') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Urutan --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $subject->sort_order ?? 0) }}"
                       min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    {{ $subject->exists ? 'Simpan Perubahan' : 'Tambah Mata Pelajaran' }}
                </button>
                <a href="{{ route('admin.curriculum.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
