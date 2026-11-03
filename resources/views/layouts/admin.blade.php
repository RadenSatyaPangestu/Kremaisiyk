<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Backstage — KREMA ISI 2026')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800;12..96,900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0b0a14] text-[#f3f1eb] min-h-screen flex flex-col md:flex-row font-sans">

    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-[#121120] border-r border-[#24213a] flex flex-col justify-between p-5">
        <div>
            <!-- Admin Brand -->
            <div class="flex items-center gap-3 mb-8 px-2">
                <div class="w-9 h-9 rounded-xl bg-[#ff2e75] flex items-center justify-center font-display font-black text-white text-lg">
                    K
                </div>
                <div>
                    <h1 class="font-display font-black text-xl text-white tracking-tight">KRE<span class="text-[#e5ff45]">MA</span></h1>
                    <span class="text-[10px] text-[#ff2e75] font-bold uppercase tracking-wider block">BACKSTAGE PANEL</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1.5 text-sm font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#ff2e75] text-white shadow-lg' : 'text-[#a9a4c4] hover:bg-[#1c1932] hover:text-white' }} transition-all">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.films.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.films.*') ? 'bg-[#ff2e75] text-white shadow-lg' : 'text-[#a9a4c4] hover:bg-[#1c1932] hover:text-white' }} transition-all">
                    <span>🎬</span>
                    <span>Katalog Film</span>
                </a>
                <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.articles.*') ? 'bg-[#ff2e75] text-white shadow-lg' : 'text-[#a9a4c4] hover:bg-[#1c1932] hover:text-white' }} transition-all">
                    <span>📰</span>
                    <span>Artikel & Warta</span>
                </a>
                <a href="{{ route('admin.visitors') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.visitors') ? 'bg-[#ff2e75] text-white shadow-lg' : 'text-[#a9a4c4] hover:bg-[#1c1932] hover:text-white' }} transition-all">
                    <span>🎟️</span>
                    <span>Pengunjung & Tiket</span>
                </a>
            </nav>
        </div>

        <div class="mt-8 border-t border-[#24213a] pt-4 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 text-xs font-semibold text-[#8e89aa] hover:text-[#e5ff45] px-3 py-2">
                <span>🌐</span>
                <span>Lihat Web Festival ↗</span>
            </a>
            
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 text-xs font-semibold text-[#ff5c8a] hover:bg-[#1f1627] px-3 py-2 rounded-xl transition-all">
                    <span>🚪</span>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow p-6 sm:p-10 overflow-y-auto">
        @if(session('success'))
            <div class="mb-6 bg-[#10231d] border border-[#00f5d4] text-[#00f5d4] px-4 py-3 rounded-xl flex items-center justify-between text-sm font-semibold">
                <span>✨ {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-[#00f5d4] hover:text-white">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-[#2a131b] border border-[#ff2e75] text-[#ff8ba7] px-4 py-3 rounded-xl text-sm font-medium">
                <ul class="list-disc list-inside space-y-1">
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
