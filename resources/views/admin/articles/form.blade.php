<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="$article->exists ? 'Edit Artikel' : 'Tulis Artikel Baru'"
        :backUrl="route('admin.articles.index')"
    />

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

        <form
            action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if($article->exists)
                @method('PUT')
            @endif

            {{-- Judul --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori & Penulis --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                        <option value="">— Pilih Kategori —</option>
                        @foreach(['Akademik', 'Event', 'Kegiatan', 'Kesehatan', 'Olahraga', 'Organisasi'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $article->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                    <input type="text" name="author" value="{{ old('author', $article->author ?? 'Admin') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @error('author') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan / Excerpt</label>
                <textarea name="excerpt" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                @error('excerpt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Konten --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Konten <span class="text-red-500">*</span></label>
                <textarea name="content" rows="15" required
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">{{ old('content', $article->content ?? '') }}</textarea>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Gambar --}}
            @php $initArticleImg = ($article->exists && $article->image_url) ? $article->image_url : ''; @endphp
            <div class="mb-4" x-data="{ preview: {{ json_encode($initArticleImg) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Sampul</label>
                <div x-show="preview" class="mb-3" x-cloak>
                    <img :src="preview" class="w-full h-48 rounded-xl object-cover border border-gray-100 shadow-sm" alt="Preview gambar">
                    @if($article->exists && $article->image_url)
                    <p class="text-xs text-gray-400 mt-1.5">Gambar saat ini. Pilih file baru untuk menggantinya.</p>
                    @endif
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 hover:bg-primary/5 border border-dashed border-gray-300 hover:border-primary/50 rounded-xl px-4 py-2.5 transition-colors group">
                    <i class="bi bi-cloud-upload text-primary text-sm"></i>
                    <span class="text-sm text-gray-600 font-medium">Pilih Gambar Sampul</span>
                    <span class="text-xs text-gray-400">(JPG, PNG, maks. 5 MB)</span>
                    <input type="file" name="image" accept="image/*" class="hidden"
                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                </label>
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tanggal Terbit --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal & Waktu Terbit</label>
                <input type="datetime-local" name="published_at"
                       value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                @error('published_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Terbitkan --}}
            <div class="mb-6" x-data="{ on: {{ old('is_published', $article->is_published ?? false) ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Penerbitan</label>
                <input type="hidden" name="is_published" :value="on ? '1' : '0'">
                <div class="flex items-center gap-3">
                    <button type="button"
                            @click="on = !on"
                            class="relative w-11 h-6 rounded-full transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                            :class="on ? 'bg-primary' : 'bg-gray-300'"
                            role="switch" :aria-checked="on.toString()">
                        <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200"
                              :class="on ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-sm text-gray-700" x-text="on ? 'Terbit — artikel langsung dapat dibaca pengunjung' : 'Draft — artikel disimpan sebagai konsep'"></span>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    {{ $article->exists ? 'Simpan Perubahan' : 'Terbitkan Artikel' }}
                </button>
                <a href="{{ route('admin.articles.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
