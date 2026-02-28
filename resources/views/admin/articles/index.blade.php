<x-admin.layouts.app>
    <x-admin.components.page-header
        title="Artikel / Berita"
        :createRoute="route('admin.articles.create')"
        createLabel="Tulis Artikel"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-primary/5">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Penulis</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Tanggal Terbit</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($articles as $i => $article)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium max-w-xs truncate">{{ $article->title }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-primary/10 text-primary">
                                {{ $article->category }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $article->author }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $article->published_at ? $article->published_at->format('d/m/Y H:i') : '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.articles.toggle', $article) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                @if($article->is_published)
                                    <button type="submit" class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 hover:bg-green-200 transition cursor-pointer">Terbit</button>
                                @else
                                    <button type="submit" class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 transition cursor-pointer">Draft</button>
                                @endif
                            </form>
                        </td>
                        <td class="px-4 py-3 text-sm space-x-2 flex items-center">
                            <a href="{{ route('admin.articles.edit', $article) }}"
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/70 font-medium text-xs bg-primary/5 hover:bg-primary/10 px-2.5 py-1 rounded-lg transition-colors"><i class="bi bi-pencil text-xs"></i>Edit</a>
                            <button type="button"
                                @click="$dispatch('buka-hapus-modal', { url: '{{ route('admin.articles.destroy', $article) }}', label: {{ json_encode($article->title) }} })"
                                class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-semibold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors">
                                <i class="bi bi-trash3 text-xs"></i>Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="bi bi-newspaper text-blue-500 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">Belum ada artikel</p>
                            <p class="text-xs text-gray-400 mb-3">Tulis artikel berita atau pengumuman untuk website sekolah.</p>
                            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="bi bi-plus-lg"></i>Tulis Artikel
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
