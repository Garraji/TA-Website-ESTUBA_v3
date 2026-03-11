<x-layouts.app-layout>

<!-- Hero -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Berita & Artikel</h1>
        <p class="text-lg text-secondary">Update terkini seputar kegiatan SDN 1 Banjaran</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-12"
    x-data="{
        selectedCategory: 'Semua',
        search: '',
        articles: {{ json_encode($articlesArray) }},
        get filtered() {
            return this.articles.filter(a => {
                const matchCat  = this.selectedCategory === 'Semua' || a.category === this.selectedCategory;
                const matchSearch = this.search === '' ||
                    a.title.toLowerCase().includes(this.search.toLowerCase()) ||
                    a.excerpt.toLowerCase().includes(this.search.toLowerCase());
                return matchCat && matchSearch;
            });
        }
    }">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- ===================== ARTIKEL ===================== -->
        <div class="lg:col-span-3">

            <!-- Filter Kategori -->
            <div class="mb-6 flex flex-wrap gap-2">
                @foreach($categories as $cat)
                    <button @click="selectedCategory = '{{ $cat }}'"
                            :class="selectedCategory === '{{ $cat }}' ? 'bg-primary text-white shadow-md' : 'bg-white text-primary border-2 border-primary hover:bg-blue-50'"
                            class="px-4 py-1.5 rounded-full font-semibold transition-all duration-200 text-sm">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <!-- Hasil pencarian info -->
            <p class="text-sm text-gray-500 mb-4" x-show="search !== '' || selectedCategory !== 'Semua'">
                Menampilkan <span class="font-bold text-primary" x-text="filtered.length"></span> artikel
                <span x-show="selectedCategory !== 'Semua'"> dalam kategori <span class="font-bold text-primary" x-text="selectedCategory"></span></span>
                <span x-show="search !== ''"> untuk "<span class="font-bold text-primary" x-text="search"></span>"</span>
            </p>

            <!-- Articles List -->
            <div class="space-y-6">
                <template x-for="article in filtered" :key="article.slug">
                    <article class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 flex flex-col md:flex-row">
                        <!-- Gambar -->
                        <div class="md:w-56 flex-shrink-0">
                            <img :src="article.image" :alt="article.title"
                                 class="w-full h-48 md:h-full object-cover"
                                 loading="lazy"
                                 decoding="async">
                        </div>
                        <!-- Konten -->
                        <div class="p-5 flex flex-col flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-xs font-bold px-3 py-1 rounded-full"
                                      :class="{
                                          'bg-blue-100 text-blue-700': article.category === 'Akademik',
                                          'bg-purple-100 text-purple-700': article.category === 'Event',
                                          'bg-green-100 text-green-700': article.category === 'Kesehatan',
                                          'bg-yellow-100 text-yellow-700': article.category === 'Kegiatan',
                                          'bg-orange-100 text-orange-700': article.category === 'Olahraga',
                                          'bg-pink-100 text-pink-700': article.category === 'Organisasi',
                                      }"
                                      x-text="article.category"></span>
                                <span class="text-xs text-gray-400" x-text="article.date"></span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2 leading-snug" x-text="article.title"></h3>
                            <p class="text-sm text-gray-500 mb-4 flex-1 line-clamp-2" x-text="article.excerpt"></p>
                            <div class="flex items-center justify-between mt-auto">
                                <span class="text-xs text-gray-400">
                                    <i class="bi bi-person-circle mr-1 text-accent"></i>
                                    <span x-text="article.author"></span>
                                </span>
                                <a :href="'/kegiatan/berita/' + article.slug"
                                   class="text-primary hover:text-secondary font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all duration-200">
                                    Baca Selengkapnya <i class="bi bi-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </template>

                <!-- Empty State -->
                <div x-show="filtered.length === 0" class="text-center py-16 bg-white rounded-2xl">
                    <div class="mb-4"><i class="bi bi-inbox text-4xl text-accent opacity-50"></i></div>
                    <p class="text-gray-500 font-semibold">Tidak ada artikel ditemukan.</p>
                    <button @click="selectedCategory = 'Semua'; search = ''"
                            class="mt-4 text-primary underline text-sm hover:text-secondary">
                        Reset filter
                    </button>
                </div>
            </div>
        </div>

        <!-- ===================== SIDEBAR ===================== -->
        <div class="space-y-6">

            <!-- Search -->
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-search mr-2 text-accent"></i>Cari Artikel</h3>
                <div class="relative">
                    <input type="text"
                           x-model="search"
                           placeholder="Ketik judul atau kata kunci..."
                           class="w-full pl-4 pr-10 py-2 border-2 border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary transition">
                    <button x-show="search !== ''" @click="search = ''"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-400 transition">
                        <i class="bi bi-x-lg text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Kategori -->
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-tags mr-2 text-accent"></i>Kategori</h3>
                <ul class="space-y-2">
                    @foreach($categories as $cat)
                        @if($cat !== 'Semua')
                            <li>
                                <button @click="selectedCategory = '{{ $cat }}'; window.scrollTo({top:0, behavior:'smooth'})"
                                        class="w-full text-left flex items-center justify-between px-3 py-2 rounded-xl hover:bg-blue-50 transition group"
                                        :class="selectedCategory === '{{ $cat }}' ? 'bg-blue-50 font-bold text-primary' : 'text-gray-600'">
                                    <span class="text-sm">{{ $cat }}</span>
                                    <span class="text-xs bg-gray-100 group-hover:bg-primary group-hover:text-white px-2 py-0.5 rounded-full transition"
                                          x-text="articles.filter(a => a.category === '{{ $cat }}').length"></span>
                                </button>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Artikel Terbaru -->
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-clock mr-2 text-accent"></i>Artikel Terbaru</h3>
                <ul class="space-y-3">
                    @foreach($recentArticles as $article)
                        <li class="flex gap-3 group">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                   class="w-14 h-14 object-cover rounded-lg flex-shrink-0"
                                   loading="lazy"
                                   decoding="async"
                                   width="56"
                                   height="56">
                            <div>
                                <a href="{{ route('kegiatan.berita.detail', $article->slug) }}"
                                   class="text-xs font-semibold text-gray-700 group-hover:text-primary transition line-clamp-2">
                                    {{ $article->title }}
                                </a>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $article->formatted_date }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</section>

</x-layouts.app-layout>
