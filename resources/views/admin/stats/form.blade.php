<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$stat->exists ? 'Edit Statistik' : 'Tambah Statistik'"
        :backUrl="route('admin.stats.index')"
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
            action="{{ $stat->exists ? route('admin.stats.update', $stat) : route('admin.stats.store') }}"
            method="POST"
        >
            @csrf
            @if($stat->exists)
                @method('PUT')
            @endif

            {{-- Label --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Label <span class="text-red-500">*</span></label>
                <input type="text" name="label" value="{{ old('label', $stat->label ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('label') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Angka --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Angka / Nilai <span class="text-red-500">*</span></label>
                <input type="number" name="number" value="{{ old('number', $stat->number ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Ikon --}}
            <div class="mb-4" x-data="{ iconClass: '{{ old('icon', $stat->icon ?? 'bi bi-star') }}' }">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ikon (Bootstrap Icons)</label>
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0 border border-primary/10">
                        <i :class="iconClass" class="text-primary text-xl"></i>
                    </div>
                    <input type="text" name="icon" x-model="iconClass"
                           required
                           placeholder="Contoh: bi bi-people-fill"
                           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <p class="text-xs text-gray-400 mt-1.5">Format: <code class="bg-gray-100 px-1 py-0.5 rounded">bi bi-people-fill</code> &mdash; Cari ikon di <a href="https://icons.getbootstrap.com" target="_blank" class="text-primary hover:underline">icons.getbootstrap.com</a></p>
                @error('icon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Urutan --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $stat->sort_order ?? 0) }}"
                       min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    {{ $stat->exists ? 'Simpan Perubahan' : 'Tambah Statistik' }}
                </button>
                <a href="{{ route('admin.stats.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
