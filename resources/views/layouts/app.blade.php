<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPRAJA — Portal Resmi Pemerintah Kota Nusantara')</title>
    <meta name="description" content="Portal Resmi Pemerintah Kota Nusantara (SIPRAJA). Akses terpadu layanan publik digital, berita resmi pemerintah daerah, transparansi APBD, dokumen regulasi, dan kanal pengaduan masyarakat.">
    <link rel="canonical" href="https://portal-pemerintahan.vercel.app/">

    <meta property="og:type" content="website">
    <meta property="og:title" content="SIPRAJA — Portal Resmi Pemerintah Kota Nusantara">
    <meta property="og:description" content="Portal Resmi Pemerintah Daerah: Layanan Publik Terpadu, Berita Resmi, Transparansi APBD 2026, dan Pengaduan Masyarakat.">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='10' fill='%230F2744'/%3E%3Cpath d='M32 12L49 20V33C49 43.5 41.8 50.8 32 54C22.2 50.8 15 43.5 15 33V20L32 12Z' fill='none' stroke='%23B8862D' stroke-width='3.5'/%3E%3Cpath d='M25 32L30 37L40 26' fill='none' stroke='%23FFFFFF' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-mono:400,500,600|newsreader:500,600,700|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F9FC] text-slate-900 antialiased">
    <div class="flex min-h-screen flex-col">
        <x-navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Official Institutional Government Footer --}}
        <footer class="bg-[#0B1E35] text-slate-300">
            <div class="mx-auto max-w-7xl px-6 py-14 lg:px-8">
                <div class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg border border-[#B8862D]/50 bg-[#132E4F]">
                                <svg class="h-6 w-6 text-[#D4A44C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 3.5v5.5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6.5L12 3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-serif text-lg font-semibold text-white">Pemerintah Kota Nusantara</p>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-slate-400">Portal Resmi SIPRAJA · SPBE Nasional</p>
                            </div>
                        </div>

                        <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-400">
                            Balai Kota Nusantara, Jl. Merdeka Selatan No. 1, Kecamatan Nusantara Tengah, Kode Pos 20111. Jam Pelayanan Loket: Senin–Jumat, 08.00–16.00 WIB.
                        </p>
                    </div>

                    <div class="md:col-span-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#D4A44C]">Navigasi Utama</h3>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="#layanan" class="transition hover:text-white">Direktori Layanan Publik</a></li>
                            <li><a href="#berita" class="transition hover:text-white">Berita &amp; Siaran Pers</a></li>
                            <li><a href="#transparansi" class="transition hover:text-white">Transparansi APBD &amp; JDIH</a></li>
                            <li><a href="#pimpinan" class="transition hover:text-white">Profil Pimpinan Daerah</a></li>
                            <li><a href="#pengaduan" class="transition hover:text-white">Pengaduan &amp; Lacak Tiket</a></li>
                        </ul>
                    </div>

                    <div class="md:col-span-4">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#D4A44C]">Kontak &amp; Layanan Darurat</h3>
                        <dl class="mt-4 space-y-2.5 text-sm">
                            <div class="flex justify-between gap-4 border-b border-white/10 pb-2">
                                <dt class="text-slate-400">Panggilan Darurat Kota</dt>
                                <dd class="font-mono font-semibold text-white">112 (Bebas Pulsa)</dd>
                            </div>
                            <div class="flex justify-between gap-4 border-b border-white/10 pb-2">
                                <dt class="text-slate-400">Ambulans &amp; Medis</dt>
                                <dd class="font-mono font-semibold text-white">119</dd>
                            </div>
                            <div class="flex justify-between gap-4 border-b border-white/10 pb-2">
                                <dt class="text-slate-400">Surel Resmi Dinas</dt>
                                <dd class="font-mono text-white">layanan@nusantara.go.id</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-400">Pusat Bantuan MPP</dt>
                                <dd class="font-mono text-white">(021) 500-2026</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-6 text-xs text-slate-400 sm:flex-row">
                    <p>&copy; {{ date('Y') }} Pemerintah Kota Nusantara · Dinas Komunikasi, Informatika, dan Statistik.</p>
                    <p class="font-mono text-[11px]">Dibangun menggunakan Laravel 13 · Standar SPBE</p>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
