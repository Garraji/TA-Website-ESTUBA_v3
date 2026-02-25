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
                <form x-data="formValidator()" @submit.prevent="submit()" class="space-y-4">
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
                            aria-required="true"
                            aria-describedby="nama-error"
                            class="form-input"
                            placeholder="Nama Anda"
                            @blur="validateField($el)"
                            @input="formData.nama = $el.value">
                        <p id="nama-error" x-show="errors.nama" x-text="errors.nama" class="form-error-message" role="alert"></p>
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
                                aria-required="true"
                                aria-describedby="email-error"
                                class="form-input"
                                placeholder="email@example.com"
                                @blur="validateField($el)"
                                @input="formData.email = $el.value">
                            <p id="email-error" x-show="errors.email" x-text="errors.email" class="form-error-message" role="alert"></p>
                        </div>
                        <div>
                            <label class="form-label" for="telepon">
                                Nomor Telepon
                            </label>
                            <input 
                                type="tel" 
                                id="telepon"
                                name="telepon"
                                aria-describedby="telepon-error"
                                class="form-input"
                                placeholder="08xx-xxxx-xxxx"
                                @blur="validateField($el)"
                                @input="formData.telepon = $el.value">
                            <p id="telepon-error" x-show="errors.telepon" x-text="errors.telepon" class="form-error-message" role="alert"></p>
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
                            aria-required="true"
                            aria-describedby="subjek-error"
                            class="form-input"
                            @blur="validateField($el)"
                            @change="formData.subjek = $el.value">
                            <option value="">-- Pilih Subjek --</option>
                            <option value="pendaftaran">Pendaftaran Siswa Baru</option>
                            <option value="pertanyaan">Pertanyaan Umum</option>
                            <option value="keluhan">Keluhan/Saran</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                        <p id="subjek-error" x-show="errors.subjek" x-text="errors.subjek" class="form-error-message" role="alert"></p>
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
                            aria-required="true"
                            aria-describedby="pesan-error pesan-counter"
                            class="form-input"
                            placeholder="Tulis pesan Anda di sini..."
                            minlength="10"
                            @blur="validateField($el)"
                            @input="formData.pesan = $el.value"></textarea>
                        <div class="flex justify-between mt-1">
                            <p id="pesan-error" x-show="errors.pesan" x-text="errors.pesan" class="form-error-message" role="alert"></p>
                            <p id="pesan-counter" class="text-xs text-gray-500 text-right" aria-live="polite">
                                <span x-text="(formData.pesan || '').length"></span>/500
                            </p>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button 
                            type="submit" 
                            class="w-full btn-primary font-bold shadow-lg hover:shadow-xl transition-all duration-200"
                            :disabled="Object.keys(errors).length > 0"
                            :class="Object.keys(errors).length > 0 ? 'opacity-50 cursor-not-allowed' : ''">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
                        </button>
                    </div>

                    <!-- Success Message -->
                    <div x-show="false" class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        <span>Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.</span>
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
