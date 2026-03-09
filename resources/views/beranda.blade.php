@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Portal Layanan Sistem Informasi Terpadu SMKN 1 Limboto — Akses E-Raport, LMS, Dapodik, dan PeKaeL dengan mudah.')

@section('content')

    {{-- ======== HERO SECTION ======== --}}
    <section class="hero-section" id="layanan">
        {{-- Decorative Elements --}}
        <div class="absolute top-1/4 left-10 w-64 h-64 rounded-full bg-white/[0.02] blur-3xl"
            style="animation: float 8s ease-in-out infinite;"></div>
        <div class="absolute bottom-1/4 right-10 w-80 h-80 rounded-full bg-red-500/[0.04] blur-3xl"
            style="animation: float 10s ease-in-out infinite 2s;"></div>
        <div class="absolute top-20 right-1/4 w-40 h-40 rounded-full bg-white/[0.015] blur-2xl"
            style="animation: float 6s ease-in-out infinite 1s;"></div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-0">
            <div class="text-center mb-12 lg:mb-16">
                {{-- School Badge --}}
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/[0.08] border border-white/[0.12] rounded-full mb-6 backdrop-blur-sm">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-white/70 text-sm font-medium">Portal Aktif — {{ $profil_title ?? 'SMKN 1 Limboto' }}</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.1] mb-5 tracking-tight">
                    {{ $hero_title ?? 'Portal Layanan Sistem Informasi' }}
                </h1>

                <p class="text-lg text-white/50 max-w-2xl mx-auto leading-relaxed">
                    {{ $hero_subtitle ?? 'Akses seluruh layanan digital SMKN 1 Limboto dalam satu platform terpadu. Temukan panduan lengkap dan akses cepat ke setiap layanan.' }}
                </p>
            </div>

            {{-- ======== SERVICE CARDS GRID ======== --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5 max-w-5xl mx-auto">

                @foreach($layananList as $index => $item)
                    @php
                        $colors = [
                            'blue' => ['bg' => 'bg-blue-500/20', 'text' => 'text-blue-300', 'border' => 'border-blue-400/20'],
                            'green' => ['bg' => 'bg-emerald-500/20', 'text' => 'text-emerald-300', 'border' => 'border-emerald-400/20'],
                            'amber' => ['bg' => 'bg-amber-500/20', 'text' => 'text-amber-300', 'border' => 'border-amber-400/20'],
                            'purple' => ['bg' => 'bg-purple-500/20', 'text' => 'text-purple-300', 'border' => 'border-purple-400/20'],
                        ];
                        $c = $colors[$item['color']] ?? $colors['blue'];
                    @endphp

                    <a href="{{ route('layanan.detail', $item['slug']) }}"
                        class="service-card reveal reveal-delay-{{ $index + 1 }}">

                        <div class="service-card-icon {{ $c['bg'] }} border {{ $c['border'] }}">
                            @if($item['icon'] === 'chart')
                                <svg class="w-6 h-6 {{ $c['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                </svg>
                            @elseif($item['icon'] === 'book')
                                <svg class="w-6 h-6 {{ $c['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            @elseif($item['icon'] === 'database')
                                <svg class="w-6 h-6 {{ $c['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                                </svg>
                            @elseif($item['icon'] === 'briefcase')
                                <svg class="w-6 h-6 {{ $c['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            @endif
                        </div>

                        <h3 class="text-white font-bold text-lg mb-1">{{ $item['name'] }}</h3>
                        <p class="text-white/40 text-xs font-medium mb-3 uppercase tracking-wider">{{ $item['tagline'] }}</p>
                        <p class="text-white/55 text-sm leading-relaxed mb-4">{{ Str::limit($item['description'], 80) }}</p>

                        <div
                            class="flex items-center gap-1.5 text-white/60 text-sm font-medium group-hover:text-white transition-colors">
                            <span>Lihat Detail</span>
                            <svg class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </a>
                @endforeach

            </div>

            {{-- Quick Stats below cards --}}
            <div class="flex flex-wrap items-center justify-center gap-8 lg:gap-14 mt-14 text-center">
                <div>
                    <div class="text-2xl font-bold text-white">4</div>
                    <div class="text-white/40 text-xs font-medium mt-1 uppercase tracking-wider">Layanan Aktif</div>
                </div>
                <div class="w-px h-8 bg-white/10 hidden sm:block"></div>
                <div>
                    <div class="text-2xl font-bold text-white">3</div>
                    <div class="text-white/40 text-xs font-medium mt-1 uppercase tracking-wider">Platform Terintegrasi</div>
                </div>
                <div class="w-px h-8 bg-white/10 hidden sm:block"></div>
                <div>
                    <div class="text-2xl font-bold text-white">24/7</div>
                    <div class="text-white/40 text-xs font-medium mt-1 uppercase tracking-wider">Akses Online</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======== PROFIL SEKOLAH ======== --}}
    <section class="py-20 lg:py-28 bg-white" id="profil">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-14 reveal">
                <span class="section-badge mb-4">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                    </svg>
                    Profil Singkat
                </span>
                <h2 class="section-title mb-4">{{ $profil_title ?? 'SMKN 1 Limboto' }}</h2>
                <p class="section-subtitle mx-auto">
                    {{ $profil_subtitle ?? 'Sekolah Menengah Kejuruan yang berkomitmen mencetak lulusan berkompeten dan siap kerja.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- Visi --}}
                <div class="profile-card reveal reveal-delay-1">
                    <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Visi</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Menjadi lembaga pendidikan kejuruan unggulan yang menghasilkan lulusan berkarakter, berkompeten, dan
                        berdaya saing di era digital dan global.
                    </p>
                </div>

                {{-- Misi --}}
                <div class="profile-card reveal reveal-delay-2">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Misi</h3>
                    <ul class="text-gray-500 text-sm leading-relaxed space-y-2">
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-2 flex-shrink-0"></span>
                            <span>Menyelenggarakan pendidikan berbasis teknologi informasi</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-2 flex-shrink-0"></span>
                            <span>Mengembangkan kemitraan dengan dunia usaha dan industri</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-2 flex-shrink-0"></span>
                            <span>Membentuk karakter peserta didik yang berintegritas</span>
                        </li>
                    </ul>
                </div>

                {{-- Keunggulan --}}
                <div class="profile-card reveal reveal-delay-3 md:col-span-2 lg:col-span-1">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.562.562 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Keunggulan</h3>
                    <ul class="text-gray-500 text-sm leading-relaxed space-y-2">
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 flex-shrink-0"></span>
                            <span>Fasilitas laboratorium lengkap dan modern</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 flex-shrink-0"></span>
                            <span>Teaching Factory dengan mitra industri ternama</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 flex-shrink-0"></span>
                            <span>Sistem informasi digital terintegrasi</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ======== STATISTIK ======== --}}
    <section class="py-16 lg:py-20 bg-surface-alt">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                <div class="stat-card reveal reveal-delay-1">
                    <div class="stat-number" data-counter="1200" data-suffix="+">0</div>
                    <div class="text-gray-500 text-sm font-medium mt-2">Siswa Aktif</div>
                </div>
                <div class="stat-card reveal reveal-delay-2">
                    <div class="stat-number" data-counter="85" data-suffix="+">0</div>
                    <div class="text-gray-500 text-sm font-medium mt-2">Tenaga Pendidik</div>
                </div>
                <div class="stat-card reveal reveal-delay-3">
                    <div class="stat-number" data-counter="9">0</div>
                    <div class="text-gray-500 text-sm font-medium mt-2">Kompetensi Keahlian</div>
                </div>
                <div class="stat-card reveal reveal-delay-4">
                    <div class="stat-number" data-counter="50" data-suffix="+">0</div>
                    <div class="text-gray-500 text-sm font-medium mt-2">Mitra Industri</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======== BERITA & KEGIATAN ======== --}}
    <section class="py-20 lg:py-28 bg-white" id="berita">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12 reveal">
                <div>
                    <span class="section-badge mb-4">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5" />
                        </svg>
                        Berita & Kegiatan
                    </span>
                    <h2 class="section-title">Informasi Terbaru</h2>
                </div>
                <a href="#" class="btn-outline text-sm flex-shrink-0 self-start sm:self-auto">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- News 1 --}}
                <div class="news-card reveal reveal-delay-1">
                    <div class="news-card-image"
                        style="background: linear-gradient(135deg, #FE0002 0%, #CC0001 100%); display:flex; align-items:center; justify-content:center;">
                        <svg class="w-16 h-16 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span
                                class="text-xs font-semibold text-primary bg-red-50 px-2.5 py-1 rounded-full">Akademik</span>
                            <span class="text-xs text-gray-400">28 Feb 2026</span>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 leading-snug">Peluncuran Sistem E-Raport Semester Genap
                            Tahun Ajaran 2025/2026</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Sistem E-Raport telah diperbarui dengan fitur baru
                            untuk memudahkan proses penilaian semester genap.</p>
                    </div>
                </div>

                {{-- News 2 --}}
                <div class="news-card reveal reveal-delay-2">
                    <div class="news-card-image"
                        style="background: linear-gradient(135deg, #059669 0%, #047857 100%); display:flex; align-items:center; justify-content:center;">
                        <svg class="w-16 h-16 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span
                                class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">PKL</span>
                            <span class="text-xs text-gray-400">25 Feb 2026</span>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 leading-snug">Penerjunan PKL Gelombang II ke 25 Perusahaan
                            Mitra</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Sebanyak 200 siswa kelas XI resmi diterjunkan ke
                            lokasi PKL di berbagai perusahaan mitra industri.</p>
                    </div>
                </div>

                {{-- News 3 --}}
                <div class="news-card reveal reveal-delay-3">
                    <div class="news-card-image"
                        style="background: linear-gradient(135deg, #7C3AED 0%, #6D28D9 100%); display:flex; align-items:center; justify-content:center;">
                        <svg class="w-16 h-16 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span
                                class="text-xs font-semibold text-purple-600 bg-purple-50 px-2.5 py-1 rounded-full">Teknologi</span>
                            <span class="text-xs text-gray-400">20 Feb 2026</span>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 leading-snug">Workshop Digitalisasi Pendidikan bagi Guru dan
                            Tenaga Kependidikan</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Pelatihan penggunaan platform LMS dan tools digital
                            untuk meningkatkan kualitas pembelajaran.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ======== FAB & MODAL PUSAT BANTUAN ======== --}}
    <!-- Floating Action Button -->
    <button id="fab-bantuan" class="fixed bottom-8 right-8 z-50 w-16 h-16 bg-red-600 hover:bg-red-700 text-white rounded-full shadow-lg shadow-red-500/40 flex items-center justify-center transition-transform hover:scale-110 focus:outline-none focus:ring-4 focus:ring-red-200 group">
        <svg class="w-7 h-7 transform group-hover:-rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
    </button>

    <!-- Modal Overlay -->
    <div id="modal-bantuan" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity opacity-0 duration-300" onclick="closeModal()" id="modal-backdrop"></div>
        
        <div class="absolute bottom-0 sm:top-1/2 left-1/2 transform -translate-x-1/2 sm:-translate-y-1/2 w-full sm:w-[500px] max-h-[85vh] bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl flex flex-col transition-all duration-300 translate-y-full sm:translate-y-4 opacity-0" id="modal-content">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-surface-alt rounded-t-3xl sm:rounded-t-3xl">
                <div>
                    <h3 class="font-bold text-gray-900 text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Pusat Bantuan & Layanan IT
                    </h3>
                </div>
                <button onclick="closeModal()" class="p-2 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Modal Tabs -->
            <div class="flex border-b border-gray-100 px-6 pt-2 bg-surface-alt">
                <button onclick="switchTab('lapor')" id="tab-lapor" class="flex-1 pb-3 text-sm font-bold text-red-600 border-b-2 border-red-600 transition-colors">Lapor Kendala</button>
                <button onclick="switchTab('suara')" id="tab-suara" class="flex-1 pb-3 text-sm font-bold text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors">Papan Suara</button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="overflow-y-auto p-6 scrollbar-hide flex-1">
                <!-- Session Alerts -->
                @if(session('incident_success') || session('suggestion_success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <div>
                            <p class="text-emerald-800 text-sm font-bold">Berhasil!</p>
                            <p class="text-emerald-700 text-xs mt-0.5">{{ session('incident_success') ?? session('suggestion_success') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Form Lapor Kendala -->
                <div id="form-lapor" class="space-y-6 flex flex-col items-stretch">
                    <div class="text-center mb-6">
                        <p class="text-xs text-gray-500">Sistem bermasalah? Laporkan kendala teknis Anda di sini.</p>
                    </div>
                    <form action="{{ route('incidents.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" required placeholder="Budi Santoso" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Peran</label>
                                <select name="role" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                                    <option value="" disabled selected>Pilih...</option>
                                    <option value="Siswa">Siswa</option>
                                    <option value="Guru">Guru/Staff</option>
                                    <option value="Orang Tua">Orang Tua</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas/NIP (Opsional)</label>
                                <input type="text" name="class_nip" placeholder="Contoh: XII TKJ 1" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Layanan Bermasalah</label>
                                <select name="service_name" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                                    <option value="" disabled selected>Pilih Layanan...</option>
                                    @foreach($layananList as $srv)
                                        <option value="{{ $srv->name }}">{{ $srv->name }}</option>
                                    @endforeach
                                    <option value="Jaringan Internet Sekolah">Jaringan Internet Sekolah</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Kendala</label>
                            <select name="category" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                                <option value="" disabled selected>Pilih...</option>
                                <option value="Lupa Password / Sulit Login">Lupa Password / Sulit Login</option>
                                <option value="Web Error / Tidak Bisa Diakses">Web Error / Tidak Bisa Diakses</option>
                                <option value="Kendala Jaringan">Kendala Jaringan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Kendala</label>
                            <textarea name="description" required rows="3" placeholder="Jelaskan detail kendala..." class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm"></textarea>
                        </div>

                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-all shadow-md">
                            Kirim Laporan
                        </button>
                    </form>
                </div>

                <!-- Form Papan Suara -->
                <div id="form-suara" class="space-y-6 hidden flex-col items-stretch">
                    <div class="text-center mb-6">
                        <p class="text-xs text-gray-500">Sampaikan aspirasi dan masukan Anda untuk layanan IT sekolah.</p>
                    </div>
                    <form action="{{ route('suggestions.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Topik Saran</label>
                            <input type="text" name="title" required placeholder="Contoh: Usul Penambahan Bandwidth" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Detail Saran</label>
                            <textarea name="description" required rows="3" placeholder="Jelaskan masukan Anda..." class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"></textarea>
                        </div>

                        <div class="space-y-2" id="sender-details">
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Identitas Pengirim (Opsional)</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <input type="text" name="name" id="sug_name" placeholder="Nama Lengkap" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>
                                <div>
                                    <input type="text" name="class_nip" id="sug_class" placeholder="Kelas/Jabatan" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2 pt-1 pb-1">
                            <input type="checkbox" name="is_anonymous" id="is_anon" value="1" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500" onchange="document.getElementById('sender-details').classList.toggle('opacity-50', this.checked); document.getElementById('sug_name').disabled = this.checked; document.getElementById('sug_class').disabled = this.checked;">
                            <label for="is_anon" class="text-xs font-semibold text-gray-700 cursor-pointer">Kirimkan sebagai Anonim (Rahasia)</label>
                        </div>

                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition-all shadow-md">
                            Kirim Saran
                        </button>
                    </form>
                    
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="text-xs font-bold text-gray-800 mb-3 uppercase tracking-wider">Saran Pilihan Komunitas</h4>
                        <div class="space-y-3 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                            @forelse($suggestions as $suggestion)
                                <div class="bg-white p-3.5 rounded-xl border border-gray-100 shadow-sm flex gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xs shrink-0">
                                        {{ $suggestion->is_anonymous ? '?' : strtoupper(substr($suggestion->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <p class="text-xs font-bold text-gray-900">{{ $suggestion->is_anonymous ? 'Anonim' : $suggestion->name }}</p>
                                            <span class="text-[9px] text-gray-400">{{ $suggestion->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-xs font-bold text-gray-800">{{ $suggestion->title }}</p>
                                        <p class="text-[11px] text-gray-500 leading-snug mt-1">{{ Str::limit($suggestion->description, 60) }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-500">Belum ada saran ditampilkan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script for Modal & Tabs -->
    <script>
        const fab = document.getElementById('fab-bantuan');
        const modal = document.getElementById('modal-bantuan');
        const modalBackdrop = document.getElementById('modal-backdrop');
        const modalContent = document.getElementById('modal-content');
        
        const formLapor = document.getElementById('form-lapor');
        const formSuara = document.getElementById('form-suara');
        const tabLapor = document.getElementById('tab-lapor');
        const tabSuara = document.getElementById('tab-suara');

        fab.addEventListener('click', () => {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalBackdrop.classList.remove('opacity-0');
                modalBackdrop.classList.add('opacity-100');
                modalContent.classList.remove('translate-y-full', 'sm:translate-y-4', 'opacity-0');
                modalContent.classList.add('translate-y-0', 'opacity-100');
            }, 10);
        });

        function closeModal() {
            modalBackdrop.classList.remove('opacity-100');
            modalBackdrop.classList.add('opacity-0');
            modalContent.classList.remove('translate-y-0', 'opacity-100');
            modalContent.classList.add('translate-y-full', 'sm:translate-y-4', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function switchTab(tab) {
            if (tab === 'lapor') {
                formLapor.classList.remove('hidden');
                formSuara.classList.add('hidden');
                
                tabLapor.className = 'flex-1 pb-3 text-sm font-bold text-red-600 border-b-2 border-red-600 transition-colors cursor-pointer';
                tabSuara.className = 'flex-1 pb-3 text-sm font-bold text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors cursor-pointer';
            } else {
                formSuara.classList.remove('hidden');
                formLapor.classList.add('hidden');
                
                tabSuara.className = 'flex-1 pb-3 text-sm font-bold text-blue-600 border-b-2 border-blue-600 transition-colors cursor-pointer';
                tabLapor.className = 'flex-1 pb-3 text-sm font-bold text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors cursor-pointer';
            }
        }

        @if(session('incident_success') || session('suggestion_success'))
            fab.click();
            @if(session('suggestion_success'))
                switchTab('suara');
            @endif
        @endif
    </script>

    {{-- ======== PAPAN SUARA (OUTPUT SAJA) ======== --}}
    <section class="py-20 lg:py-28 bg-white" id="suara">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14 reveal">
                <span class="section-badge mb-4">
                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                    Continual Service Improvement
                </span>
                <h2 class="section-title mb-4">Papan Suara Digital</h2>
                <p class="section-subtitle mx-auto text-gray-500 mb-6">Aspirasi dan masukan dari komunitas sekolah untuk layanan IT yang lebih baik. Tekan tombol bantuan di pojok kanan bawah untuk mengirimkan saran Anda.</p>
                <a href="{{ route('papan_suara.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                    Buka Forum Papan Suara
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 reveal reveal-delay-2">
                @forelse($suggestions as $suggestion)
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 shrink-0 font-bold">
                                {{ $suggestion->is_anonymous ? '?' : strtoupper(substr($suggestion->name, 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-4 mb-2">
                                    <h4 class="text-sm font-bold text-gray-900 truncate">{{ $suggestion->is_anonymous ? 'Anonim' : $suggestion->name }}</h4>
                                    <span class="text-xs text-gray-400 whitespace-nowrap">{{ $suggestion->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="font-semibold text-gray-800 mb-2">{{ $suggestion->title }}</p>
                                <p class="text-sm text-gray-500 leading-relaxed">{{ $suggestion->description }}</p>

                                {{-- Komentar Section --}}
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <h5 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-3">Komentar</h5>
                                    
                                    <div class="space-y-3 mb-4 max-h-40 overflow-y-auto custom-scrollbar pr-2">
                                        @forelse($suggestion->comments as $comment)
                                            <div class="flex gap-3 bg-gray-50/50 p-3 rounded-xl">
                                                <div class="w-7 h-7 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold text-[10px] shrink-0">
                                                    {{ $comment->is_anonymous ? '?' : strtoupper(substr($comment->name, 0, 1)) }}
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex items-center gap-2 mb-0.5">
                                                        <span class="text-xs font-bold text-gray-800">{{ $comment->is_anonymous ? 'Anonim' : $comment->name }}</span>
                                                        <span class="text-[10px] text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="text-xs text-gray-600 leading-relaxed">{{ $comment->content }}</p>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-xs text-gray-400 italic">Belum ada komentar.</p>
                                        @endforelse
                                    </div>
                                    
                                    @if(session('comment_success_' . $suggestion->id))
                                        <div class="mb-3 p-2 bg-green-50 border border-green-100 text-green-700 rounded-lg text-xs font-medium text-center">
                                            {{ session('comment_success_' . $suggestion->id) }}
                                        </div>
                                    @endif

                                    <div class="text-center mt-3">
                                        <a href="{{ route('papan_suara.index') }}" class="text-[10px] text-blue-500 hover:text-blue-700 font-medium transition-colors">
                                            Lihat atau tambah komentar di forum &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white p-10 rounded-3xl border border-gray-100 flex flex-col items-center justify-center text-center h-full min-h-[300px]">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Belum ada aspirasi</h3>
                        <p class="text-sm text-gray-500 max-w-sm">Jadilah yang pertama memberikan masukan untuk kemajuan sistem IT sekolah kita melalui tombol bantuan di pojok layar.</p>
                    </div>
                @endforelse
            </div>
            
            @if(count($suggestions) > 6)
                <div class="text-center mt-10 reveal reveal-delay-3">
                    <button onclick="document.getElementById('fab-bantuan').click(); switchTab('suara');" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-200 hover:border-blue-500 text-gray-700 hover:text-blue-600 font-semibold rounded-xl transition-all">
                        Lihat Semua Aspirasi
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            @endif
        </div>
    </section>

    {{-- ======== CTA SECTION ======== --}}
    <section class="py-20 lg:py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-primary/10 blur-[120px] rounded-full">
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-5 tracking-tight">
                Siap Mengakses Layanan Digital Sekolah?
            </h2>
            <p class="text-lg text-white/50 mb-10 max-w-2xl mx-auto">
                Pilih layanan yang Anda butuhkan dan ikuti panduan penggunaan yang telah disediakan. Seluruh layanan dapat
                diakses kapan saja, di mana saja.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#layanan" class="btn-primary">
                    Jelajahi Layanan
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75" />
                    </svg>
                </a>
                <a href="#kontak" class="btn-white">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

@endsection