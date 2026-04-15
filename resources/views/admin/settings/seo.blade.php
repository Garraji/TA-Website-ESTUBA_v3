<x-admin.layouts.app>
    <x-admin.components.page-header title="Pengaturan SEO" />

    @if(session('success'))
        <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 flex items-center gap-2">
            <i class="bi bi-check-circle-fill text-green-500"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl">
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $indexingEnabled = old('seo_allow_indexing', $globals['seo_allow_indexing'] ?? '0') == '1';
    @endphp

    <div class="mb-5 p-4 rounded-xl text-sm flex items-start gap-2 {{ $indexingEnabled ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-amber-50 border border-amber-200 text-amber-800' }}">
        <i class="bi {{ $indexingEnabled ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }} mt-0.5"></i>
        <div>
            <p class="font-semibold">Status indexing: {{ $indexingEnabled ? 'Aktif' : 'Nonaktif' }}</p>
            <p class="text-xs mt-1">
                {{ $indexingEnabled
                    ? 'Mesin pencari diizinkan mengindeks halaman publik situs.'
                    : 'Mesin pencari tidak diizinkan mengindeks halaman publik (noindex, nofollow + robots disallow).' }}
            </p>
        </div>
    </div>

    <form action="{{ route('admin.settings.seo.update') }}" method="POST" x-data="{ openPage: null }">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <h2 class="text-base font-bold text-gray-800 mb-1 flex items-center gap-2">
                <i class="bi bi-globe2 text-primary"></i> Pengaturan SEO Global
            </h2>
            <p class="text-xs text-gray-500 mb-5">Nilai ini digunakan sebagai fallback untuk semua halaman yang belum dikonfigurasi.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Situs <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="seo_site_name"
                           value="{{ old('seo_site_name', $globals['seo_site_name'] ?? 'SDN 1 Banjaran') }}"
                           required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    <p class="text-xs text-gray-400 mt-1">Nama sekolah yang ditampilkan di judul halaman dan Open Graph.</p>
                    @error('seo_site_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Pemisah Judul <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="seo_title_separator"
                           value="{{ old('seo_title_separator', $globals['seo_title_separator'] ?? ' - ') }}"
                           required maxlength="20"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    <p class="text-xs text-gray-400 mt-1">Contoh: &nbsp;<code class="bg-gray-100 px-1 rounded"> - </code>&nbsp;menghasilkan: <em>Beranda - SDN 1 Banjaran</em></p>
                    @error('seo_title_separator') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Default</label>
                <textarea name="seo_default_description" rows="3"
                          maxlength="500"
                          placeholder="Deskripsi singkat tentang sekolah (maks. 160 karakter ideal untuk SEO)"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('seo_default_description', $globals['seo_default_description'] ?? '') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Digunakan saat halaman tidak punya deskripsi sendiri. Ideal 120–160 karakter.</p>
                @error('seo_default_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">URL Gambar OG Default</label>
                <input type="url" name="seo_default_og_image"
                       value="{{ old('seo_default_og_image', $globals['seo_default_og_image'] ?? '') }}"
                       placeholder="https://example.com/gambar-seo.jpg"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                <p class="text-xs text-gray-400 mt-1">Gambar yang muncul saat link halaman dibagikan di media sosial (jika halaman tidak punya gambar sendiri). Ukuran ideal: 1200×630 piksel.</p>
                @error('seo_default_og_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                <label class="inline-flex items-start gap-3 cursor-pointer">
                    <input type="checkbox"
                           name="seo_allow_indexing"
                           value="1"
                           @checked($indexingEnabled)
                           class="mt-1 rounded border-gray-300 text-primary focus:ring-primary/40">
                    <span>
                        <span class="block text-sm font-semibold text-gray-800">Izinkan mesin pencari mengindeks website</span>
                        <span class="block text-xs text-gray-500 mt-1">Nonaktifkan hanya untuk staging/dev. Jika aktif, halaman publik memakai <strong>index, follow</strong>.</span>
                    </span>
                </label>
                @error('seo_allow_indexing') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <h2 class="text-base font-bold text-gray-800 mb-1 flex items-center gap-2">
                <i class="bi bi-file-earmark-text text-primary"></i> SEO Per Halaman
            </h2>
            <p class="text-xs text-gray-500 mb-5">
                Konfigurasi meta title, description, dan gambar OG untuk setiap halaman statis.
                Kosongkan untuk menggunakan nilai default global di atas.
                Klik nama halaman untuk mengembangkan pengaturannya.
            </p>

            <div class="space-y-2">
                @foreach($pageList as $key => $label)
                    @php
                        $pd       = $pageData[$key] ?? ['title' => '', 'description' => '', 'og_image' => ''];
                        $hasData  = !empty($pd['title']) || !empty($pd['description']) || !empty($pd['og_image']);
                    @endphp
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <button type="button"
                                @click="openPage = openPage === '{{ $key }}' ? null : '{{ $key }}'"
                                class="w-full flex items-center justify-between px-4 py-3 text-left hover:bg-gray-50 transition-colors">
                            <span class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                <i class="bi bi-{{ $hasData ? 'check-circle-fill text-green-500' : 'circle text-gray-300' }}"></i>
                                {{ $label }}
                            </span>
                            <span class="flex items-center gap-2">
                                @if($hasData)
                                    <span class="text-[10px] bg-green-50 text-green-600 border border-green-200 px-2 py-0.5 rounded-full font-medium">Dikonfigurasi</span>
                                @else
                                    <span class="text-[10px] bg-gray-50 text-gray-400 border border-gray-200 px-2 py-0.5 rounded-full font-medium">Menggunakan default</span>
                                @endif
                                <i class="bi text-gray-400 text-sm" :class="openPage === '{{ $key }}' ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                            </span>
                        </button>

                        <div x-show="openPage === '{{ $key }}'"
                             x-collapse
                             class="border-t border-gray-100 bg-gray-50/50 px-4 py-4 space-y-3">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">
                                        Judul Halaman
                                        <span class="text-gray-400 font-normal ml-1">(maks. 60 karakter)</span>
                                    </label>
                                    <input type="text"
                                           name="pages[{{ $key }}][title]"
                                           value="{{ old('pages.' . $key . '.title', $pd['title']) }}"
                                           maxlength="100"
                                           placeholder="Contoh: {{ $label }}"
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/40">
                                    <p class="text-[10px] text-gray-400 mt-0.5">Akan digabung menjadi: <em>Judul{{ $globals['seo_title_separator'] ?? ' - ' }}{{ $globals['seo_site_name'] ?? 'SDN 1 Banjaran' }}</em></p>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">
                                        URL Gambar OG
                                        <span class="text-gray-400 font-normal ml-1">(opsional)</span>
                                    </label>
                                    <input type="url"
                                           name="pages[{{ $key }}][og_image]"
                                           value="{{ old('pages.' . $key . '.og_image', $pd['og_image']) }}"
                                           maxlength="500"
                                           placeholder="https://..."
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/40">
                                    <p class="text-[10px] text-gray-400 mt-0.5">Kosongkan untuk pakai Gambar OG Default dari atas.</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">
                                    Meta Description
                                    <span class="text-gray-400 font-normal ml-1">(ideal 120–160 karakter)</span>
                                </label>
                                <textarea name="pages[{{ $key }}][description]"
                                          rows="2"
                                          maxlength="500"
                                          placeholder="Deskripsi singkat halaman ini..."
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('pages.' . $key . '.description', $pd['description']) }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-6">
            <h3 class="text-sm font-semibold text-blue-800 flex items-center gap-2 mb-2">
                <i class="bi bi-info-circle-fill"></i> Halaman Dinamis (Berita & Galeri Detail)
            </h3>
            <p class="text-xs text-blue-700 leading-relaxed">
                Halaman detail artikel dan galeri secara otomatis menggunakan data dari konten itu sendiri:
                judul artikel/galeri sebagai meta title, kutipan artikel atau deskripsi galeri sebagai meta description,
                dan foto cover/artikel sebagai gambar OG. Jika data tidak tersedia, sistem menggunakan
                <strong>Deskripsi Default</strong> dan <strong>Gambar OG Default</strong> yang dikonfigurasi di atas.
            </p>
        </div>

        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 mb-6">
            <h3 class="text-sm font-semibold text-gray-700 flex items-center gap-2 mb-2">
                <i class="bi bi-diagram-3-fill text-gray-500"></i> Sitemap & Robots
            </h3>
            <div class="flex flex-col sm:flex-row gap-3 text-xs">
                <div class="flex items-center gap-2">
                    <i class="bi bi-file-earmark-code text-green-500"></i>
                    <span class="text-gray-600">Sitemap XML: </span>
                    <a href="{{ url('/sitemap.xml') }}" target="_blank"
                       class="text-primary underline hover:no-underline font-medium">{{ url('/sitemap.xml') }}</a>
                </div>
                <div class="flex items-center gap-2">
                    <i class="bi bi-file-text text-green-500"></i>
                    <span class="text-gray-600">Robots.txt: </span>
                    <a href="{{ url('/robots.txt') }}" target="_blank"
                       class="text-primary underline hover:no-underline font-medium">{{ url('/robots.txt') }}</a>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2">Sitemap di-generate otomatis dan mencakup semua halaman publik, artikel, dan galeri yang dipublikasikan.</p>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-primary hover:bg-primary/90 text-white px-6 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition">
                <i class="bi bi-floppy mr-1"></i> Simpan Pengaturan SEO
            </button>
        </div>
    </form>
</x-admin.layouts.app>
