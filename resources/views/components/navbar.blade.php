<header class="sticky top-0 z-40 px-4 pt-4 sm:px-6">
    <nav class="mx-auto flex max-w-6xl items-center justify-between rounded-full bg-[#FFFDF8]/90 px-4 py-2.5 shadow-md shadow-[#2D1E17]/[0.06] backdrop-blur-md sm:px-6">
        <a href="#top" class="group flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#2D1E17] font-display text-sm font-bold text-[#F6F0E4] transition group-hover:rotate-6 group-hover:bg-[#C46D3B]">
                YS
            </span>
            <span class="font-display text-lg font-bold tracking-tight text-[#2D1E17]">
                Yoel<span class="text-[#C46D3B]">.</span>
            </span>
        </a>

        <div class="hidden items-center gap-1 md:flex">
            <a href="#projects" class="rounded-full px-4 py-2 text-sm font-medium text-[#5C4638] transition hover:bg-[#F3EBDD] hover:text-[#2D1E17]">Karya</a>
            <a href="#tentang" class="rounded-full px-4 py-2 text-sm font-medium text-[#5C4638] transition hover:bg-[#F3EBDD] hover:text-[#2D1E17]">Tentang</a>
            <a href="#contact" class="rounded-full px-4 py-2 text-sm font-medium text-[#5C4638] transition hover:bg-[#F3EBDD] hover:text-[#2D1E17]">Kontak</a>
            <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="rounded-full px-4 py-2 text-sm font-medium text-[#5C4638] transition hover:bg-[#F3EBDD] hover:text-[#C46D3B]">GitHub ↗</a>
        </div>

        <div class="flex items-center gap-2">
            <a href="#contact" class="inline-flex items-center gap-2 rounded-full bg-[#2D1E17] px-5 py-2.5 text-xs font-semibold text-[#F6F0E4] transition hover:-translate-y-0.5 hover:bg-[#C46D3B] sm:text-sm">
                <span>Ngobrol yuk</span>
                <span>☕</span>
            </a>

            <button
                id="mobile-menu-btn"
                type="button"
                aria-expanded="false"
                aria-label="Toggle menu"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#ECE2D0] text-[#2D1E17] transition hover:bg-[#2D1E17] hover:text-[#F6F0E4] md:hidden"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile drawer --}}
    <div id="mobile-menu-drawer" class="mx-auto mt-2 hidden max-w-6xl rounded-3xl bg-[#FFFDF8] p-4 shadow-xl shadow-[#2D1E17]/10 md:hidden">
        <div class="flex flex-col gap-1">
            <a href="#projects" class="rounded-2xl px-4 py-2.5 text-sm font-semibold text-[#2D1E17] hover:bg-[#F3EBDD]">Karya Web &amp; Roblox</a>
            <a href="#tentang" class="rounded-2xl px-4 py-2.5 text-sm font-semibold text-[#2D1E17] hover:bg-[#F3EBDD]">Tentang &amp; Tools</a>
            <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="rounded-2xl px-4 py-2.5 text-sm font-medium text-[#5C4638] hover:bg-[#F3EBDD]">GitHub (@yoelsiahaan551) ↗</a>
            <a href="#contact" class="mt-1 rounded-2xl bg-[#2D1E17] px-4 py-3 text-center text-sm font-semibold text-[#F6F0E4]">Ngobrol yuk ☕</a>
        </div>
    </div>
</header>
