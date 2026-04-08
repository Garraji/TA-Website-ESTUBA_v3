<x-admin.layouts.app>
    <x-admin.components.page-header title="Data Kepala Sekolah" />

    <div class="max-w-4xl bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.settings.principal.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Informasi Dasar --}}
            <h4 class="text-sm font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-100">Informasi Dasar</h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="principal_name"
                           value="{{ old('principal_name', $principal['principal_name'] ?? '') }}"
                           required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('principal_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                    <input type="text" name="principal_nip"
                           value="{{ old('principal_nip', $principal['principal_nip'] ?? '') }}"
                              placeholder="Contoh: 196710051993011003"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('principal_nip') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan Resmi</label>
                    <input type="text" name="principal_position"
                           value="{{ old('principal_position', $principal['principal_position'] ?? '') }}"
                           placeholder="Contoh: Kepala SD Negeri 1 Banjaran"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('principal_position') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Menjabat Sejak</label>
                    <input type="text" name="principal_since"
                           value="{{ old('principal_since', $principal['principal_since'] ?? '') }}"
                           placeholder="Contoh: 2020"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('principal_since') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon / HP</label>
                    <input type="text" name="principal_phone"
                           value="{{ old('principal_phone', $principal['principal_phone'] ?? '') }}"
                              placeholder="Contoh: 082223006833"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('principal_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Kepala Sekolah</label>
                    <input type="email" name="principal_email"
                           value="{{ old('principal_email', $principal['principal_email'] ?? '') }}"
                              placeholder="Contoh: edysuhariyanto50@admin.sd.belajar.id"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('principal_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Biografi Singkat</label>
                <textarea name="principal_bio" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('principal_bio', $principal['principal_bio'] ?? '') }}</textarea>
                @error('principal_bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sambutan / Pesan</label>
                <textarea name="principal_greeting" rows="5"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('principal_greeting', $principal['principal_greeting'] ?? '') }}</textarea>
                @error('principal_greeting') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Riwayat Pendidikan --}}
            <h4 class="text-sm font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-100">Riwayat Pendidikan</h4>
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-gray-500">Tambahkan riwayat pendidikan kepala sekolah</span>
                    <button type="button" id="addEducation"
                            class="text-xs text-primary hover:text-primary/70 font-semibold border border-primary/20 rounded-lg px-2.5 py-1 hover:bg-primary/5 transition-colors">
                        + Tambah
                    </button>
                </div>
                <div id="educationContainer" class="space-y-2">
                    @php $eduList = old('principal_education', $education ?? []); @endphp
                    @forelse($eduList as $ei => $edu)
                        <div class="edu-row grid grid-cols-1 md:grid-cols-3 gap-2 items-end">
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">Gelar</label>
                                <input type="text" name="principal_education[{{ $ei }}][degree]"
                                       value="{{ $edu['degree'] ?? '' }}"
                                       placeholder="S1 / S2 / S3"
                                       class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">Institusi</label>
                                <input type="text" name="principal_education[{{ $ei }}][institution]"
                                       value="{{ $edu['institution'] ?? '' }}"
                                       placeholder="Nama universitas"
                                       class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                            </div>
                            <div class="flex items-end space-x-1">
                                <div class="flex-1">
                                    <label class="text-xs text-gray-500 block mb-1">Tahun</label>
                                    <input type="text" name="principal_education[{{ $ei }}][year]"
                                           value="{{ $edu['year'] ?? '' }}"
                                           placeholder="2000"
                                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                                </div>
                                <button type="button" onclick="this.closest('.edu-row').remove()"
                                        class="text-red-500 hover:text-red-700 text-xs px-2 py-1.5 rounded border border-red-200 hover:bg-red-50 mb-0.5">
                                    ✕
                                </button>
                            </div>
                        </div>
                    @empty
                        <p id="eduEmpty" class="text-xs text-gray-400">Belum ada riwayat pendidikan.</p>
                    @endforelse
                </div>
            </div>

            {{-- Riwayat Karir --}}
            <h4 class="text-sm font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-100">Riwayat Karir / Jabatan Sebelumnya</h4>
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-gray-500">Tambahkan riwayat karir atau jabatan sebelumnya</span>
                    <button type="button" id="addCareer"
                            class="text-xs text-primary hover:text-primary/70 font-semibold border border-primary/20 rounded-lg px-2.5 py-1 hover:bg-primary/5 transition-colors">
                        + Tambah
                    </button>
                </div>
                <div id="careerContainer" class="space-y-2">
                    @php $careerList = old('principal_career', $career ?? []); @endphp
                    @forelse($careerList as $ci => $car)
                        <div class="career-row grid grid-cols-1 md:grid-cols-3 gap-2 items-end">
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">Jabatan</label>
                                <input type="text" name="principal_career[{{ $ci }}][position]"
                                       value="{{ $car['position'] ?? '' }}"
                                       placeholder="Nama jabatan"
                                       class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">Institusi</label>
                                <input type="text" name="principal_career[{{ $ci }}][institution]"
                                       value="{{ $car['institution'] ?? '' }}"
                                       placeholder="Nama instansi"
                                       class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                            </div>
                            <div class="flex items-end space-x-1">
                                <div class="flex-1">
                                    <label class="text-xs text-gray-500 block mb-1">Tahun</label>
                                    <input type="text" name="principal_career[{{ $ci }}][year]"
                                           value="{{ $car['year'] ?? '' }}"
                                           placeholder="2010 - 2015"
                                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                                </div>
                                <button type="button" onclick="this.closest('.career-row').remove()"
                                        class="text-red-500 hover:text-red-700 text-xs px-2 py-1.5 rounded border border-red-200 hover:bg-red-50 mb-0.5">
                                    ✕
                                </button>
                            </div>
                        </div>
                    @empty
                        <p id="careerEmpty" class="text-xs text-gray-400">Belum ada riwayat karir.</p>
                    @endforelse
                </div>
            </div>

            {{-- Foto --}}
            @php
                $rawPP = $principal['principal_photo'] ?? '';
                $initPrincipalPhoto = $rawPP
                    ? (str_starts_with($rawPP, 'http') ? $rawPP : asset('storage/' . $rawPP))
                    : '';
            @endphp
            <div class="mb-6" x-data="{ preview: {{ json_encode($initPrincipalPhoto) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Kepala Sekolah</label>
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-full overflow-hidden flex-shrink-0 border-2 transition-colors"
                         :class="preview ? 'border-primary/30' : 'border-dashed border-gray-300'">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" alt="Preview" x-cloak>
                        <div x-show="!preview" class="w-full h-full bg-gray-100 flex items-center justify-center">
                            <i class="bi bi-person-badge text-gray-400 text-2xl"></i>
                        </div>
                    </div>
                    <div>
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 hover:bg-primary/5 border border-dashed border-gray-300 hover:border-primary/50 rounded-xl px-4 py-2.5 transition-colors group">
                            <i class="bi bi-cloud-upload text-primary text-sm"></i>
                            <span class="text-sm text-gray-600 font-medium">Pilih Foto</span>
                            <input type="file" name="principal_photo" accept="image/*" class="hidden"
                                   @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                        </label>
                        <p class="text-xs text-gray-400 mt-1.5">JPG, PNG &bull; maks. 3 MB</p>
                    </div>
                </div>
                @error('principal_photo') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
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
        let eduIndex = {{ count(old('principal_education', $education ?? [])) }};
        document.getElementById('addEducation').addEventListener('click', function () {
            const container = document.getElementById('educationContainer');
            const emptyMsg = document.getElementById('eduEmpty');
            if (emptyMsg) emptyMsg.remove();
            const i = eduIndex++;
            const row = document.createElement('div');
            row.className = 'edu-row grid grid-cols-1 md:grid-cols-3 gap-2 items-end';
            row.innerHTML = `
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Gelar</label>
                    <input type="text" name="principal_education[${i}][degree]" placeholder="S1 / S2 / S3"
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Institusi</label>
                    <input type="text" name="principal_education[${i}][institution]" placeholder="Nama universitas"
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <div class="flex items-end space-x-1">
                    <div class="flex-1">
                        <label class="text-xs text-gray-500 block mb-1">Tahun</label>
                        <input type="text" name="principal_education[${i}][year]" placeholder="2000"
                               class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    </div>
                    <button type="button" onclick="this.closest('.edu-row').remove()"
                            class="text-red-500 hover:text-red-700 text-xs px-2 py-1.5 rounded border border-red-200 hover:bg-red-50 mb-0.5">✕</button>
                </div>`;
            container.appendChild(row);
        });

        let careerIndex = {{ count(old('principal_career', $career ?? [])) }};
        document.getElementById('addCareer').addEventListener('click', function () {
            const container = document.getElementById('careerContainer');
            const emptyMsg = document.getElementById('careerEmpty');
            if (emptyMsg) emptyMsg.remove();
            const i = careerIndex++;
            const row = document.createElement('div');
            row.className = 'career-row grid grid-cols-1 md:grid-cols-3 gap-2 items-end';
            row.innerHTML = `
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Jabatan</label>
                    <input type="text" name="principal_career[${i}][position]" placeholder="Nama jabatan"
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Institusi</label>
                    <input type="text" name="principal_career[${i}][institution]" placeholder="Nama instansi"
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <div class="flex items-end space-x-1">
                    <div class="flex-1">
                        <label class="text-xs text-gray-500 block mb-1">Tahun</label>
                        <input type="text" name="principal_career[${i}][year]" placeholder="2010 - 2015"
                               class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    </div>
                    <button type="button" onclick="this.closest('.career-row').remove()"
                            class="text-red-500 hover:text-red-700 text-xs px-2 py-1.5 rounded border border-red-200 hover:bg-red-50 mb-0.5">✕</button>
                </div>`;
            container.appendChild(row);
        });
    </script>
</x-admin.layouts.app>
