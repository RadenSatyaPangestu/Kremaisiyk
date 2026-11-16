<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Niskala Backstage — KREMA ISI 2026')</title>

    <!-- Fonts: Cinzel, Fraunces, Plus Jakarta Sans, Space Mono (Matching Landing Page) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,400..600;1,9..144,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#070C18] text-[#DCC99D] selection:bg-[#6E2531] selection:text-[#FFF8E7] niskala-grain min-h-screen flex flex-col md:flex-row font-sans antialiased">

    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-60 bg-[#0A1224] border-b md:border-b-0 md:border-r border-[#BC8133]/25 flex flex-col justify-between p-5 shrink-0">
        <div>
            <!-- Brand Header -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 mb-8 px-2 group">
                <div class="w-9 h-9 rounded-lg bg-[#6E2531] border border-[#BC8133]/60 flex items-center justify-center font-display font-bold text-[#FFF8E7] text-sm shadow-md group-hover:border-[#F5B041] transition-colors">
                    ✦
                </div>
                <div>
                    <span class="font-display font-bold text-base text-[#FFF8E7] tracking-[0.2em] block leading-none">NISKALA</span>
                    <span class="text-[9px] font-mono-code text-[#BC8133] uppercase tracking-[0.2em] block mt-1">BACKSTAGE PANEL</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="space-y-1 text-xs font-mono-code uppercase tracking-wider">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#6E2531] border-[#F5B041]/60 text-[#FFF8E7] font-bold shadow-sm' : 'border-transparent text-[#DCC99D]/75 hover:bg-[#101C36] hover:text-[#FFF8E7]' }}">
                    <span>Denah &amp; Kendali</span>
                    <span class="text-[10px] opacity-70">✦</span>
                </a>

                <a href="{{ route('admin.scan') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border transition-all {{ request()->routeIs('admin.scan*') ? 'bg-[#6E2531] border-[#F5B041]/60 text-[#FFF8E7] font-bold shadow-sm' : 'border-transparent text-[#DCC99D]/75 hover:bg-[#101C36] hover:text-[#FFF8E7]' }}">
                    <span>Scanner Gerbang</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#2ECC71]"></span>
                </a>

                <a href="{{ route('admin.visitors') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border transition-all {{ request()->routeIs('admin.visitors*') ? 'bg-[#6E2531] border-[#F5B041]/60 text-[#FFF8E7] font-bold shadow-sm' : 'border-transparent text-[#DCC99D]/75 hover:bg-[#101C36] hover:text-[#FFF8E7]' }}">
                    <span>Pengunjung</span>
                </a>

                <div class="pt-3 mt-3 border-t border-[#BC8133]/15 space-y-1">
                    <a href="{{ route('admin.films.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border transition-all {{ request()->routeIs('admin.films.*') ? 'bg-[#6E2531] border-[#F5B041]/60 text-[#FFF8E7] font-bold shadow-sm' : 'border-transparent text-[#DCC99D]/75 hover:bg-[#101C36] hover:text-[#FFF8E7]' }}">
                        <span>Katalog Film</span>
                    </a>

                    <a href="{{ route('admin.articles.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border transition-all {{ request()->routeIs('admin.articles.*') ? 'bg-[#6E2531] border-[#F5B041]/60 text-[#FFF8E7] font-bold shadow-sm' : 'border-transparent text-[#DCC99D]/75 hover:bg-[#101C36] hover:text-[#FFF8E7]' }}">
                        <span>Artikel &amp; Warta</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Bottom Actions -->
        <div class="mt-8 border-t border-[#BC8133]/20 pt-4 space-y-1.5 font-mono-code text-[11px]">
            <a href="{{ route('report.flow') }}" target="_blank"
               class="flex items-center justify-between text-[#F5B041] hover:text-[#FFF8E7] px-3 py-2 rounded-lg hover:bg-[#101C36] transition-colors">
                <span>Presentasi Alur</span>
                <span>↗</span>
            </a>

            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center justify-between text-[#DCC99D]/70 hover:text-[#F5B041] px-3 py-2 rounded-lg hover:bg-[#101C36] transition-colors">
                <span>Panggung Utama</span>
                <span>↗</span>
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-between text-[#E74C3C]/85 hover:text-[#FFF8E7] hover:bg-[#6E2531]/60 px-3 py-2 rounded-lg transition-colors cursor-pointer">
                    <span>Keluar</span>
                    <span>→</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow p-5 sm:p-8 overflow-y-auto">
        @if(session('success'))
            <div class="mb-5 bg-[#0D211B] border border-[#2ECC71]/40 text-[#2ECC71] px-4 py-2.5 rounded-xl flex items-center justify-between text-xs font-mono-code">
                <span>✦ {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-[#2ECC71] hover:text-[#FFF8E7] ml-4 cursor-pointer">&times;</button>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="mb-5 bg-[#261017] border border-[#E74C3C]/50 text-[#F5B7B1] px-4 py-2.5 rounded-xl text-xs font-mono-code">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
