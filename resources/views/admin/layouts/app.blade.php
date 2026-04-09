<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel — SDN 1 Banjaran</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_sd.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_sd.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }

        /* ── Sidebar scrollbar ── */
        #admin-sidebar .sidebar-nav::-webkit-scrollbar { width: 3px; }
        #admin-sidebar .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        #admin-sidebar .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }

        /* ── Active nav item ── */
        .nav-active {
            background: linear-gradient(135deg, rgba(255,183,3,0.18) 0%, rgba(255,183,3,0.07) 100%);
            color: #FFB703 !important;
            border-left: 3px solid #FFB703;
        }
        .nav-active i { color: #FFB703 !important; }

        /* ── Sidebar section label line ── */
        .nav-section {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 16px 12px 6px;
        }
        .nav-section::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.07);
        }

        /* ── Toast slide-in ── */
        @keyframes toastIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
        .toast-enter { animation: toastIn 0.3s ease forwards; }

        /* ── Page fade-in ── */
        .page-content { animation: toastIn 0.25s ease; }

        /* ── Card hover lift ── */
        .card-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .card-lift:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,0,0,0.08); }
    </style>
</head>
<body class="bg-slate-100 font-sans antialiased"
    x-data="{
        sidebarOpen: false,
        hapusModal: { buka: false, url: '', label: '', csrf: '' }
    }"
    @buka-hapus-modal.window="hapusModal = { buka: true, url: $event.detail.url, label: $event.detail.label, csrf: '{{ csrf_token() }}' }">

    {{-- ────────────────────────────────────────────────────────────
         SIDEBAR OVERLAY (mobile)
    ──────────────────────────────────────────────────────────────── --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
         class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm lg:hidden" x-cloak></div>

    {{-- ────────────────────────────────────────────────────────────
         SIDEBAR
    ──────────────────────────────────────────────────────────────── --}}
    <aside id="admin-sidebar"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-30 w-64 text-white transform transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col select-none"
           style="background: #0f1f3d;">

        {{-- Brand -------------------------------------------------------- --}}
        <div class="flex items-center gap-3 px-5 py-5" style="border-bottom: 1px solid rgba(255,255,255,0.07);">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg"
                 style="background: linear-gradient(135deg, #FFB703 0%, #fb8c00 100%);">
                <i class="bi bi-mortarboard-fill text-white text-lg"></i>
            </div>
            <div class="min-w-0">
                <p class="font-extrabold text-sm leading-tight tracking-wide text-white">SDN 1 Banjaran</p>
                <p class="text-[11px] font-medium" style="color: rgba(255,255,255,0.4);">Admin Panel</p>
            </div>
        </div>

        {{-- Nav ---------------------------------------------------------- --}}
        <nav class="sidebar-nav flex-1 overflow-y-auto py-3 text-sm">

            @php
            $current = request()->route()->getName() ?? '';

            function navLink(string $route, string $icon, string $label, string $current): string {
                $href     = route($route);
                $isActive = str_starts_with($current, str_replace('admin.', '', $route)) || $current === $route;
                $base     = 'flex items-center gap-3 mx-3 px-3 py-2.5 rounded-lg transition-all duration-150 cursor-pointer ';
                $cls      = $isActive
                    ? $base . 'nav-active font-semibold'
                    : $base . 'hover:bg-white/5 font-medium text-white/60 hover:text-white/90';
                return "<a href=\"{$href}\" class=\"{$cls}\">
                    <i class=\"{$icon} text-base w-5 flex-shrink-0 text-center leading-none\"></i>
                    <span class=\"truncate text-[13px]\">{$label}</span>
                </a>";
            }
            @endphp

            {{-- Dashboard --}}
            <div class="nav-section">
                <span class="text-[9px] font-bold tracking-[0.12em] uppercase" style="color:rgba(255,255,255,0.3);">Beranda</span>
            </div>
            {!! navLink('admin.dashboard', 'bi bi-grid-1x2-fill', 'Dashboard', $current) !!}

            {{-- Konten --}}
            <div class="nav-section">
                <span class="text-[9px] font-bold tracking-[0.12em] uppercase" style="color:rgba(255,255,255,0.3);">Konten Utama</span>
            </div>
            {!! navLink('admin.hero-slides.index', 'bi bi-collection-play-fill', 'Hero Slides', $current) !!}
            {!! navLink('admin.announcement.edit', 'bi bi-megaphone-fill', 'Pengumuman', $current) !!}
            {!! navLink('admin.stats.index', 'bi bi-bar-chart-fill', 'Statistik', $current) !!}

            {{-- Akademik --}}
            <div class="nav-section">
                <span class="text-[9px] font-bold tracking-[0.12em] uppercase" style="color:rgba(255,255,255,0.3);">Akademik</span>
            </div>
            {!! navLink('admin.achievements.index', 'bi bi-trophy-fill', 'Prestasi', $current) !!}
            {!! navLink('admin.curriculum.index', 'bi bi-book-fill', 'Kurikulum', $current) !!}
            {!! navLink('admin.schedules.index', 'bi bi-calendar3', 'Jadwal', $current) !!}

            {{-- Kegiatan --}}
            <div class="nav-section">
                <span class="text-[9px] font-bold tracking-[0.12em] uppercase" style="color:rgba(255,255,255,0.3);">Kegiatan</span>
            </div>
            {!! navLink('admin.articles.index', 'bi bi-newspaper', 'Berita & Artikel', $current) !!}
            {!! navLink('admin.galleries.index', 'bi bi-images', 'Galeri Foto', $current) !!}
            {!! navLink('admin.extracurriculars.index', 'bi bi-lightning-charge-fill', 'Ekstrakurikuler', $current) !!}

            {{-- SDM --}}
            <div class="nav-section">
                <span class="text-[9px] font-bold tracking-[0.12em] uppercase" style="color:rgba(255,255,255,0.3);">Sumber Daya</span>
            </div>
            {!! navLink('admin.teachers.index', 'bi bi-person-video3', 'Data Guru', $current) !!}

            {{-- Pesan & Config --}}
            <div class="nav-section">
                <span class="text-[9px] font-bold tracking-[0.12em] uppercase" style="color:rgba(255,255,255,0.3);">Pesan & Konfigurasi</span>
            </div>
            @php $sidebarUnread = \App\Models\ContactMessage::unread()->count(); @endphp
            <a href="{{ route('admin.contact-messages.index') }}"
               class="flex items-center gap-3 mx-3 px-3 py-2.5 rounded-lg transition-all duration-150 cursor-pointer {{ str_starts_with($current, 'admin.contact-messages') ? 'nav-active font-semibold' : 'hover:bg-white/5 font-medium text-white/60 hover:text-white/90' }}">
                <i class="bi bi-envelope-fill text-base w-5 flex-shrink-0 text-center leading-none"></i>
                <span class="truncate text-[13px] flex-1">Pesan Masuk</span>
                @if($sidebarUnread > 0)
                <span class="text-[10px] font-bold bg-error text-white px-1.5 py-0.5 rounded-full leading-none">{{ $sidebarUnread }}</span>
                @endif
            </a>
            {!! navLink('admin.settings.school-profile', 'bi bi-building', 'Profil Sekolah', $current) !!}
            {!! navLink('admin.facilities.index', 'bi bi-building-gear', 'Edit Fasilitas', $current) !!}
            {!! navLink('admin.settings.vision-mission', 'bi bi-eye-fill', 'Visi & Misi', $current) !!}
            {!! navLink('admin.settings.principal', 'bi bi-person-badge-fill', 'Kepala Sekolah', $current) !!}
            {!! navLink('admin.settings.spmb', 'bi bi-backpack2-fill', 'SPMB / PPDB', $current) !!}
            {!! navLink('admin.settings.seo', 'bi bi-search', 'Pengaturan SEO', $current) !!}

            <div class="h-4"></div>
        </nav>

        {{-- Sidebar Footer ----------------------------------------------- --}}
        <div class="px-4 py-4" style="border-top: 1px solid rgba(255,255,255,0.07); background: rgba(0,0,0,0.25);">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-extrabold flex-shrink-0 shadow"
                     style="background: linear-gradient(135deg, #FFB703 0%, #fb8c00 100%); color: #0f1f3d;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] font-semibold text-white truncate leading-tight">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[11px] truncate" style="color:rgba(255,255,255,0.38);">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('home') }}" target="_blank"
                   class="flex-1 text-center text-[11px] font-medium py-2 rounded-lg transition-colors flex items-center justify-center gap-1"
                   style="background:rgba(255,255,255,0.06); color:rgba(255,255,255,0.5);"
                   onmouseover="this.style.background='rgba(255,255,255,0.12)';this.style.color='rgba(255,255,255,0.9)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.06)';this.style.color='rgba(255,255,255,0.5)'">
                    <i class="bi bi-globe2"></i> Lihat Site
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full text-[11px] font-medium py-2 rounded-lg transition-colors flex items-center justify-center gap-1"
                            style="background:rgba(255,255,255,0.06); color:rgba(255,255,255,0.5);"
                            onmouseover="this.style.background='rgba(239,68,68,0.15)';this.style.color='#f87171'"
                            onmouseout="this.style.background='rgba(255,255,255,0.06)';this.style.color='rgba(255,255,255,0.5)'">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ────────────────────────────────────────────────────────────
         MAIN WRAPPER
    ──────────────────────────────────────────────────────────────── --}}
    <div class="lg:ml-64 min-h-screen flex flex-col">

        {{-- ── TOP BAR ─────────────────────────────────────────────── --}}
        <header class="sticky top-0 z-10" style="background:#fff; border-bottom: 1px solid #e8ecf0; box-shadow: 0 1px 4px rgba(0,0,0,0.05);">
            <div class="flex items-center h-[60px] px-4 lg:px-6 gap-3">

                {{-- Mobile hamburger --}}
                <button @click="sidebarOpen = !sidebarOpen"
                        class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors flex-shrink-0">
                    <i class="bi bi-list text-xl leading-none"></i>
                </button>

                {{-- Mobile brand --}}
                <div class="flex items-center gap-2 lg:hidden flex-shrink-0">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                         style="background:linear-gradient(135deg,#FFB703,#fb8c00);">
                        <i class="bi bi-mortarboard-fill text-white text-xs"></i>
                    </div>
                    <span class="text-sm font-bold text-gray-700">Admin Panel</span>
                </div>

                {{-- Spacer --}}
                <div class="flex-1"></div>

                {{-- Right actions --}}
                <div class="flex items-center gap-1">
                    {{-- Lihat Website --}}
                    <a href="{{ route('home') }}" target="_blank"
                       class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 hover:text-primary hover:bg-primary/5 px-3 py-2 rounded-lg transition-colors">
                        <i class="bi bi-globe2 text-sm"></i>
                        <span>Lihat Website</span>
                    </a>

                    {{-- Notification Bell --}}
                    @php $topbarUnread = \App\Models\ContactMessage::unread()->count(); @endphp
                    <a href="{{ route('admin.contact-messages.index') }}"
                       class="relative p-2 rounded-lg transition-colors {{ $topbarUnread > 0 ? 'text-primary bg-primary/5 hover:bg-primary/10' : 'text-gray-400 hover:text-gray-600 hover:bg-gray-100' }}">
                        <i class="bi bi-bell{{ $topbarUnread > 0 ? '-fill' : '' }} text-lg leading-none"></i>
                        @if($topbarUnread > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-[18px] h-[18px] bg-error text-white text-[9px] font-extrabold rounded-full flex items-center justify-center leading-none shadow-sm">
                            {{ $topbarUnread > 9 ? '9+' : $topbarUnread }}
                        </span>
                        @endif
                    </a>

                    {{-- Divider --}}
                    <div class="hidden sm:block w-px h-7 bg-gray-200 mx-1"></div>

                    {{-- User chip --}}
                    <div class="hidden sm:flex items-center gap-2.5 pl-1">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-extrabold flex-shrink-0 shadow-sm"
                             style="background:linear-gradient(135deg,#FFB703,#fb8c00);color:#0f1f3d;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-gray-800 leading-tight">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-[10px] text-gray-400 leading-none mt-0.5">{{ now()->translatedFormat('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- ── PAGE CONTENT ────────────────────────────────────────── --}}
        <main class="flex-1 p-4 lg:p-6 page-content">

            {{-- Flash: success --}}
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-cloak
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="toast-enter mb-5 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl shadow">
                <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-check-circle-fill text-emerald-500 text-lg"></i>
                </div>
                <span class="text-sm font-medium flex-1">{{ session('success') }}</span>
                <button @click="show = false"
                        class="text-emerald-400 hover:text-emerald-600 p-1.5 rounded-lg hover:bg-emerald-100 transition-colors">
                    <i class="bi bi-x-lg text-sm leading-none"></i>
                </button>
            </div>
            @endif

            {{-- Flash: error --}}
            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-cloak
                 x-init="setTimeout(() => show = false, 6000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="toast-enter mb-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl shadow">
                <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-exclamation-circle-fill text-red-500 text-lg"></i>
                </div>
                <span class="text-sm font-medium flex-1">{{ session('error') }}</span>
                <button @click="show = false"
                        class="text-red-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-100 transition-colors">
                    <i class="bi bi-x-lg text-sm leading-none"></i>
                </button>
            </div>
            @endif

            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="px-6 py-4 text-center text-[11px] text-gray-400 border-t border-gray-200/70">
            &copy; {{ date('Y') }} Admin Panel &mdash; SDN 1 Banjaran. All rights reserved.
        </footer>
    </div>

    {{-- ────────────────────────────────────────────────────────────
         GLOBAL DELETE MODAL
    ──────────────────────────────────────────────────────────────── --}}
    <div x-show="hapusModal.buka" x-cloak
         class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="hapusModal.buka = false"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl max-w-sm w-full p-7 z-10"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            {{-- Icon --}}
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5"
                 style="background:linear-gradient(135deg,#fee2e2,#fecaca);">
                <i class="bi bi-trash3-fill text-red-500 text-2xl"></i>
            </div>
            <h3 class="text-center font-extrabold text-gray-900 text-lg mb-1">Hapus Data?</h3>
            <p class="text-center text-sm text-gray-500 mb-2">Anda akan menghapus:</p>
            <div class="bg-gray-50 rounded-xl px-4 py-3 mb-4 text-center">
                <p class="text-sm font-semibold text-gray-800 line-clamp-2" x-text="hapusModal.label"></p>
            </div>
            <p class="text-center text-xs text-red-500 mb-6 flex items-center justify-center gap-1.5">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Data yang dihapus tidak dapat dikembalikan.
            </p>
            <div class="flex gap-3">
                <button @click="hapusModal.buka = false"
                        class="flex-1 px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm rounded-xl transition-colors">
                    Batal
                </button>
                <form :action="hapusModal.url" method="POST" class="flex-1" @submit="hapusModal.buka = false">
                    <input type="hidden" name="_token" :value="hapusModal.csrf">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit"
                            class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-xl transition-colors shadow-sm">
                        <i class="bi bi-trash3-fill mr-1.5"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
