<div id="project-modal" class="fixed inset-0 z-50 hidden overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div id="project-modal-backdrop" class="fixed inset-0 bg-[#2D1E17]/55 backdrop-blur-sm"></div>

    <div class="relative mx-auto my-6 max-w-3xl overflow-hidden rounded-[32px] bg-[#FFFDF8] shadow-2xl shadow-[#2D1E17]/30">
        {{-- Close button --}}
        <button
            id="project-modal-close"
            type="button"
            aria-label="Tutup detail proyek"
            class="absolute right-4 top-4 z-20 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#2D1E17]/85 text-[#F6F0E4] backdrop-blur-md transition hover:scale-105 hover:bg-[#C46D3B]"
        >
            ✕
        </button>

        {{-- Dynamic Media Header --}}
        <div id="modal-media" class="relative overflow-hidden bg-[#2D1E17]"></div>

        {{-- Body --}}
        <div class="p-6 sm:p-8">
            <span id="modal-badge" class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-xs font-semibold"></span>

            <h3 id="modal-title" class="mt-3 font-display text-2xl font-extrabold leading-tight text-[#2D1E17] sm:text-3xl"></h3>
            <p id="modal-subtitle" class="mt-1 text-sm text-[#7A6151]"></p>

            <p id="modal-description" class="mt-4 text-sm leading-relaxed text-[#5C4638] sm:text-base"></p>

            {{-- Soft Biscuit Metrics --}}
            <div id="modal-metrics" class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4"></div>

            {{-- Challenge vs Solution --}}
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-[#F6F0E4] p-4">
                    <p class="text-xs font-bold text-[#C46D3B]">Tantangan yang dihadapi</p>
                    <p id="modal-challenge" class="mt-1.5 text-xs leading-relaxed text-[#5C4638] sm:text-sm"></p>
                </div>
                <div class="rounded-2xl bg-[#F6F0E4] p-4">
                    <p class="text-xs font-bold text-[#425741]">Cara aku menyelesaikannya</p>
                    <p id="modal-solution" class="mt-1.5 text-xs leading-relaxed text-[#5C4638] sm:text-sm"></p>
                </div>
            </div>

            {{-- Stack + Action Links --}}
            <div class="mt-6 flex flex-col gap-5 pt-2">
                <div id="modal-tech-stack" class="flex flex-wrap gap-2"></div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div id="modal-links" class="flex flex-wrap items-center gap-2.5"></div>

                    <button
                        id="modal-order-similar"
                        type="button"
                        class="shrink-0 cursor-pointer rounded-full bg-[#2D1E17] px-5 py-2.5 text-xs font-semibold text-[#F6F0E4] transition hover:bg-[#C46D3B] sm:text-sm"
                    >
                        Diskusi proyek serupa →
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
