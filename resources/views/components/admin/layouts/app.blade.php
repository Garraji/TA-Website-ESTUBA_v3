<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@isset($title){{ $title }} – @endisset Admin · SDN 1 Banjaran</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_sd.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_sd.png') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        [x-cloak] { display: none !important; }

        /* Sidebar scrollbar */
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 99px; }

        /* Nav item */
        .nav-item {
            display: flex; align-items: center; gap: 9px;
            margin: 1px 8px; padding: 7px 9px;
            border-radius: 10px; font-size: 12.5px; font-weight: 500;
            color: rgba(255,255,255,0.52);
            transition: background 0.13s, color 0.13s, border-color 0.13s;
            border-left: 2px solid transparent;
            cursor: pointer; text-decoration: none;
        }
        .nav-item:hover { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.9); }
        .nav-item.active {
            background: rgba(255,255,255,0.12); color: #fff; font-weight: 600;
            border-left-color: #FFB703;
        }
        .nav-icon {
            width: 28px; height: 28px; border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 13px;
            background: rgba(255,255,255,0.07);
            transition: background 0.13s;
        }
        .nav-item.active .nav-icon { background: rgba(255,183,3,0.2); color: #FFB703; }
        .nav-item:hover .nav-icon  { background: rgba(255,255,255,0.11); }

        /* Section divider */
        .nav-section {
            display: flex; align-items: center; gap: 7px;
            margin: 13px 10px 3px;
        }
        .nav-section::before, .nav-section::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(255,255,255,0.08);
        }
        .nav-section span {
            font-size: 8.5px; font-weight: 700; letter-spacing: 0.13em;
            text-transform: uppercase; color: rgba(255,255,255,0.25);
            white-space: nowrap;
        }

        /* Card hover lift */
        .card-lift { transition: transform 0.18s ease, box-shadow 0.18s ease; }
        .card-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(45,104,196,0.13) !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background:#eef3fb; min-height:100vh;"
    x-data="{ sidebarOpen: window.innerWidth >= 1024, hapusModal: { buka: false, url: '', label: '', csrf: '' } }"
    @buka-hapus-modal.window="hapusModal = { buka: true, url: $event.detail.url, label: $event.detail.label, csrf: '{{ csrf_token() }}' }">

    {{-- ═══════════════ SIDEBAR ═══════════════ --}}
    <aside class="fixed top-0 left-0 h-full w-[15.5rem] z-50 flex flex-col select-none
                  transform transition-transform duration-300"
           style="background: linear-gradient(170deg, #0d1b3e 0%, #0f2460 60%, #162f7a 100%);
                  box-shadow: 4px 0 24px rgba(13,27,62,0.35);"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-4 py-4"
             style="border-bottom: 1px solid rgba(255,255,255,0.07);">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg"
                 style="background: linear-gradient(135deg, #FFB703 0%, #f07c00 100%);">
                <i class="bi bi-mortarboard-fill text-white" style="font-size:17px;"></i>
            </div>
            <div class="min-w-0">
                <p class="font-extrabold text-white leading-tight" style="font-size:13px;">SDN 1 Banjaran</p>
                <p style="font-size:10px; color:rgba(255,183,3,0.65); font-weight:600; letter-spacing:0.04em;">Admin Panel</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="sidebar-scroll flex-1 overflow-y-auto py-2">
            @php
                $cur = request()->route()?->getName() ?? '';
                if (!function_exists('sidebarIsActive')) {
                    function sidebarIsActive(string $prefix, string $cur): bool {
                        return str_starts_with($cur, $prefix) || $cur === $prefix;
                    }
                }
            @endphp

            <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ $cur === 'admin.dashboard' ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>
                <span>Dashboard</span>
            </a>

            <div class="nav-section"><span>Konten Publik</span></div>

            <a href="{{ route('admin.hero-slides.index') }}"
               class="nav-item {{ sidebarIsActive('admin.hero-slides', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-collection-play-fill"></i></span>
                <span>Hero Slides</span>
            </a>
            <a href="{{ route('admin.announcement.edit') }}"
               class="nav-item {{ sidebarIsActive('admin.announcement', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-megaphone-fill"></i></span>
                <span>Pengumuman</span>
            </a>
            <a href="{{ route('admin.stats.index') }}"
               class="nav-item {{ sidebarIsActive('admin.stats', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-bar-chart-fill"></i></span>
                <span>Statistik</span>
            </a>
            <a href="{{ route('admin.achievements.index') }}"
               class="nav-item {{ sidebarIsActive('admin.achievements', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-trophy-fill"></i></span>
                <span>Prestasi</span>
            </a>
            <a href="{{ route('admin.articles.index') }}"
               class="nav-item {{ sidebarIsActive('admin.articles', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-newspaper"></i></span>
                <span>Artikel / Berita</span>
            </a>
            <a href="{{ route('admin.galleries.index') }}"
               class="nav-item {{ sidebarIsActive('admin.galleries', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-images"></i></span>
                <span>Galeri</span>
            </a>

            <div class="nav-section"><span>Sekolah</span></div>

            <a href="{{ route('admin.teachers.index') }}"
               class="nav-item {{ sidebarIsActive('admin.teachers', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-person-video3"></i></span>
                <span>Guru &amp; Staf</span>
            </a>
            <a href="{{ route('admin.curriculum.index') }}"
               class="nav-item {{ sidebarIsActive('admin.curriculum', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-book-half"></i></span>
                <span>Kurikulum</span>
            </a>
            <a href="{{ route('admin.schedules.index') }}"
               class="nav-item {{ sidebarIsActive('admin.schedules', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-calendar3-week-fill"></i></span>
                <span>Jadwal Pelajaran</span>
            </a>
            <a href="{{ route('admin.extracurriculars.index') }}"
               class="nav-item {{ sidebarIsActive('admin.extracurriculars', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-lightning-charge-fill"></i></span>
                <span>Ekstrakurikuler</span>
            </a>
            <a href="{{ route('admin.facilities.index') }}"
               class="nav-item {{ sidebarIsActive('admin.facilities', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-building-gear"></i></span>
                <span>Fasilitas</span>
            </a>

            <div class="nav-section"><span>Pesan &amp; Pengaturan</span></div>

            @php $unreadCount = \App\Models\ContactMessage::unread()->count(); @endphp
            <a href="{{ route('admin.contact-messages.index') }}"
               class="nav-item {{ sidebarIsActive('admin.contact-messages', $cur) ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-envelope-fill"></i></span>
                <span class="flex-1">Pesan Masuk</span>
                @if($unreadCount > 0)
                <span style="font-size:9px;font-weight:700;background:#ef4444;color:#fff;padding:1px 5px;border-radius:99px;flex-shrink:0;">
                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
                @endif
            </a>
            <a href="{{ route('admin.settings.school-profile') }}"
               class="nav-item {{ $cur === 'admin.settings.school-profile' ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-building-fill"></i></span>
                <span>Profil Sekolah</span>
            </a>
            <a href="{{ route('admin.settings.vision-mission') }}"
               class="nav-item {{ $cur === 'admin.settings.vision-mission' ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-eye-fill"></i></span>
                <span>Visi &amp; Misi</span>
            </a>
            <a href="{{ route('admin.settings.principal') }}"
               class="nav-item {{ $cur === 'admin.settings.principal' ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-person-badge-fill"></i></span>
                <span>Kepala Sekolah</span>
            </a>
            <a href="{{ route('admin.settings.spmb') }}"
               class="nav-item {{ $cur === 'admin.settings.spmb' ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-backpack2-fill"></i></span>
                <span>SPMB / PPDB</span>
            </a>
            <div class="h-3"></div>
        </nav>

        {{-- User Footer --}}
        <div class="px-3 py-3 flex-shrink-0"
             style="border-top:1px solid rgba(255,255,255,0.07); background:rgba(0,0,0,0.2);">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-extrabold flex-shrink-0 shadow"
                     style="background:linear-gradient(135deg,#FFB703,#f07c00);color:#0d1b3e;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white font-semibold truncate" style="font-size:12px;">{{ auth()->user()->name }}</p>
                    <p class="truncate" style="font-size:10px;color:rgba(255,255,255,0.35);">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                    @csrf
                    <button type="submit" title="Logout"
                            class="w-8 h-8 rounded-lg flex items-center justify-center"
                            style="color:rgba(255,255,255,0.35); transition:background 0.15s,color 0.15s;"
                            onmouseover="this.style.background='rgba(239,68,68,0.16)';this.style.color='#f87171'"
                            onmouseout="this.style.background='transparent';this.style.color='rgba(255,255,255,0.35)'">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Sidebar backdrop (mobile) --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/55 backdrop-blur-sm z-40 lg:hidden"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    </div>

    {{-- ═══════════════ MAIN AREA ═══════════════ --}}
    <div class="lg:pl-[15.5rem] min-h-screen flex flex-col">

        {{-- Topbar --}}
        <header class="sticky top-0 z-30 flex items-center gap-3 px-4 md:px-6"
                style="height:58px; background:#fff;
                       border-bottom:1px solid #dce6f5;
                       box-shadow:0 2px 16px rgba(45,104,196,0.07);">

            <button @click="sidebarOpen = !sidebarOpen"
                    class="w-9 h-9 flex items-center justify-center rounded-xl transition text-slate-500 hover:bg-slate-100 lg:hidden">
                <i class="bi bi-list text-xl"></i>
            </button>

            {{-- Breadcrumb --}}
            <div class="hidden sm:flex items-center gap-2 text-sm flex-1 min-w-0">
                <span class="font-semibold" style="color:#2D68C4;">Admin</span>
                <i class="bi bi-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-600 font-medium truncate">
                    @php
                        $rn = request()->route()?->getName() ?? '';
                        $bc = match(true) {
                            str_contains($rn, 'dashboard')        => 'Dashboard',
                            str_contains($rn, 'hero-slides')      => 'Hero Slides',
                            str_contains($rn, 'announcement')     => 'Pengumuman',
                            str_contains($rn, 'stats')            => 'Statistik',
                            str_contains($rn, 'achievements')     => 'Prestasi',
                            str_contains($rn, 'articles')         => 'Artikel / Berita',
                            str_contains($rn, 'gallery-photos')   => 'Galeri',
                            str_contains($rn, 'galleries')        => 'Galeri',
                            str_contains($rn, 'teachers')         => 'Guru & Staf',
                            str_contains($rn, 'curriculum')       => 'Kurikulum',
                            str_contains($rn, 'schedules')        => 'Jadwal Pelajaran',
                            str_contains($rn, 'extracurriculars') => 'Ekstrakurikuler',
                            str_contains($rn, 'facilities')       => 'Fasilitas',
                            str_contains($rn, 'contact-messages') => 'Pesan Masuk',
                            str_contains($rn, 'school-profile')   => 'Profil Sekolah',
                            str_contains($rn, 'vision-mission')   => 'Visi & Misi',
                            str_contains($rn, 'principal')        => 'Kepala Sekolah',
                            str_contains($rn, 'spmb')             => 'SPMB / PPDB',
                            default                                => 'Pengaturan',
                        };
                    @endphp
                    {{ $bc }}
                </span>
            </div>

            <div class="flex items-center gap-2 ml-auto flex-shrink-0">
                <a href="{{ route('home') }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1.5 text-sm font-medium px-3.5 py-2 rounded-xl transition"
                   style="color:#2D68C4; background:#eef3fb;"
                   onmouseover="this.style.background='#dce8f8'" onmouseout="this.style.background='#eef3fb'">
                    <i class="bi bi-globe2 text-sm"></i>
                    <span>Lihat Website</span>
                </a>
                <div class="flex items-center gap-2 pl-3" style="border-left:1px solid #e2e8f0;">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-extrabold shadow-sm flex-shrink-0"
                         style="background:linear-gradient(135deg,#2D68C4,#1a4a9c);color:#fff;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="hidden md:block text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Flash alerts --}}
        <div class="px-4 md:px-6 pt-5 space-y-2.5">
            @if(session('success'))
            <div class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium"
                 style="background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d;
                        box-shadow:0 2px 8px rgba(16,185,129,0.08);">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:#dcfce7;">
                    <i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:13px;"></i>
                </div>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium"
                 style="background:#fff1f2; border:1px solid #fecdd3; color:#b91c1c;
                        box-shadow:0 2px 8px rgba(239,68,68,0.08);">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:#ffe4e6;">
                    <i class="bi bi-exclamation-circle-fill" style="color:#dc2626;font-size:13px;"></i>
                </div>
                {{ session('error') }}
            </div>
            @endif
        </div>

        {{-- Page content --}}
        <main class="flex-1 px-4 md:px-6 pt-5 pb-10">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <div class="px-6 py-3 flex items-center justify-between flex-wrap gap-2"
             style="border-top:1px solid #dce6f5; background:#f4f8ff;">
            <p style="font-size:11.5px; color:#94a3b8;">
                &copy; {{ date('Y') }} <span class="font-semibold" style="color:#2D68C4;">SDN 1 Banjaran</span>. Admin Panel.
            </p>
            <p style="font-size:11px; color:#cbd5e1;">Laravel · Tailwind · Alpine</p>
        </div>
    </div>

    {{-- ═══════════════ DELETE MODAL ═══════════════ --}}
    <div x-show="hapusModal.buka" x-cloak
         class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="hapusModal.buka = false"></div>
        <div class="relative bg-white rounded-3xl max-w-sm w-full p-7 z-10"
             style="box-shadow:0 28px 64px rgba(0,0,0,0.2);"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5"
                 style="background:linear-gradient(135deg,#fee2e2,#fecaca);">
                <i class="bi bi-trash3-fill text-red-500 text-2xl"></i>
            </div>
            <h3 class="text-center font-extrabold text-gray-900 text-lg mb-1">Hapus Data?</h3>
            <p class="text-center text-sm text-gray-500 mb-2">Anda akan menghapus:</p>
            <div class="rounded-xl px-4 py-3 mb-4 text-center"
                 style="background:#f8fafc; border:1px solid #e2e8f0;">
                <p class="text-sm font-semibold text-gray-800 line-clamp-2" x-text="hapusModal.label"></p>
            </div>
            <p class="text-center text-xs text-red-500 mb-6 flex items-center justify-center gap-1.5">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Data yang dihapus tidak dapat dikembalikan.
            </p>
            <div class="flex gap-3">
                <button @click="hapusModal.buka = false"
                        class="flex-1 px-4 py-3 font-semibold text-sm rounded-xl transition"
                        style="background:#f1f5f9;color:#475569;"
                        onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                    Batal
                </button>
                <form :action="hapusModal.url" method="POST" class="flex-1" @submit="hapusModal.buka = false">
                    <input type="hidden" name="_token" :value="hapusModal.csrf">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit"
                            class="w-full px-4 py-3 text-white font-semibold text-sm rounded-xl transition-all shadow"
                            style="background:linear-gradient(135deg,#ef4444,#dc2626);"
                            onmouseover="this.style.filter='brightness(1.08)'" onmouseout="this.style.filter='none'">
                        <i class="bi bi-trash3-fill mr-1.5"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
