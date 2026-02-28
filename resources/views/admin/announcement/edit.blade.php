<x-admin.layouts.app>
    <x-admin.components.page-header title="Edit Pengumuman" />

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

        <form action="{{ route('admin.announcement.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Status Aktif --}}
            <div class="mb-4" x-data="{ on: {{ old('is_active', $announcement->is_active ?? false) ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Pengumuman</label>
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
                    <span class="text-sm text-gray-700" x-text="on ? 'Aktif — pengumuman muncul di banner atas website' : 'Non-aktif — pengumuman disembunyikan'"></span>
                </div>
            </div>

            {{-- Teks --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Teks Pengumuman <span class="text-red-500">*</span></label>
                <textarea name="text" rows="3" required
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('text', $announcement->text ?? '') }}</textarea>
                @error('text') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Link --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">URL Tautan (opsional)</label>
                <input type="url" name="link" value="{{ old('link', $announcement->link ?? '') }}"
                       placeholder="https://..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Label Tombol --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Label Tombol (maks. 50 karakter)</label>
                <input type="text" name="label" value="{{ old('label', $announcement->label ?? '') }}"
                       maxlength="50"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('label') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tipe --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                <select name="type"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @foreach(['info' => 'Info', 'success' => 'Sukses', 'warning' => 'Peringatan'] as $val => $label)
                        <option value="{{ $val }}" {{ old('type', $announcement->type ?? 'info') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
