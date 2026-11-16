<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Backstage — NISKALA KREMA ISI 2026</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#070C18] text-[#DCC99D] min-h-screen flex items-center justify-center p-4 niskala-grain antialiased">

    <div class="w-full max-w-sm bg-[#0A1224] rounded-2xl border border-[#BC8133]/40 p-7 shadow-[0_25px_70px_rgba(0,0,0,0.85)] relative">
        <span class="absolute top-3 left-3 text-[#BC8133]/60 text-[10px]">✦</span>
        <span class="absolute top-3 right-3 text-[#BC8133]/60 text-[10px]">✦</span>
        <span class="absolute bottom-3 left-3 text-[#BC8133]/60 text-[10px]">✦</span>
        <span class="absolute bottom-3 right-3 text-[#BC8133]/60 text-[10px]">✦</span>

        <div class="text-center mb-6">
            <div class="w-10 h-10 rounded-xl bg-[#6E2531] border border-[#BC8133]/70 flex items-center justify-center font-display font-bold text-[#FFF8E7] text-base mx-auto mb-3 shadow-md">
                ✦
            </div>
            <h1 class="font-display font-bold text-xl text-[#FFF8E7] tracking-[0.2em] uppercase">
                NISKALA BACKSTAGE
            </h1>
            <p class="text-[11px] font-mono-code text-[#BC8133] uppercase tracking-wider mt-1">
                KREMA ISI YOGYAKARTA · 2026
            </p>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="mb-4 p-3 rounded-xl bg-[#261017] border border-[#E74C3C]/50 text-[#F5B7B1] text-xs font-mono-code">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[10px] font-mono-code text-[#DCC99D]/80 uppercase tracking-wider mb-1.5">Email Panitia</label>
                <input type="email" name="email" value="{{ old('email', 'admin@krema.isi.ac.id') }}" required
                       class="w-full px-3.5 py-2.5 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] focus:border-[#F5B041] focus:outline-none text-xs font-mono-code transition-colors">
            </div>

            <div>
                <label class="block text-[10px] font-mono-code text-[#DCC99D]/80 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" value="password"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] focus:border-[#F5B041] focus:outline-none text-xs font-mono-code transition-colors">
            </div>

            <div class="flex items-center justify-between text-[11px] font-mono-code text-[#DCC99D]/70">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-[#050914] border-[#BC8133]/40 text-[#6E2531] focus:ring-0">
                    <span>Ingat Sesi</span>
                </label>
                <span class="text-[#BC8133]">Default: password</span>
            </div>

            <button type="submit" class="w-full mt-2 py-2.5 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] font-display font-bold text-xs uppercase tracking-[0.2em] shadow-md transition-all cursor-pointer">
                Masuk Backstage →
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-[#BC8133]/20 text-center">
            <a href="{{ route('home') }}" class="text-[11px] font-mono-code text-[#DCC99D]/70 hover:text-[#F5B041] transition-colors">
                ← Kembali ke Panggung Utama
            </a>
        </div>
    </div>

</body>
</html>
