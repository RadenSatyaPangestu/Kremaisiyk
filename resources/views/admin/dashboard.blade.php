@extends('layouts.admin')

@section('title', 'Dashboard Backstage — KREMA ISI 2026')

@section('content')
<div class="space-y-8">

    <!-- Top Greeting -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display font-black text-3xl text-white">Ringkasan Festival</h2>
            <p class="text-sm text-[#8e89aa] mt-1">Pantau statistik karya film, pengunjung terdaftar, dan artikel.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.films.create') }}" class="px-4 py-2.5 rounded-xl bg-[#ff2e75] text-white font-bold text-xs sm:text-sm hover:bg-[#e02665] shadow-lg flex items-center gap-2">
                <span>+ Tambah Film</span>
            </a>
            <a href="{{ route('admin.articles.create') }}" class="px-4 py-2.5 rounded-xl bg-[#1e1c31] text-[#e5ff45] font-bold text-xs sm:text-sm border border-[#2e2a4a] hover:border-[#e5ff45] flex items-center gap-2">
                <span>+ Buat Artikel</span>
            </a>
        </div>
    </div>

    <!-- Metric Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="p-5 rounded-2xl bg-[#141224] border border-[#27233f]">
            <div class="flex items-center justify-between text-[#8e89aa] text-xs font-bold uppercase">
                <span>Total Film Terdaftar</span>
                <span class="text-xl">🎬</span>
            </div>
            <div class="mt-3 font-display font-black text-3xl text-white">{{ $totalFilms }}</div>
            <p class="text-[11px] text-[#00f5d4] mt-1 font-semibold">Terkurasi dalam katalog</p>
        </div>

        <div class="p-5 rounded-2xl bg-[#141224] border border-[#27233f]">
            <div class="flex items-center justify-between text-[#8e89aa] text-xs font-bold uppercase">
                <span>Pengunjung Terdaftar</span>
                <span class="text-xl">🎟️</span>
            </div>
            <div class="mt-3 font-display font-black text-3xl text-[#e5ff45]">{{ $totalVisitors }}</div>
            <p class="text-[11px] text-[#8e89aa] mt-1 font-semibold">ID Pass telah digenerate</p>
        </div>

        <div class="p-5 rounded-2xl bg-[#141224] border border-[#27233f]">
            <div class="flex items-center justify-between text-[#8e89aa] text-xs font-bold uppercase">
                <span>Sudah Check-In Gate</span>
                <span class="text-xl">✅</span>
            </div>
            <div class="mt-3 font-display font-black text-3xl text-[#00f5d4]">{{ $checkedInVisitors }}</div>
            <p class="text-[11px] text-[#8e89aa] mt-1 font-semibold">Hadir di area screening</p>
        </div>

        <div class="p-5 rounded-2xl bg-[#141224] border border-[#27233f]">
            <div class="flex items-center justify-between text-[#8e89aa] text-xs font-bold uppercase">
                <span>Artikel Terbit</span>
                <span class="text-xl">📰</span>
            </div>
            <div class="mt-3 font-display font-black text-3xl text-[#ff2e75]">{{ $totalArticles }}</div>
            <p class="text-[11px] text-[#8e89aa] mt-1 font-semibold">Warta & wawancara aktif</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Recent Visitors Table -->
        <div class="lg:col-span-7 bg-[#141224] rounded-2xl border border-[#27233f] p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-display font-bold text-lg text-white">Pendaftar Pengunjung Terbaru</h3>
                <a href="{{ route('admin.visitors') }}" class="text-xs font-bold text-[#e5ff45] hover:underline">
                    Semua Pengunjung →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[#8e89aa] border-b border-[#24213a] uppercase">
                        <tr>
                            <th class="pb-3">Kode Tiket</th>
                            <th class="pb-3">Nama</th>
                            <th class="pb-3">Tipe</th>
                            <th class="pb-3">Check-In</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e1c31]">
                        @forelse($recentVisitors as $visitor)
                            <tr class="hover:bg-[#1a172c]">
                                <td class="py-3 font-mono font-bold text-[#e5ff45]">
                                    <a href="{{ route('visitor.pass', $visitor->ticket_code) }}" target="_blank" class="hover:underline">
                                        {{ $visitor->ticket_code }}
                                    </a>
                                </td>
                                <td class="py-3 font-semibold text-white">{{ $visitor->full_name }}</td>
                                <td class="py-3 text-[#a9a4c4]">{{ $visitor->visitor_type }}</td>
                                <td class="py-3">
                                    <form action="{{ route('admin.visitors.toggle-checkin', $visitor->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded text-[10px] font-bold {{ $visitor->is_checked_in ? 'bg-[#00f5d4]/20 text-[#00f5d4] border border-[#00f5d4]/30' : 'bg-[#2a2642] text-[#8e89aa] hover:text-white' }}">
                                            {{ $visitor->is_checked_in ? 'Sudah Check-In' : 'Tandai Hadir' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-[#8e89aa]">Belum ada pendaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Latest Films List -->
        <div class="lg:col-span-5 bg-[#141224] rounded-2xl border border-[#27233f] p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-display font-bold text-lg text-white">Film di Katalog</h3>
                <a href="{{ route('admin.films.index') }}" class="text-xs font-bold text-[#e5ff45] hover:underline">
                    Kelola Film →
                </a>
            </div>

            <div class="space-y-3">
                @forelse($latestFilms as $film)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl bg-[#19172c] border border-[#25223a]">
                        <img src="{{ $film->poster_url ?? 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?q=80&w=200&auto=format&fit=crop' }}"
                             alt="{{ $film->title }}" class="w-10 h-14 object-cover rounded-lg">
                        <div class="flex-grow min-w-0">
                            <h4 class="font-display font-bold text-sm text-white truncate">{{ $film->title }}</h4>
                            <p class="text-[11px] text-[#8e89aa] truncate">{{ $film->director_name }} · {{ $film->category->name }}</p>
                        </div>
                        <a href="{{ route('admin.films.edit', $film->id) }}" class="text-xs text-[#e5ff45] hover:underline font-semibold">
                            Edit
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-[#8e89aa]">Belum ada film di katalog.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
