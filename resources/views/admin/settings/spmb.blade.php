<x-admin.layouts.app>
    <x-admin.components.page-header title="Pengaturan SPMB / PPDB" />

    <div class="max-w-3xl space-y-6" x-data="{
        requirements: {{ json_encode($requirements ?? []) }},
        contacts: {{ json_encode($contacts ?? []) }}
    }">

        @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl">
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.settings.spmb.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-700 mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <i class="bi bi-sliders text-primary"></i> Pengaturan Umum
                </h3>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="spmb_school_year"
                           value="{{ old('spmb_school_year', $spmb['spmb_school_year'] ?? '2025/2026') }}"
                           placeholder="Contoh: 2025/2026"
                           class="w-full max-w-xs border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    <p class="text-xs text-gray-400 mt-1">Digunakan pada judul dan informasi jadwal di halaman publik.</p>
                    @error('spmb_school_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-1">
                    <label for="spmb_banner_text" class="block text-sm font-medium text-gray-700 mb-1">
                        Teks Banner Peringatan <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <textarea name="spmb_banner_text" id="spmb_banner_text" rows="2"
                              placeholder="Informasi resmi PPDB akan diumumkan melalui website ini..."
                              class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('spmb_banner_text', $spmb['spmb_banner_text'] ?? '') }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Muncul di banner kuning di bawah hero. Kosongkan untuk menggunakan teks default.</p>
                    @error('spmb_banner_text') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mt-5 pt-5 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Konten Penjelasan SPMB (Publik)</h4>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Penjelasan</label>
                        <input type="text" name="spmb_about_title"
                               value="{{ old('spmb_about_title', $spmb['spmb_about_title'] ?? 'Apa itu SPMB / PPDB?') }}"
                               class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('spmb_about_title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Paragraf 1</label>
                            <textarea name="spmb_about_p1" rows="3" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('spmb_about_p1', $spmb['spmb_about_p1'] ?? '') }}</textarea>
                            @error('spmb_about_p1') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Paragraf 2</label>
                            <textarea name="spmb_about_p2" rows="2" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('spmb_about_p2', $spmb['spmb_about_p2'] ?? '') }}</textarea>
                            @error('spmb_about_p2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Paragraf 3</label>
                            <textarea name="spmb_about_p3" rows="2" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('spmb_about_p3', $spmb['spmb_about_p3'] ?? '') }}</textarea>
                            @error('spmb_about_p3') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-700 mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <i class="bi bi-pen-fill text-primary"></i> Formulir Pendaftaran Online
                </h3>

                <div class="mb-5 p-4 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-between gap-4">
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Status Pendaftaran</p>
                        <p class="text-xs text-gray-500 mt-0.5">Aktifkan agar tombol pendaftaran dapat diklik pengunjung.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
                        <input type="checkbox" name="spmb_form_active" value="1"
                               {{ ($spmb['spmb_form_active'] ?? '1') === '1' ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-300 peer-focus:ring-2 peer-focus:ring-primary/30 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>

                <div class="mb-5">
                    <label for="spmb_form_url" class="block text-sm font-medium text-gray-700 mb-1">URL Formulir Pendaftaran</label>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-400 flex-shrink-0"><i class="bi bi-link-45deg text-lg"></i></span>
                        <input type="url" name="spmb_form_url" id="spmb_form_url"
                               value="{{ old('spmb_form_url', $spmb['spmb_form_url'] ?? '') }}"
                               placeholder="https://forms.google.com/..."
                               class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika Google Form belum tersedia.</p>
                    @error('spmb_form_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label for="spmb_note" class="block text-sm font-medium text-gray-700 mb-1">
                        Catatan di Bawah Tombol <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <textarea name="spmb_note" id="spmb_note" rows="2"
                              placeholder="Contoh: Formulir dibuka hingga 20 Mei 2025."
                              class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('spmb_note', $spmb['spmb_note'] ?? '') }}</textarea>
                    @error('spmb_note') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="p-4 rounded-xl border border-dashed border-gray-300 bg-gray-50">
                    <p class="text-xs font-semibold text-gray-500 uppercase mb-3 tracking-wide">Preview Status Tombol</p>
                    @php
                    $formUrl    = old('spmb_form_url', $spmb['spmb_form_url'] ?? '');
                    $formActive = ($spmb['spmb_form_active'] ?? '1') === '1';
                    @endphp
                    @if($formActive && $formUrl)
                        <span class="inline-flex items-center gap-2 bg-primary text-white text-sm font-bold px-5 py-2 rounded-xl">
                            <i class="bi bi-box-arrow-up-right"></i> Isi Formulir Pendaftaran
                        </span>
                        <p class="text-xs text-emerald-600 mt-2"><i class="bi bi-check-circle mr-1"></i>Tombol aktif dan mengarah ke formulir.</p>
                    @elseif($formActive && !$formUrl)
                        <span class="inline-flex items-center gap-2 bg-gray-200 text-gray-500 text-sm font-bold px-5 py-2 rounded-xl cursor-not-allowed">
                            <i class="bi bi-hourglass-split"></i> Formulir Belum Tersedia
                        </span>
                        <p class="text-xs text-yellow-600 mt-2"><i class="bi bi-exclamation-circle mr-1"></i>Pendaftaran aktif tapi URL belum diisi.</p>
                    @else
                        <span class="inline-flex items-center gap-2 bg-gray-200 text-gray-500 text-sm font-bold px-5 py-2 rounded-xl cursor-not-allowed">
                            <i class="bi bi-lock-fill"></i> Pendaftaran Ditutup
                        </span>
                        <p class="text-xs text-red-500 mt-2"><i class="bi bi-x-circle mr-1"></i>Pendaftaran sedang dinonaktifkan.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                        <i class="bi bi-info-circle text-primary"></i> Informasi Pendaftaran (Publik)
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subjudul Informasi</label>
                        <input type="text" name="spmb_info_subtitle"
                               value="{{ old('spmb_info_subtitle', $spmb['spmb_info_subtitle'] ?? '') }}"
                               placeholder="Contoh: Batas waktu pengiriman persyaratan..."
                               class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('spmb_info_subtitle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Batas Waktu</label>
                        <input type="text" name="spmb_deadline_date"
                               value="{{ old('spmb_deadline_date', $spmb['spmb_deadline_date'] ?? '11 Juli 2026') }}"
                               placeholder="Contoh: 11 Juli 2026"
                               class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('spmb_deadline_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-gray-700">Persyaratan Pendaftaran (CRUD)</h4>
                        <button type="button"
                                @click="requirements.push({ text: '' })"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">
                            <i class="bi bi-plus-lg"></i> Tambah Persyaratan
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(row, index) in requirements" :key="index">
                            <div class="grid grid-cols-12 gap-2 items-center p-2 bg-gray-50 rounded-xl border border-gray-100">
                                <div class="col-span-11">
                                    <input type="text" :name="`requirements[${index}][text]`" x-model="row.text"
                                           placeholder="Contoh: Fotokopi Kartu Keluarga"
                                           class="w-full border border-gray-300 rounded-lg px-2.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                                </div>
                                <div class="col-span-1 text-right">
                                    <button type="button" @click="requirements.splice(index, 1)"
                                            class="w-8 h-8 inline-flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <i class="bi bi-trash3 text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="requirements.length === 0" class="py-4 text-center text-sm text-gray-400 border-2 border-dashed border-gray-200 rounded-xl mt-2">
                        Belum ada persyaratan. Klik <strong>Tambah Persyaratan</strong>.
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-gray-700">Narahubung (CRUD)</h4>
                        <button type="button"
                                @click="contacts.push({ name: '', phone: '' })"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">
                            <i class="bi bi-plus-lg"></i> Tambah Narahubung
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(row, index) in contacts" :key="index">
                            <div class="grid grid-cols-12 gap-2 items-center p-2 bg-gray-50 rounded-xl border border-gray-100">
                                <div class="col-span-5">
                                    <input type="text" :name="`contacts[${index}][name]`" x-model="row.name"
                                           placeholder="Nama narahubung"
                                           class="w-full border border-gray-300 rounded-lg px-2.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                                </div>
                                <div class="col-span-6">
                                    <input type="text" :name="`contacts[${index}][phone]`" x-model="row.phone"
                                           placeholder="628xxxxxxxxxx"
                                           class="w-full border border-gray-300 rounded-lg px-2.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                                </div>
                                <div class="col-span-1 text-right">
                                    <button type="button" @click="contacts.splice(index, 1)"
                                            class="w-8 h-8 inline-flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <i class="bi bi-trash3 text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="contacts.length === 0" class="py-4 text-center text-sm text-gray-400 border-2 border-dashed border-gray-200 rounded-xl mt-2">
                        Belum ada narahubung. Klik <strong>Tambah Narahubung</strong>.
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 active:scale-95 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition-all shadow-sm">
                    <i class="bi bi-floppy mr-1.5"></i>Simpan Semua Pengaturan
                </button>
                <a href="{{ route('spmb') }}" target="_blank"
                   class="text-sm text-gray-500 hover:text-primary transition flex items-center gap-1.5">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Halaman SPMB
                </a>
            </div>

        </form>
    </div>
</x-admin.layouts.app>
