@extends('layouts.admin')

@section('title', 'Daftar Pengunjung — NISKALA Backstage')

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#BC8133]/25 pb-4">
        <div>
            <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] block">MANAJEMEN TIKET</span>
            <h1 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] tracking-wider uppercase mt-0.5">
                Daftar Pengunjung Pameran
            </h1>
        </div>
        <span class="px-3.5 py-1.5 rounded-lg bg-[#0A1224] border border-[#BC8133]/35 text-xs font-mono-code font-bold text-[#F5B041] self-start">
            Total: {{ $visitors->total() }} Pendaftar
        </span>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-[#0A1224] rounded-xl border border-[#BC8133]/35 p-4">
        <form action="{{ route('admin.visitors') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau kode tiket (KREMA-26-XXXX)..."
                       class="w-full px-3.5 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] focus:border-[#F5B041] focus:outline-none text-xs font-mono-code">
            </div>

            <div class="sm:col-span-3">
                <select name="type" class="w-full px-3 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] focus:border-[#F5B041] focus:outline-none text-xs font-mono-code">
                    <option value="all">Semua Kategori</option>
                    <option value="Mahasiswa ISI" {{ request('type') == 'Mahasiswa ISI' ? 'selected' : '' }}>Mahasiswa ISI</option>
                    <option value="Pengunjung Umum" {{ request('type') == 'Pengunjung Umum' ? 'selected' : '' }}>Pengunjung Umum</option>
                    <option value="Media & Pers" {{ request('type') == 'Media & Pers' ? 'selected' : '' }}>Media &amp; Pers</option>
                    <option value="Delegasi Seni" {{ request('type') == 'Delegasi Seni' ? 'selected' : '' }}>Delegasi Seni</option>
                </select>
            </div>

            <div class="sm:col-span-4 flex gap-2">
                <select name="status" class="flex-1 px-3 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] focus:border-[#F5B041] focus:outline-none text-xs font-mono-code">
                    <option value="">Semua Status</option>
                    <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Sudah Hadir</option>
                    <option value="not_yet" {{ request('status') == 'not_yet' ? 'selected' : '' }}>Belum Hadir</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code font-bold text-xs uppercase cursor-pointer">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Visitors Table -->
    <div class="bg-[#0A1224] rounded-xl border border-[#BC8133]/35 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[10px] font-mono-code text-[#BC8133] bg-[#050914] border-b border-[#BC8133]/25 uppercase">
                    <tr>
                        <th class="p-4">Kode Tiket</th>
                        <th class="p-4">Nama &amp; Kontak</th>
                        <th class="p-4">Instansi</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Venue &amp; Kursi</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#BC8133]/15">
                    @forelse($visitors as $visitor)
                        <tr class="hover:bg-[#0F1A30]/50">
                            <td class="p-4 font-mono-code font-bold text-[#F5B041]">
                                <a href="{{ route('visitor.pass', $visitor->ticket_code) }}" target="_blank" class="hover:underline">
                                    {{ $visitor->ticket_code }} ↗
                                </a>
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-[#FFF8E7] text-sm">{{ $visitor->full_name }}</div>
                                <div class="text-[#DCC99D]/65 text-[11px] mt-0.5">{{ $visitor->email }}</div>
                            </td>
                            <td class="p-4 text-[#DCC99D]/80">{{ $visitor->institution }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded bg-[#0F1A30] border border-[#BC8133]/30 text-[10px] font-mono-code text-[#DCC99D]">
                                    {{ $visitor->visitor_type }}
                                </span>
                            </td>
                            <td class="p-4 font-mono-code text-xs">
                                @if($visitor->is_checked_in)
                                    <span class="text-[#2ECC71] font-bold block">{{ $visitor->seat_number ?? 'Hadir' }}</span>
                                    <span class="text-[10px] text-[#DCC99D]/60">{{ $visitor->checked_in_at?->format('d M, H:i') }}</span>
                                @else
                                    <span class="text-[#DCC99D]/40">Belum Hadir</span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.visitors.toggle-checkin', $visitor->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-[11px] font-mono-code font-semibold transition-all cursor-pointer {{ $visitor->is_checked_in ? 'bg-[#261017] text-[#F5B7B1] border border-[#E74C3C]/40 hover:bg-[#3B1722]' : 'bg-[#0D211B] text-[#2ECC71] border border-[#2ECC71]/40 hover:bg-[#14332A]' }}">
                                        {{ $visitor->is_checked_in ? 'Batalkan' : 'Check-In' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-[#DCC99D]/50 font-mono-code">Tidak ada data pengunjung yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($visitors->hasPages())
            <div class="p-4 border-t border-[#BC8133]/20">
                {{ $visitors->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
