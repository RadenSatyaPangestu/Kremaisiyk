<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panitia — KREMA ISI 2026</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800;12..96,900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#090810] text-[#f3f1eb] min-h-screen flex items-center justify-center p-4 film-grain">

    <div class="w-full max-w-md bg-[#131122] rounded-3xl border border-[#27233f] p-8 shadow-2xl relative">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-[#ff2e75] flex items-center justify-center font-display font-black text-white text-2xl mx-auto shadow-[0_0_25px_rgba(255,46,117,0.5)] mb-3">
                K
            </div>
            <h1 class="font-display font-black text-2xl text-white tracking-tight">
                KRE<span class="text-[#e5ff45]">MA</span> BACKSTAGE
            </h1>
            <p class="text-xs text-[#8e89aa] mt-1">
                Portal Manajemen Festival & Kuratorial ISI Yogyakarta
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-[#2a131b] border border-[#ff2e75] text-[#ff8ba7] text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Email Akun Panitia</label>
                <input type="email" name="email" value="{{ old('email', 'admin@krema.isi.ac.id') }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm transition-colors">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" value="password"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm transition-colors">
            </div>

            <div class="flex items-center justify-between text-xs text-[#8e89aa]">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-[#1a172c] border-[#2e2a4a] text-[#ff2e75] focus:ring-0">
                    <span>Ingat Saya</span>
                </label>
                <span class="text-[11px] text-[#e5ff45]">Default: password</span>
            </div>

            <button type="submit" class="w-full mt-4 py-3.5 rounded-xl bg-[#e5ff45] text-[#090810] font-display font-black text-sm hover:bg-[#d6f030] shadow-[0_0_20px_rgba(229,255,69,0.35)] transition-all">
                Masuk ke Backstage →
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-[#232136] text-center">
            <a href="{{ route('home') }}" class="text-xs text-[#8e89aa] hover:text-[#e5ff45]">
                ← Kembali ke Halaman Utama Festival
            </a>
        </div>
    </div>

</body>
</html>
