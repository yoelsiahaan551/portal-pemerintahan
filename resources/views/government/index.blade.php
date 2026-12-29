@extends('layouts.app')

@section('title', 'SIPRAJA — Portal Resmi Pemerintah Kota Nusantara')

@section('content')
    {{-- 1. SOVEREIGN CIVIC HERO WITH AUTO-SLIDING PHOTOGRAPHIC BANNER --}}
    @php
        $heroSlides = [
            [
                'image' => '/images/hero/balai-kota.jpg',
                'alt' => 'Balai Kota dan Alun-Alun Pemerintah Kota Nusantara pada sore hari',
                'caption' => '01 / 03 · Balai Kota & Alun-Alun Nusantara',
            ],
            [
                'image' => '/images/hero/infrastruktur-kota.jpg',
                'alt' => 'Koridor infrastruktur modern dan transportasi publik Kota Nusantara',
                'caption' => '02 / 03 · Pembangunan Infrastruktur & Transportasi Daerah',
            ],
            [
                'image' => '/images/hero/pelayanan-publik.jpg',
                'alt' => 'Interior Mal Pelayanan Publik Terpadu Kota Nusantara',
                'caption' => '03 / 03 · Mal Pelayanan Publik Terpadu Satu Pintu',
            ],
        ];
    @endphp
    <section id="beranda" class="relative overflow-hidden bg-[#0B1E35] text-white">
        {{-- Auto-Sliding Ken Burns Photographic Backgrounds --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            @foreach ($heroSlides as $idx => $slide)
                <div
                    data-hero-slide
                    data-slide-caption="{{ $slide['caption'] }}"
                    aria-hidden="{{ $idx === 0 ? 'false' : 'true' }}"
                    class="hero-bg-slide {{ $idx === 0 ? 'is-active' : '' }}"
                >
                    <img
                        src="{{ $slide['image'] }}"
                        alt="{{ $slide['alt'] }}"
                        class="h-full w-full object-cover"
                    >
                </div>
            @endforeach

            {{-- Authoritative Sovereign Navy Scrim: Crisp left legibility while letting vivid civic photography shine --}}
            <div class="absolute inset-0 z-10 bg-gradient-to-r from-[#09182B]/86 via-[#0F2744]/58 to-[#0B1E35]/30"></div>
            <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#09182B]/72 via-transparent to-[#09182B]/22"></div>
        </div>

        <div class="relative z-20 mx-auto max-w-7xl px-6 pb-10 pt-16 sm:pt-20 lg:px-8 lg:pt-24">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-md border border-[#D4A44C]/50 bg-[#0B1E35]/65 px-3 py-1 text-xs font-medium text-[#F0D496] backdrop-blur-sm">
                        <span>PORTAL LAYANAN &amp; INFORMASI PUBLIK DAERAH</span>
                    </div>

                    <h1 class="mt-5 font-serif text-4xl font-semibold leading-[1.12] tracking-tight text-white drop-shadow-xs sm:text-5xl lg:text-[3.35rem]">
                        Tata Kelola Pemerintahan yang Terbuka, Cepat, dan Akuntabel.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-200 sm:text-lg">
                        Akses resmi seluruh layanan administrasi kependudukan, perizinan berusaha, keterbukaan anggaran daerah (APBD), serta kanal pengaduan masyarakat Kota Nusantara dalam satu pintu terpadu.
                    </p>

                    {{-- Direct Service Search Bar --}}
                    <form id="hero-search-form" class="mt-8 max-w-xl">
                        <label for="hero-search-input" class="sr-only">Cari layanan publik</label>
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <div class="relative flex-1">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                                </svg>
                                <input
                                    id="hero-search-input"
                                    type="search"
                                    placeholder="Cari layanan: KTP-el, NIB, RSUD, Pajak PBB..."
                                    class="w-full rounded-lg border border-white/25 bg-white/95 px-11 py-3.5 text-sm text-slate-900 placeholder-slate-500 shadow-lg outline-none focus:bg-white focus:ring-2 focus:ring-[#D4A44C]"
                                >
                            </div>
                            <button
                                type="submit"
                                class="cursor-pointer rounded-lg bg-[#B8862D] px-6 py-3.5 text-sm font-semibold text-white shadow-lg transition hover:bg-[#9E7122]"
                            >
                                Cari Layanan
                            </button>
                        </div>
                    </form>

                    {{-- Quick Popular Topics --}}
                    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-200">
                        <span class="text-slate-300">Akses cepat:</span>
                        <a href="#layanan" class="underline decoration-white/40 underline-offset-4 hover:text-white">KTP-el &amp; KK</a>
                        <span>·</span>
                        <a href="#layanan" class="underline decoration-white/40 underline-offset-4 hover:text-white">Perizinan OSS</a>
                        <span>·</span>
                        <a href="#transparansi" class="underline decoration-white/40 underline-offset-4 hover:text-white">Ringkasan APBD 2026</a>
                        <span>·</span>
                        <a href="#lacak-tiket" class="underline decoration-white/40 underline-offset-4 hover:text-white">Lacak Tiket Aduan</a>
                    </div>
                </div>

                {{-- Right Column: Official Executive Performance Card --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/20 bg-[#0B1E35]/80 p-6 shadow-2xl backdrop-blur-md sm:p-7">
                        <div class="flex items-center justify-between border-b border-white/15 pb-4">
                            <div>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-[#E5BE73]">Indikator Kinerja Daerah</p>
                                <h2 class="mt-1 font-serif text-xl font-semibold text-white">Laporan Publik Semester II · 2026</h2>
                            </div>
                            <span class="rounded bg-emerald-500/20 px-2.5 py-1 font-mono text-[11px] font-medium text-emerald-300">
                                Terverifikasi
                            </span>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-4">
                            @foreach ($keyIndicators as $ind)
                                <div class="rounded-xl border border-white/10 bg-[#0F2744]/80 p-4">
                                    <div class="font-mono text-2xl font-semibold text-white">{{ $ind['value'] }}</div>
                                    <div class="mt-1 text-xs font-semibold text-slate-100">{{ $ind['label'] }}</div>
                                    <div class="mt-0.5 text-[11px] text-slate-300">{{ $ind['sub'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5 flex items-center justify-between rounded-xl border border-[#D4A44C]/35 bg-[#B8862D]/15 px-4 py-3 text-xs">
                            <span class="text-slate-100">Total pengaduan tercatat di sistem:</span>
                            <span id="total-reports-count" class="font-mono font-semibold text-[#F0D496]">{{ $totalReports }} Laporan Tercatat</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom Photographic Banner Controls & Progress Indicators --}}
            <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/15 pt-5 sm:flex-row sm:items-center">
                <p id="hero-slide-caption" class="font-mono text-xs text-slate-200">
                    {{ $heroSlides[0]['caption'] }}
                </p>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        @foreach ($heroSlides as $idx => $slide)
                            <button
                                type="button"
                                data-hero-dot="{{ $idx }}"
                                aria-label="Tampilkan slide {{ $idx + 1 }}"
                                aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
                                class="hero-slide-indicator relative h-1.5 w-10 cursor-pointer overflow-hidden rounded-full bg-white/25 transition hover:bg-white/40 {{ $idx === 0 ? 'is-active' : '' }}"
                            >
                                <span class="hero-slide-progress-fill absolute inset-0 block rounded-full bg-[#E5BE73]"></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="ml-1 flex items-center gap-1.5">
                        <button
                            id="hero-slide-prev"
                            type="button"
                            aria-label="Slide sebelumnya"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-md border border-white/20 bg-[#0B1E35]/60 text-xs text-white backdrop-blur-sm transition hover:border-[#E5BE73] hover:bg-[#0F2744]"
                        >
                            ←
                        </button>
                        <button
                            id="hero-slide-next"
                            type="button"
                            aria-label="Slide berikutnya"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-md border border-white/20 bg-[#0B1E35]/60 text-xs text-white backdrop-blur-sm transition hover:border-[#E5BE73] hover:bg-[#0F2744]"
                        >
                            →
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. DIREKTORI LAYANAN PUBLIK TERPADU --}}
    <section id="layanan" class="mx-auto max-w-7xl scroll-mt-28 px-6 py-16 sm:py-20 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-[#B8862D]">Pelayanan Terpadu Satu Pintu</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#0F2744] sm:text-4xl">
                    Direktori Layanan Publik
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    Pilih layanan untuk melihat rincian persyaratan, alur pengajuan resmi, estimasi penyelesaian, dan ketentuan biaya sesuai Peraturan Daerah.
                </p>
            </div>

            <div class="w-full md:w-80">
                <label for="service-search-input" class="sr-only">Saring daftar layanan</label>
                <input
                    id="service-search-input"
                    type="search"
                    placeholder="Saring layanan atau nama dinas..."
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                >
                <p id="service-count-label" class="mt-1.5 text-right font-mono text-[11px] text-slate-500">
                    Menampilkan {{ $services->count() }} dari {{ $services->count() }} layanan resmi
                </p>
            </div>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <article
                    data-service-card
                    data-search-text="{{ $service->name }} {{ $service->department }} {{ $service->summary }} {{ $service->category }}"
                    class="gov-card gov-card-interactive flex flex-col justify-between rounded-xl p-6"
                >
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded bg-[#EEF2F6] px-2.5 py-1 font-mono text-[11px] font-semibold text-[#0F2744]">
                                {{ $service->code }}
                            </span>
                            <span class="text-xs font-medium text-emerald-700">{{ $service->fee_info }}</span>
                        </div>

                        <h3 class="mt-4 font-serif text-xl font-semibold leading-snug text-[#0F2744]">
                            {{ $service->name }}
                        </h3>
                        <p class="mt-1 text-xs font-medium text-slate-500">{{ $service->department }}</p>

                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{ $service->summary }}
                        </p>
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-4">
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>Waktu Proses: <strong class="text-slate-800">{{ $service->processing_time }}</strong></span>
                        </div>

                        <button
                            type="button"
                            data-open-service="{{ $service->slug }}"
                            class="mt-4 flex w-full cursor-pointer items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-[#0F2744] transition hover:border-[#0F2744] hover:bg-[#0F2744] hover:text-white"
                        >
                            <span>Lihat Persyaratan &amp; Prosedur</span>
                            <span>→</span>
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="service-empty-state" class="mt-8 hidden rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-600">
            Layanan yang Anda cari tidak ditemukan. Silakan gunakan kata kunci lain atau hubungi pusat layanan di nomor <strong class="font-mono text-[#0F2744]">(021) 500-2026</strong>.
        </div>
    </section>

    {{-- 3. BERITA RESMI & SIARAN PERS PEMERINTAH --}}
    <section id="berita" class="scroll-mt-28 border-y border-slate-200 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-[#B8862D]">Publikasi &amp; Informasi Resmi</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#0F2744] sm:text-4xl">
                        Berita Daerah &amp; Siaran Pers
                    </h2>
                </div>
                <p class="text-sm text-slate-500">Diterbitkan oleh Dinas Komunikasi, Informatika, dan Statistik</p>
            </div>

            @php
                $headline = $articles->first();
                $otherArticles = $articles->slice(1);
            @endphp

            @if ($headline)
                <div class="mt-10 grid gap-8 lg:grid-cols-12">
                    {{-- Featured Official Release --}}
                    <article class="gov-card gov-card-interactive flex flex-col justify-between rounded-xl border-l-4 border-l-[#0F2744] p-7 lg:col-span-7">
                        <div>
                            <div class="flex flex-wrap items-center gap-3 text-xs">
                                <span class="rounded bg-[#0F2744] px-2.5 py-1 font-medium text-white">{{ $headline->category }}</span>
                                <span class="font-mono text-slate-500">{{ $headline->release_number }}</span>
                                <span class="text-slate-400">·</span>
                                <span class="text-slate-600">{{ $headline->published_at->translatedFormat('d F Y') }}</span>
                            </div>

                            <h3 class="mt-5 font-serif text-2xl font-semibold leading-snug text-[#0F2744] sm:text-3xl">
                                {{ $headline->title }}
                            </h3>

                            <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                                {{ $headline->summary }}
                            </p>

                            <div class="mt-6 space-y-3 rounded-lg border border-slate-100 bg-slate-50 p-5 text-sm leading-relaxed text-slate-700">
                                @foreach (array_slice(preg_split('/\n\s*\n/', trim($headline->body)), 0, 2) as $para)
                                    <p>{{ $para }}</p>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                            <span class="text-xs font-medium text-slate-500">{{ $headline->author_unit }}</span>
                            <button
                                type="button"
                                data-open-article="{{ $headline->slug }}"
                                class="cursor-pointer rounded-lg bg-[#0F2744] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#1E3A5F]"
                            >
                                Baca Siaran Pers Lengkap →
                            </button>
                        </div>
                    </article>

                    {{-- Secondary Official Releases List --}}
                    <div class="flex flex-col gap-4 lg:col-span-5">
                        @foreach ($otherArticles as $article)
                            <article class="gov-card gov-card-interactive rounded-xl p-5">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-semibold text-[#B8862D]">{{ $article->category }}</span>
                                    <span class="font-mono text-[11px] text-slate-500">{{ $article->published_at->format('d M Y') }}</span>
                                </div>
                                <h3 class="mt-2 font-serif text-lg font-semibold leading-snug text-[#0F2744]">
                                    {{ $article->title }}
                                </h3>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">
                                    {{ $article->summary }}
                                </p>
                                <button
                                    type="button"
                                    data-open-article="{{ $article->slug }}"
                                    class="mt-3 cursor-pointer text-xs font-semibold text-[#0F2744] underline decoration-slate-300 underline-offset-4 transition hover:text-[#B8862D]"
                                >
                                    Selengkapnya →
                                </button>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. TRANSPARANSI ANGGARAN (APBD 2026) & JDIH REGULASI --}}
    <section id="transparansi" class="mx-auto max-w-7xl scroll-mt-28 px-6 py-16 sm:py-20 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-[#B8862D]">Keterbukaan Informasi Publik</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#0F2744] sm:text-4xl">
                Transparansi APBD 2026 &amp; Produk Hukum
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                Ringkasan alokasi belanja daerah sebesar <strong class="font-mono text-[#0F2744]">Rp 3,81 Triliun</strong> serta produk hukum daerah yang berlaku di lingkungan Pemerintah Kota Nusantara.
            </p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-12">
            {{-- APBD Allocation Breakdown --}}
            <div class="gov-card rounded-xl p-7 lg:col-span-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="font-serif text-xl font-semibold text-[#0F2744]">Alokasi Belanja Daerah TA 2026</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Sumber: BPKAD Kota Nusantara · Status: Perda APBD Disahkan</p>
                    </div>
                    <span class="font-mono text-sm font-semibold text-[#0F2744]">100%</span>
                </div>

                <div class="mt-6 space-y-5">
                    @foreach ($budgetAllocations as $row)
                        <div>
                            <div class="flex items-center justify-between gap-4 text-sm">
                                <span class="font-medium text-slate-800">{{ $row['sector'] }}</span>
                                <span class="shrink-0 font-mono text-xs font-semibold text-[#0F2744]">{{ $row['amount'] }} ({{ $row['percent'] }}%)</span>
                            </div>
                            <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $row['bar'] }}" style="width: {{ $row['percent'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- JDIH Official Regulations List --}}
            <div class="gov-card rounded-xl p-7 lg:col-span-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="font-serif text-xl font-semibold text-[#0F2744]">Jaringan Dokumentasi &amp; Informasi Hukum</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Peraturan Daerah &amp; Peraturan Wali Kota Terbaru</p>
                    </div>
                    <span class="rounded bg-slate-100 px-2.5 py-1 font-mono text-[11px] font-medium text-slate-600">JDIH</span>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @foreach ($regulations as $reg)
                        <div class="py-4 first:pt-2 last:pb-0">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-mono text-xs font-semibold text-[#0F2744]">{{ $reg['number'] }}</span>
                                <span class="rounded bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">{{ $reg['status'] }}</span>
                            </div>
                            <p class="mt-1.5 text-sm font-medium text-slate-800">{{ $reg['title'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">Diundangkan pada {{ $reg['date'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 5. PROFIL PIMPINAN DAERAH --}}
    <section id="pimpinan" class="scroll-mt-28 border-t border-slate-200 bg-[#EEF2F6]/70 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-[#B8862D]">Struktur Eksekutif</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#0F2744] sm:text-4xl">
                    Pimpinan Daerah Kota Nusantara
                </h2>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">
                    Komitmen penyelenggaraan pemerintahan yang berintegritas, profesional, dan melayani seluruh masyarakat.
                </p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($leaders as $leader)
                    <div class="gov-card rounded-xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#0F2744] font-serif text-xl font-semibold text-[#E5BE73] ring-2 ring-[#B8862D]/30">
                                {{ $leader['initials'] }}
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#B8862D]">{{ $leader['role'] }}</p>
                                <h3 class="mt-0.5 font-serif text-lg font-semibold text-[#0F2744]">{{ $leader['name'] }}</h3>
                            </div>
                        </div>
                        <p class="mt-3 font-mono text-[11px] text-slate-500">{{ $leader['period'] }}</p>
                        <p class="mt-3 border-t border-slate-100 pt-3 text-sm leading-relaxed text-slate-600">
                            {{ $leader['focus'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. KANAL PENGADUAN MASYARAKAT & LACAK TIKET (REAL LARAVEL BACKEND) --}}
    <section id="pengaduan" class="mx-auto max-w-7xl scroll-mt-28 px-6 py-16 sm:py-20 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Left Column: Live Ticket Tracker & Official Guidance --}}
            <div id="lacak-tiket" class="scroll-mt-28 lg:col-span-5">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-[#B8862D]">LAPOR! SIPRAJA</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#0F2744] sm:text-4xl">
                    Pengaduan &amp; Aspirasi Warga
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Sampaikan laporan terkait infrastruktur, pelayanan publik, kesehatan, ketertiban, atau lingkungan. Setiap laporan otomatis mendapatkan nomor tiket resmi dan diteruskan ke dinas terkait.
                </p>

                {{-- Interactive Live Ticket Status Tracker --}}
                <div class="gov-card mt-7 rounded-xl p-6">
                    <h3 class="font-serif text-lg font-semibold text-[#0F2744]">Lacak Status Laporan</h3>
                    <p class="mt-1 text-xs text-slate-500">Masukkan nomor tiket untuk memeriksa progres tindak lanjut instansi.</p>

                    <form id="ticket-tracker-form" action="{{ route('reports.track') }}" method="GET" class="mt-4 flex gap-2">
                        <label for="track-ticket-input" class="sr-only">Nomor Tiket Laporan</label>
                        <input
                            id="track-ticket-input"
                            name="kode"
                            type="text"
                            placeholder="Contoh: SPRJ-2026-0001"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 font-mono text-xs uppercase text-slate-900 placeholder-slate-400 outline-none focus:border-[#0F2744] focus:bg-white"
                        >
                        <button
                            type="submit"
                            class="shrink-0 cursor-pointer rounded-lg bg-[#0F2744] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#1E3A5F]"
                        >
                            Periksa
                        </button>
                    </form>

                    <div class="mt-3 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                        <span>Contoh tiket:</span>
                        <button type="button" data-sample-ticket="SPRJ-2026-0001" class="cursor-pointer rounded bg-slate-100 px-2 py-0.5 font-mono font-medium text-[#0F2744] hover:bg-slate-200">SPRJ-2026-0001</button>
                        <button type="button" data-sample-ticket="SPRJ-2026-0002" class="cursor-pointer rounded bg-slate-100 px-2 py-0.5 font-mono font-medium text-[#0F2744] hover:bg-slate-200">SPRJ-2026-0002</button>
                    </div>

                    <div id="ticket-tracker-result" class="hidden"></div>
                </div>
            </div>

            {{-- Right Column: Official Citizen Report Form --}}
            <div class="lg:col-span-7">
                <form
                    id="citizen-report-form"
                    action="{{ route('reports.store') }}"
                    method="POST"
                    class="gov-card space-y-5 rounded-xl p-6 sm:p-8"
                >
                    @csrf

                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="font-serif text-xl font-semibold text-[#0F2744]">Formulir Laporan Masyarakat</h3>
                        <p class="mt-1 text-xs text-slate-500">Identitas pelapor dijaga kerahasiaannya sesuai ketentuan Undang-Undang Keterbukaan Informasi Publik.</p>
                    </div>

                    @if (session('report_success'))
                        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                            {{ session('report_success') }}
                        </div>
                    @endif

                    <div id="report-feedback" class="hidden"></div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reporter_name" class="block text-xs font-semibold text-slate-700">Nama Lengkap Pelapor</label>
                            <input
                                id="reporter_name"
                                name="reporter_name"
                                type="text"
                                required
                                placeholder="Sesuai kartu identitas"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                            >
                            <p data-error-for="reporter_name" class="mt-1 hidden text-xs text-red-700"></p>
                        </div>

                        <div>
                            <label for="reporter_email" class="block text-xs font-semibold text-slate-700">Alamat Surel (Email)</label>
                            <input
                                id="reporter_email"
                                name="reporter_email"
                                type="email"
                                required
                                placeholder="nama@contoh.id"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                            >
                            <p data-error-for="reporter_email" class="mt-1 hidden text-xs text-red-700"></p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="reporter_phone" class="block text-xs font-semibold text-slate-700">No. Telepon (Opsional)</label>
                            <input
                                id="reporter_phone"
                                name="reporter_phone"
                                type="text"
                                placeholder="08xxxxxxxxxx"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                            >
                        </div>

                        <div>
                            <label for="category" class="block text-xs font-semibold text-slate-700">Kategori Pengaduan</label>
                            <select
                                id="category"
                                name="category"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                            >
                                <option value="infrastruktur">Infrastruktur &amp; Jalan</option>
                                <option value="layanan_publik">Pelayanan Publik</option>
                                <option value="kesehatan">Kesehatan &amp; RSUD</option>
                                <option value="ketertiban">Ketertiban &amp; Lalu Lintas</option>
                                <option value="lingkungan">Kebersihan &amp; Lingkungan</option>
                            </select>
                            <p data-error-for="category" class="mt-1 hidden text-xs text-red-700"></p>
                        </div>

                        <div>
                            <label for="district" class="block text-xs font-semibold text-slate-700">Kecamatan / Lokasi</label>
                            <input
                                id="district"
                                name="district"
                                type="text"
                                required
                                placeholder="Kec. Nusantara Tengah"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                            >
                            <p data-error-for="district" class="mt-1 hidden text-xs text-red-700"></p>
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-semibold text-slate-700">Perihal / Judul Laporan</label>
                        <input
                            id="subject"
                            name="subject"
                            type="text"
                            required
                            placeholder="Ringkasan singkat permasalahan yang dilaporkan"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                        >
                        <p data-error-for="subject" class="mt-1 hidden text-xs text-red-700"></p>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-700">Uraian Lengkap &amp; Kronologi</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            required
                            placeholder="Jelaskan lokasi spesifik, waktu kejadian, serta dampak yang terjadi agar dinas terkait dapat segera melakukan penanganan..."
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/15"
                        ></textarea>
                        <p data-error-for="description" class="mt-1 hidden text-xs text-red-700"></p>
                    </div>

                    <div class="flex flex-col justify-between gap-4 pt-2 sm:flex-row sm:items-center">
                        <p class="text-xs text-slate-500">Nomor tiket pelacakan terbit otomatis setelah laporan dikirim.</p>
                        <button
                            id="report-submit-btn"
                            type="submit"
                            class="cursor-pointer rounded-lg bg-[#0F2744] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1E3A5F] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            Kirim Laporan Resmi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- SERVICE REQUIREMENTS MODAL --}}
    <div id="service-modal" class="fixed inset-0 z-50 hidden overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="svc-modal-name">
        <div id="service-modal-backdrop" class="fixed inset-0 bg-[#0B1E35]/65 backdrop-blur-xs"></div>
        <div class="relative mx-auto my-8 max-w-2xl overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-start justify-between gap-4 bg-[#0F2744] px-6 py-5 text-white">
                <div>
                    <p id="svc-modal-code" class="font-mono text-xs text-[#E5BE73]"></p>
                    <h3 id="svc-modal-name" class="mt-1 font-serif text-xl font-semibold sm:text-2xl"></h3>
                </div>
                <button id="service-modal-close" type="button" aria-label="Tutup rincian layanan" class="cursor-pointer rounded-md p-1.5 text-slate-300 transition hover:bg-white/10 hover:text-white">
                    ✕
                </button>
            </div>

            <div class="p-6">
                <p id="svc-modal-desc" class="text-sm leading-relaxed text-slate-600"></p>

                <div class="mt-5 grid grid-cols-3 gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-xs">
                    <div>
                        <span class="block text-slate-500">Waktu Layanan</span>
                        <strong id="svc-modal-time" class="mt-0.5 block text-slate-900"></strong>
                    </div>
                    <div>
                        <span class="block text-slate-500">Ketentuan Biaya</span>
                        <strong id="svc-modal-fee" class="mt-0.5 block text-emerald-700"></strong>
                    </div>
                    <div>
                        <span class="block text-slate-500">Kanal Akses</span>
                        <strong id="svc-modal-channel" class="mt-0.5 block text-slate-900"></strong>
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#0F2744]">Persyaratan Dokumen</h4>
                    <ul id="svc-modal-req" class="mt-3 space-y-2"></ul>
                </div>

                <div class="mt-6">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#0F2744]">Prosedur Pengajuan</h4>
                    <ol id="svc-modal-steps" class="mt-3 space-y-2.5"></ol>
                </div>
            </div>
        </div>
    </div>

    {{-- OFFICIAL PRESS RELEASE READER MODAL --}}
    <div id="article-modal" class="fixed inset-0 z-50 hidden overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="art-modal-title">
        <div id="article-modal-backdrop" class="fixed inset-0 bg-[#0B1E35]/65 backdrop-blur-xs"></div>
        <div class="relative mx-auto my-8 max-w-2xl overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 bg-slate-50 px-6 py-5">
                <div>
                    <p id="art-modal-meta" class="font-mono text-xs font-semibold text-[#B8862D]"></p>
                    <h3 id="art-modal-title" class="mt-1 font-serif text-2xl font-semibold leading-snug text-[#0F2744]"></h3>
                    <p id="art-modal-unit" class="mt-1.5 text-xs text-slate-500"></p>
                </div>
                <button id="article-modal-close" type="button" aria-label="Tutup berita" class="cursor-pointer rounded-md p-1.5 text-slate-500 transition hover:bg-slate-200 hover:text-slate-900">
                    ✕
                </button>
            </div>
            <div id="art-modal-body" class="space-y-4 p-6"></div>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $servicesPayload = $services->keyBy('slug');
        $articlesPayload = $articles->mapWithKeys(function ($a) {
            return [
                $a->slug => [
                    'release_number' => $a->release_number,
                    'category' => $a->category,
                    'title' => $a->title,
                    'author_unit' => $a->author_unit,
                    'published_label' => $a->published_at->translatedFormat('d F Y'),
                    'body' => $a->body,
                ],
            ];
        });
    @endphp
    <script>
        window.__PORTAL_SERVICES__ = @json($servicesPayload);
        window.__PORTAL_ARTICLES__ = @json($articlesPayload);
    </script>
@endpush
