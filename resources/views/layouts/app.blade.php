<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Yoel Siahaan — Web Developer & Roblox Map Creator')</title>
    <meta name="description" content="Portofolio pribadi Yoel Siahaan (@yoelsiahaan551) — Web Developer (Laravel, Next.js, Express) & Roblox Studio Map Creator di balik Setan Panjang: Begu Ganjang dan Bersantai Sejenak Danau Toba.">
    <link rel="canonical" href="https://laravel-porto-eight.vercel.app/">

    {{-- OpenGraph & Social Share Preview --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://laravel-porto-eight.vercel.app/">
    <meta property="og:title" content="Yoel Siahaan — Web Developer & Roblox Map Creator">
    <meta property="og:description" content="Portofolio Web Full-Stack (Laravel, Next.js, Express) & Map Game Roblox (Setan Panjang: Begu Ganjang, Bersantai Sejenak Danau Toba).">
    <meta property="og:image" content="https://laravel-porto-eight.vercel.app/images/yoel-profile-studio.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Yoel Siahaan — Web Developer & Roblox Map Creator">
    <meta name="twitter:description" content="Portofolio Web Full-Stack & Roblox Map Creator Indonesia.">
    <meta name="twitter:image" content="https://laravel-porto-eight.vercel.app/images/yoel-profile-studio.jpg">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='20' fill='%232D1E17'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' font-family='sans-serif' font-weight='700' font-size='26' fill='%23F6F0E4'%3EYS%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:500,600,700,800|dm-sans:400,500,600,700|fraunces:400,400i,600|jetbrains-mono:400,500&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-[#F6F0E4] text-[#2D1E17] antialiased selection:bg-[#C46D3B]/20 selection:text-[#2D1E17]">
    <div class="relative flex min-h-screen flex-col">
        <x-navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="mt-12 bg-[#ECE2D0]/80">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 px-6 py-10 sm:flex-row lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#2D1E17] font-display text-sm font-bold text-[#F6F0E4]">
                        YS
                    </span>
                    <div>
                        <p class="font-display text-base font-bold text-[#2D1E17]">Yoel Siahaan <span class="animate-cow-wiggle">🐮</span></p>
                        <p class="text-xs text-[#6E5647]">Dibuat dengan Laravel &amp; secangkir kopi hangat ☕</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 text-sm font-medium text-[#5C4638]">
                    <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#C46D3B]">GitHub</a>
                    <a href="https://www.roblox.com/users/4757974363/profile" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#C46D3B]">Roblox (@yoelaseli)</a>
                    <a href="#projects" class="transition hover:text-[#2D1E17]">Karya</a>
                    <a href="#contact" class="transition hover:text-[#2D1E17]">Kontak</a>
                    <a href="#top" class="rounded-full bg-[#FFFDF8] px-4 py-1.5 text-xs font-semibold text-[#2D1E17] shadow-xs transition hover:-translate-y-0.5 hover:bg-[#2D1E17] hover:text-[#F6F0E4]">
                        ↑ Atas
                    </a>
                </div>
            </div>
        </footer>
    </div>

    {{-- Cute Interactive Corner Cow Mascot Companion --}}
    <div class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-2">
        <div
            id="cow-corner-bubble"
            class="hidden max-w-[240px] rounded-2xl rounded-br-sm bg-[#FFFDF8] px-4 py-3 text-xs font-medium leading-relaxed text-[#2D1E17] shadow-xl shadow-[#2D1E17]/15"
        >
            <p id="cow-corner-text"></p>
        </div>

        <button
            id="cow-corner-btn"
            type="button"
            aria-label="Sapa maskot sapi lucu Yoel"
            title="Klik aku! Moo~"
            class="group flex h-12 cursor-pointer items-center gap-2 rounded-full bg-[#2D1E17] px-4 text-sm font-semibold text-[#F6F0E4] shadow-lg shadow-[#2D1E17]/20 transition hover:-translate-y-1 hover:bg-[#C46D3B]"
        >
            <span class="animate-cow-wiggle text-lg">🐮</span>
            <span class="hidden text-xs font-semibold sm:inline">Moo~</span>
        </button>
    </div>

    @stack('scripts')
</body>
</html>
