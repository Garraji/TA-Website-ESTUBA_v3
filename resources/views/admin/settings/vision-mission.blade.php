<x-admin.layouts.app>
    <x-admin.components.page-header title="Visi, Misi & Nilai Sekolah" />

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

        <form action="{{ route('admin.settings.vision-mission.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Visi --}}
            <div class="mb-6">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Visi Sekolah</h4>
                <textarea name="vision_text" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('vision_text', $visi ?? '') }}</textarea>
                @error('vision_text') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Misi --}}
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-semibold text-gray-700">Poin-Poin Misi</h4>
                    <button type="button" id="addMission"
                            class="text-xs text-primary hover:text-primary/70 font-semibold border border-primary/20 rounded-lg px-2.5 py-1 hover:bg-primary/5 transition-colors">
                        + Tambah Poin
                    </button>
                </div>
                <div id="missionContainer" class="space-y-2">
                    @php $missionPoints = $misi ?? []; @endphp
                    @forelse($missionPoints as $idx => $point)
                        <div class="mission-row flex items-center space-x-2">
                            <input type="text" name="mission_points[]"
                                   value="{{ old("mission_points.{$idx}", $point) }}"
                                   placeholder="Poin misi ke-{{ $idx + 1 }}"
                                   class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                            <button type="button" onclick="this.closest('.mission-row').remove()"
                                    class="text-red-500 hover:text-red-700 text-sm px-2 py-1 rounded border border-red-200 hover:bg-red-50">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <div class="mission-row flex items-center space-x-2">
                            <input type="text" name="mission_points[]"
                                   placeholder="Poin misi ke-1"
                                   class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                            <button type="button" onclick="this.closest('.mission-row').remove()"
                                    class="text-red-500 hover:text-red-700 text-sm px-2 py-1 rounded border border-red-200 hover:bg-red-50">
                                Hapus
                            </button>
                        </div>
                    @endforelse
                </div>
                @error('mission_points') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Nilai Sekolah --}}
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-semibold text-gray-700">Nilai / Core Values</h4>
                    <button type="button" id="addValue"
                            class="text-xs text-primary hover:text-primary/70 font-semibold border border-primary/20 rounded-lg px-2.5 py-1 hover:bg-primary/5 transition-colors">
                        + Tambah Nilai
                    </button>
                </div>
                <div id="valuesContainer" class="space-y-3">
                    @php $coreValues = $values ?? []; @endphp
                    @forelse($coreValues as $vi => $val)
                        <div class="value-row border border-gray-200 rounded-lg p-3">
                            <div class="grid grid-cols-3 gap-2 mb-2">
                                <div>
                                    <label class="text-xs text-gray-500 mb-1 block">Nama Nilai</label>
                                    <input type="text" name="core_values[{{ $vi }}][name]"
                                           value="{{ old("core_values.{$vi}.name", $val['name'] ?? '') }}"
                                           placeholder="Contoh: Integritas"
                                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500 mb-1 block">Ikon</label>
                                    <input type="text" name="core_values[{{ $vi }}][icon]"
                                           value="{{ old("core_values.{$vi}.icon", $val['icon'] ?? '') }}"
                                           placeholder="bi bi-star"
                                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                                </div>
                                <div class="flex items-end">
                                    <button type="button" onclick="this.closest('.value-row').remove()"
                                            class="w-full text-red-500 hover:text-red-700 text-xs px-2 py-1.5 rounded border border-red-200 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 mb-1 block">Deskripsi</label>
                                <input type="text" name="core_values[{{ $vi }}][description]"
                                       value="{{ old("core_values.{$vi}.description", $val['description'] ?? '') }}"
                                       placeholder="Deskripsi singkat nilai ini"
                                       class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Belum ada nilai inti. Klik "Tambah Nilai" untuk menambahkan.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        // Tambah Poin Misi
        document.getElementById('addMission').addEventListener('click', function () {
            const container = document.getElementById('missionContainer');
            const count = container.querySelectorAll('.mission-row').length + 1;
            const row = document.createElement('div');
            row.className = 'mission-row flex items-center space-x-2';
            row.innerHTML = `
                <input type="text" name="mission_points[]"
                       placeholder="Poin misi ke-${count}"
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                <button type="button" onclick="this.closest('.mission-row').remove()"
                        class="text-red-500 hover:text-red-700 text-sm px-2 py-1 rounded border border-red-200 hover:bg-red-50">
                    Hapus
                </button>`;
            container.appendChild(row);
        });

        // Tambah Nilai / Core Value
        let valueIndex = {{ count($values ?? []) }};
        document.getElementById('addValue').addEventListener('click', function () {
            const container = document.getElementById('valuesContainer');
            // Remove empty message if present
            const emptyMsg = container.querySelector('p');
            if (emptyMsg) emptyMsg.remove();

            const i = valueIndex++;
            const row = document.createElement('div');
            row.className = 'value-row border border-gray-200 rounded-lg p-3';
            row.innerHTML = `
                <div class="grid grid-cols-3 gap-2 mb-2">
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Nama Nilai</label>
                        <input type="text" name="core_values[${i}][name]" placeholder="Contoh: Integritas"
                               class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Ikon</label>
                        <input type="text" name="core_values[${i}][icon]" placeholder="bi bi-star"
                               class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    </div>
                    <div class="flex items-end">
                        <button type="button" onclick="this.closest('.value-row').remove()"
                                class="w-full text-red-500 hover:text-red-700 text-xs px-2 py-1.5 rounded border border-red-200 hover:bg-red-50">
                            Hapus
                        </button>
                    </div>
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Deskripsi</label>
                    <input type="text" name="core_values[${i}][description]" placeholder="Deskripsi singkat nilai ini"
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>`;
            container.appendChild(row);
        });
    </script>
</x-admin.layouts.app>
