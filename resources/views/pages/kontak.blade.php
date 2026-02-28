<x-layouts.app-layout>
@php
$title = 'Kontak - SDN 1 Banjaran';
@endphp

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Hubungi Kami</h1>
        <p class="text-lg text-secondary">Kami siap menjawab pertanyaan Anda</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contact Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-primary mb-6 flex items-center gap-2">
                    <i class="fas fa-envelope text-accent"></i>Kirim Pesan
                </h2>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center gap-2">
                        <i class="bi bi-check-circle-fill text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('kontak.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="form-label" for="nama">
                            Nama Lengkap
                            <span class="text-red-500" aria-label="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            required
                            value="{{ old('nama') }}"
                            class="form-input @error('nama') border-red-500 @enderror"
                            placeholder="Nama Anda">
                        @error('nama')
                            <p class="form-error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label" for="email">
                                Email
                                <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                value="{{ old('email') }}"
                                class="form-input @error('email') border-red-500 @enderror"
                                placeholder="email@example.com">
                            @error('email')
                                <p class="form-error-message">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="form-label" for="telepon">
                                Nomor Telepon
                            </label>
                            <input
                                type="tel"
                                id="telepon"
                                name="telepon"
                                value="{{ old('telepon') }}"
                                class="form-input @error('telepon') border-red-500 @enderror"
                                placeholder="08xx-xxxx-xxxx">
                            @error('telepon')
                                <p class="form-error-message">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="subjek">
                            Subjek
                            <span class="text-red-500" aria-label="required">*</span>
                        </label>
                        <select
                            id="subjek"
                            name="subjek"
                            required
                            class="form-input @error('subjek') border-red-500 @enderror">
                            <option value="">-- Pilih Subjek --</option>
                            <option value="pendaftaran" @selected(old('subjek') === 'pendaftaran')>Pendaftaran Siswa Baru</option>
                            <option value="pertanyaan" @selected(old('subjek') === 'pertanyaan')>Pertanyaan Umum</option>
                            <option value="keluhan" @selected(old('subjek') === 'keluhan')>Keluhan/Saran</option>
                            <option value="lainnya" @selected(old('subjek') === 'lainnya')>Lainnya</option>
                        </select>
                        @error('subjek')
                            <p class="form-error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="pesan">
                            Pesan
                            <span class="text-red-500" aria-label="required">*</span>
                        </label>
                        <textarea
                            id="pesan"
                            rows="5"
                            name="pesan"
                            required
                            class="form-input @error('pesan') border-red-500 @enderror"
                            placeholder="Tulis pesan Anda di sini..."
                            minlength="10"
                            maxlength="500">{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <p class="form-error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4">
                        <button
                            type="submit"
                            class="w-full btn-primary font-bold shadow-lg hover:shadow-xl transition-all duration-200">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="space-y-6">
            <!-- Address -->
            <div class="bg-primary text-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                <h3 class="font-bold text-lg mb-3 flex items-center gap-2 group-hover:text-secondary transition-colors duration-200">
                    <i class="fas fa-map-marker-alt text-accent"></i>
                    <span>Alamat</span>
                </h3>
                <p class="text-sm leading-relaxed">
                    Jl. Raya Banjaran No. 123<br>
                    Banjaran, Bandung 40377<br>
                    Jawa Barat, Indonesia
                </p>
            </div>

            <!-- Phone -->
            <div class="bg-secondary text-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                <h3 class="font-bold text-lg mb-3 flex items-center gap-2 group-hover:text-accent transition-colors duration-200">
                    <i class="fas fa-phone text-accent"></i>
                    <span>Telepon</span>
                </h3>
                <p class="text-sm">
                    <strong>Umum:</strong> (022) 5947-XXXX<br>
                    <strong>Kepala:</strong> (022) 5947-1234 ext. 101<br>
                    <strong>Tata Usaha:</strong> (022) 5947-1234 ext. 102
                </p>
            </div>

            <!-- Email -->
            <div class="bg-accent text-primary rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                <h3 class="font-bold text-lg mb-3 flex items-center gap-2 group-hover:text-text transition-colors duration-200">
                    <i class="fas fa-envelope text-primary"></i>
                    <span>Email</span>
                </h3>
                <p class="text-sm">
                    <strong>Umum:</strong> <a href="mailto:info@sdn1banjaran.id" class="hover:underline">info@sdn1banjaran.id</a><br>
                    <strong>Kepala:</strong> <a href="mailto:kepala@sdn1banjaran.id" class="hover:underline">kepala@sdn1banjaran.id</a><br>
                    <strong>TU:</strong> <a href="mailto:tatausaha@sdn1banjaran.id" class="hover:underline">tatausaha@sdn1banjaran.id</a>
                </p>
            </div>

            <!-- Hours -->
            <div class="bg-background border-2 border-primary rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                <h3 class="font-bold text-primary text-lg mb-3 flex items-center gap-2 group-hover:text-secondary transition-colors duration-200">
                    <i class="fas fa-clock text-accent"></i>
                    <span>Jam Operasional</span>
                </h3>
                <p class="text-sm text-gray-700 space-y-2">
                    <span class="block"><strong>Senin - Jumat:</strong><br class="sm:hidden">07:00 - 16:00 WIB</span>
                    <span class="block"><strong>Sabtu:</strong><br class="sm:hidden">07:00 - 12:00 WIB</span>
                    <span class="block"><strong>Minggu:</strong> Tutup</span>
                </p>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
