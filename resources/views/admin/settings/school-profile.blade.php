<x-admin.layouts.app>
    <x-admin.components.page-header title="Profil Sekolah" />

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

        <form action="{{ route('admin.settings.school-profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama Sekolah --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Sekolah <span class="text-red-500">*</span></label>
                <input type="text" name="school_name"
                       value="{{ old('school_name', $school['school_name'] ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('school_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- NPSN --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">NPSN</label>
                <input type="text" name="school_npsn"
                       value="{{ old('school_npsn', $school['school_npsn'] ?? '') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('school_npsn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Alamat --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea name="school_address" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('school_address', $school['school_address'] ?? '') }}</textarea>
                @error('school_address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Telepon & Email --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="school_phone"
                           value="{{ old('school_phone', $school['school_phone'] ?? '') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('school_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Sekolah</label>
                    <input type="email" name="school_email"
                           value="{{ old('school_email', $school['school_email'] ?? '') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('school_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Fax --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fax</label>
                <input type="text" name="school_fax"
                       value="{{ old('school_fax', $school['school_fax'] ?? '') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('school_fax') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Akreditasi & Tahun Berdiri --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Akreditasi</label>
                    <input type="text" name="school_accreditation"
                           value="{{ old('school_accreditation', $school['school_accreditation'] ?? '') }}"
                           placeholder="Contoh: A"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('school_accreditation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Berdiri</label>
                    <input type="text" name="school_established"
                           value="{{ old('school_established', $school['school_established'] ?? '') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('school_established') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Jam Operasional --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Operasional</label>
                <input type="text" name="school_working_hours"
                       value="{{ old('school_working_hours', $school['school_working_hours'] ?? '') }}"
                       placeholder="Contoh: Senin-Sabtu, 07.00 - 13.00"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('school_working_hours') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Sosial Media --}}
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Sosial Media</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                        <input type="url" name="social_facebook"
                               value="{{ old('social_facebook', $school['social_facebook'] ?? '') }}"
                               placeholder="https://facebook.com/..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('social_facebook') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                        <input type="url" name="social_instagram"
                               value="{{ old('social_instagram', $school['social_instagram'] ?? '') }}"
                               placeholder="https://instagram.com/..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('social_instagram') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                        <input type="url" name="social_youtube"
                               value="{{ old('social_youtube', $school['social_youtube'] ?? '') }}"
                               placeholder="https://youtube.com/..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('social_youtube') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">X / Twitter URL</label>
                        <input type="url" name="social_twitter"
                               value="{{ old('social_twitter', $school['social_twitter'] ?? '') }}"
                               placeholder="https://x.com/..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('social_twitter') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">TikTok URL</label>
                        <input type="url" name="social_tiktok"
                               value="{{ old('social_tiktok', $school['social_tiktok'] ?? '') }}"
                               placeholder="https://tiktok.com/@..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('social_tiktok') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp URL</label>
                        <input type="url" name="social_whatsapp"
                               value="{{ old('social_whatsapp', $school['social_whatsapp'] ?? '') }}"
                               placeholder="https://wa.me/..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        @error('social_whatsapp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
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
</x-admin.layouts.app>
