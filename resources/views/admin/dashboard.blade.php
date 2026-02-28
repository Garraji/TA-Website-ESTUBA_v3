<x-admin.layouts.app>

    {{-- ── WELCOME BANNER ─────────────────────────────────────────── --}}
    <div class="rounded-3xl mb-6 overflow-hidden relative"
         style="background: linear-gradient(135deg, #0f1f3d 0%, #1a3c78 55%, #2354a4 100%);">
        {{-- decorative circles --}}
        <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-10"
             style="background:radial-gradient(circle,#FFB703,transparent 70%);"></div>
        <div class="absolute bottom-0 left-24 w-32 h-32 rounded-full opacity-10"
             style="background:radial-gradient(circle,#7BCAEF,transparent 70%);"></div>

        <div class="relative p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-5">
            {{-- Avatar large --}}
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-extrabold flex-shrink-0 shadow-lg"
                 style="background:linear-gradient(135deg,#FFB703,#fb8c00);color:#0f1f3d;">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium mb-0.5" style="color:rgba(255,183,3,0.8);">Selamat datang kembali 👋</p>
                <h1 class="text-2xl font-extrabold text-white leading-tight truncate">{{ auth()->user()->name ?? 'Admin' }}</h1>
                <p class="text-sm mt-1" style="color:rgba(255,255,255,0.5);">
                    <i class="bi bi-calendar3 mr-1"></i>{{ now()->translatedFormat('l, d F Y') }}
                    &nbsp;·&nbsp; Kelola konten SDN 1 Banjaran dengan mudah.
                </p>
            </div>

            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('home') }}" target="_blank"
                   class="inline-flex items-center gap-2 text-sm font-semibold px-5 py-2.5 rounded-xl transition-all"
                   style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.2);"
                   onmouseover="this.style.background='rgba(255,255,255,0.22)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                    <i class="bi bi-globe2"></i> Lihat Website
                </a>
            </div>
        </div>
    </div>

    {{-- ── STATS CARDS ─────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
        @php
        $cards = [
            ['label' => 'Artikel', 'value' => $stats['articles'], 'icon' => 'bi bi-newspaper', 'from' => '#3b82f6', 'to' => '#1d4ed8', 'route' => 'admin.articles.index'],
            ['label' => 'Galeri', 'value' => $stats['galleries'], 'icon' => 'bi bi-images', 'from' => '#8b5cf6', 'to' => '#6d28d9', 'route' => 'admin.galleries.index'],
            ['label' => 'Guru Aktif', 'value' => $stats['teachers'], 'icon' => 'bi bi-person-video3', 'from' => '#10b981', 'to' => '#047857', 'route' => 'admin.teachers.index'],
            ['label' => 'Prestasi', 'value' => $stats['achievements'], 'icon' => 'bi bi-trophy-fill', 'from' => '#f59e0b', 'to' => '#d97706', 'route' => 'admin.achievements.index'],
            ['label' => 'Ekstrakurikuler', 'value' => $stats['extracurriculars'], 'icon' => 'bi bi-lightning-charge-fill', 'from' => '#f97316', 'to' => '#c2410c', 'route' => 'admin.extracurriculars.index'],
            ['label' => 'Hero Slides', 'value' => $stats['hero_slides'], 'icon' => 'bi bi-collection-play-fill', 'from' => '#ec4899', 'to' => '#9d174d', 'route' => 'admin.hero-slides.index'],
            ['label' => 'Pesan Belum Dibaca', 'value' => $stats['unread_messages'], 'icon' => 'bi bi-envelope-fill', 'from' => '#ef4444', 'to' => '#b91c1c', 'route' => 'admin.contact-messages.index'],
        ];
        @endphp

        @foreach($cards as $card)
        <a href="{{ route($card['route']) }}"
           class="card-lift group relative bg-white rounded-2xl border border-blue-50 p-5 overflow-hidden block"
           style="box-shadow:0 4px 18px rgba(45,104,196,0.09);">
            {{-- gradient strip top --}}
            <div class="absolute top-0 left-0 right-0 h-1 rounded-t-2xl"
                 style="background:linear-gradient(90deg,{{ $card['from'] }},{{ $card['to'] }});"></div>

            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm"
                     style="background:linear-gradient(135deg,{{ $card['from'] }}22,{{ $card['to'] }}11);">
                    <i class="{{ $card['icon'] }} text-lg" style="color:{{ $card['from'] }};"></i>
                </div>
                <i class="bi bi-arrow-up-right text-gray-300 group-hover:text-gray-500 transition-colors text-sm mt-1"></i>
            </div>
            <p class="text-3xl font-extrabold text-gray-800 leading-none">{{ $card['value'] }}</p>
            <p class="text-xs text-gray-500 mt-1.5 font-medium">{{ $card['label'] }}</p>
        </a>
        @endforeach
    </div>

    {{-- ── BOTTOM TWO COLUMNS ──────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Recent Messages ----------------------------------------- --}}
        <div class="bg-white rounded-2xl border border-blue-50 overflow-hidden"
             style="box-shadow:0 4px 18px rgba(45,104,196,0.09);">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center"
                         style="background:linear-gradient(135deg,#3b82f622,#1d4ed811);">
                        <i class="bi bi-envelope-fill text-blue-500 text-sm"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-800 text-sm leading-none">Pesan Terbaru</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Pesan masuk dari pengunjung</p>
                    </div>
                </div>
                <a href="{{ route('admin.contact-messages.index') }}"
                   class="text-xs text-primary hover:text-primary/80 font-semibold bg-primary/5 hover:bg-primary/10 px-3 py-1.5 rounded-lg transition-colors">
                    Lihat Semua
                </a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentMessages as $msg)
                <a href="{{ route('admin.contact-messages.show', $msg) }}"
                   class="flex items-start gap-3 px-5 py-3.5 hover:bg-slate-50 transition-colors {{ !$msg->is_read ? 'bg-blue-50/50' : '' }}">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-extrabold flex-shrink-0 mt-0.5"
                         style="background:linear-gradient(135deg,#3b82f622,#2563eb11);color:#2563eb;">
                        {{ strtoupper(substr($msg->nama, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $msg->nama }}</p>
                            @if(!$msg->is_read)
                            <span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0"></span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400 truncate mt-0.5">{{ $msg->pesan }}</p>
                        <p class="text-[11px] text-gray-300 mt-0.5">{{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                    <i class="bi bi-chevron-right text-gray-300 text-xs mt-1.5 flex-shrink-0"></i>
                </a>
                @empty
                <div class="px-5 py-10 text-center">
                    <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="bi bi-inbox text-gray-300 text-xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-400">Belum ada pesan masuk.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Articles ----------------------------------------- --}}
        <div class="bg-white rounded-2xl border border-blue-50 overflow-hidden"
             style="box-shadow:0 4px 18px rgba(45,104,196,0.09);">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center"
                         style="background:linear-gradient(135deg,#f59e0b22,#d9770611);">
                        <i class="bi bi-newspaper text-amber-500 text-sm"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-800 text-sm leading-none">Artikel Terbaru</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Berita & artikel sekolah</p>
                    </div>
                </div>
                <a href="{{ route('admin.articles.index') }}"
                   class="text-xs text-primary hover:text-primary/80 font-semibold bg-primary/5 hover:bg-primary/10 px-3 py-1.5 rounded-lg transition-colors">
                    Lihat Semua
                </a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentArticles as $article)
                <a href="{{ route('admin.articles.edit', $article) }}"
                   class="flex items-start gap-3 px-5 py-3.5 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5"
                         style="background:linear-gradient(135deg,#f59e0b22,#d9770611);">
                        <i class="bi bi-newspaper text-amber-500 text-xs"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $article->title }}</p>
                        <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                            <span class="text-xs text-primary font-medium">{{ $article->category }}</span>
                            <span class="text-gray-200 text-xs">·</span>
                            <span class="text-xs text-gray-400">{{ $article->created_at->diffForHumans() }}</span>
                            @if(!$article->is_published)
                            <span class="text-[10px] bg-amber-100 text-amber-700 font-bold px-1.5 py-0.5 rounded-md">DRAFT</span>
                            @else
                            <span class="text-[10px] bg-emerald-100 text-emerald-700 font-bold px-1.5 py-0.5 rounded-md">TERBIT</span>
                            @endif
                        </div>
                    </div>
                    <i class="bi bi-pencil-square text-gray-300 text-xs mt-1.5 flex-shrink-0"></i>
                </a>
                @empty
                <div class="px-5 py-10 text-center">
                    <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="bi bi-file-earmark-text text-gray-300 text-xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-400">Belum ada artikel.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>


</x-admin.layouts.app>
