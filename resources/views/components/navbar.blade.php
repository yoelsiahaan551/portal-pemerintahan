<header class="sticky top-0 z-40 shadow-xs">
    {{-- Official Sovereign Top Utility Strip --}}
    <div class="bg-[#0B1E35] text-slate-200">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-6 py-2 text-xs lg:px-8">
            <div class="flex items-center gap-2.5">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-400"></span>
                <span class="font-medium">Situs Resmi Pemerintah Kota Nusantara · Sistem Pemerintahan Berbasis Elektronik</span>
            </div>
            <div class="hidden items-center gap-5 font-mono text-[11px] text-slate-300 sm:flex">
                <span>Darurat Kota: <strong class="text-white">112</strong></span>
                <span class="text-slate-600">|</span>
                <span>Layanan Daring 24 Jam</span>
            </div>
        </div>
    </div>

    {{-- Main Dignified Institutional Navbar --}}
    <nav class="border-b border-slate-200 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-3.5 lg:px-8">
            <a href="#beranda" class="flex items-center gap-3.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F2744] ring-1 ring-[#B8862D]/50">
                    <svg class="h-6 w-6 text-[#D4A44C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 3.5v5.5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6.5L12 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-serif text-lg font-semibold leading-none tracking-tight text-[#0F2744] sm:text-xl">SIPRAJA</span>
                        <span class="hidden rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] font-medium text-slate-600 sm:inline-block">go.id</span>
                    </div>
                    <p class="mt-0.5 text-[11px] font-medium text-slate-500">Pemerintah Kota Nusantara</p>
                </div>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                <a href="#layanan" class="rounded-md px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-[#0F2744]">Layanan Publik</a>
                <a href="#berita" class="rounded-md px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-[#0F2744]">Berita Resmi</a>
                <a href="#transparansi" class="rounded-md px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-[#0F2744]">Transparansi APBD</a>
                <a href="#pimpinan" class="rounded-md px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-[#0F2744]">Pimpinan</a>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="#lacak-tiket" class="hidden rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-[#0F2744] hover:text-[#0F2744] sm:inline-flex">
                    Lacak Pengaduan
                </a>
                <a href="#pengaduan" class="inline-flex items-center gap-2 rounded-lg bg-[#0F2744] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#1E3A5F] sm:text-sm">
                    <span>Sampaikan Laporan</span>
                </a>

                <button
                    id="mobile-menu-btn"
                    type="button"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-700 lg:hidden"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div id="mobile-menu-drawer" class="hidden border-t border-slate-200 bg-white px-6 py-4 lg:hidden">
            <div class="flex flex-col gap-1">
                <a href="#layanan" class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Layanan Publik</a>
                <a href="#berita" class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Berita Resmi</a>
                <a href="#transparansi" class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Transparansi APBD</a>
                <a href="#pimpinan" class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Profil Pimpinan</a>
                <a href="#lacak-tiket" class="rounded-md px-3 py-2 text-sm font-medium text-[#0F2744] hover:bg-slate-100">Lacak Nomor Tiket</a>
            </div>
        </div>
    </nav>
</header>
