@extends('layouts.admin')

@section('title', 'Data Pengunjung & Tiket — Admin KREMA')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display font-black text-3xl text-white">Data Pengunjung & Gate Check-in</h2>
            <p class="text-sm text-[#8e89aa] mt-1">Kelola tiket registrasi dan validasi kedatangan pengunjung festival.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-[#141224] border border-[#27233f] text-xs font-bold text-[#e5ff45]">
                Total: {{ $visitors->total() }} Pendaftar
            </span>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-[#141224] rounded-2xl border border-[#27233f] p-4">
        <form action="{{ route('admin.visitors') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, kode tiket (KREMA-26-XXXX)..."
                       class="w-full px-4 py-2.5 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-xs">
            </div>

            <div>
                <select name="type" class="w-full px-3 py-2.5 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-xs">
                    <option value="all">Semua Kategori</option>
                    <option value="Mahasiswa ISI" {{ request('type') == 'Mahasiswa ISI' ? 'selected' : '' }}>Mahasiswa ISI</option>
                    <option value="Pengunjung Umum" {{ request('type') == 'Pengunjung Umum' ? 'selected' : '' }}>Pengunjung Umum</option>
                    <option value="Media & Pers" {{ request('type') == 'Media & Pers' ? 'selected' : '' }}>Media & Pers</option>
                    <option value="Delegasi Seni" {{ request('type') == 'Delegasi Seni' ? 'selected' : '' }}>Delegasi Seni</option>
                </select>
            </div>

            <div class="flex gap-2">
                <select name="status" class="w-2/3 px-3 py-2.5 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-xs">
                    <option value="">Semua Status</option>
                    <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Sudah Hadir (Checked-in)</option>
                    <option value="not_yet" {{ request('status') == 'not_yet' ? 'selected' : '' }}>Belum Hadir</option>
                </select>
                <button type="submit" class="w-1/3 px-3 py-2.5 rounded-xl bg-[#e5ff45] text-[#090810] font-bold text-xs hover:bg-[#d6f030]">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Visitors Table -->
    <div class="bg-[#141224] rounded-2xl border border-[#27233f] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[#8e89aa] bg-[#1a172c] border-b border-[#24213a] uppercase">
                    <tr>
                        <th class="p-4">Foto / Pass</th>
                        <th class="p-4">Kode Tiket</th>
                        <th class="p-4">Nama Lengkap & Email</th>
                        <th class="p-4">Asal Instansi</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Status Kehadiran</th>
                        <th class="p-4 text-right">Aksi Gate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1c31]">
                    @forelse($visitors as $visitor)
                        <tr class="hover:bg-[#181628]">
                            <td class="p-4 w-12">
                                <img src="{{ $visitor->photo_url ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200&auto=format&fit=crop' }}"
                                     alt="{{ $visitor->full_name }}" class="w-9 h-9 object-cover rounded-full border border-[#ff2e75]">
                            </td>
                            <td class="p-4 font-mono font-bold text-[#e5ff45]">
                                <a href="{{ route('visitor.pass', $visitor->ticket_code) }}" target="_blank" class="hover:underline flex items-center gap-1">
                                    <span>{{ $visitor->ticket_code }}</span>
                                    <span class="text-[10px]">↗</span>
                                </a>
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-white text-sm">{{ $visitor->full_name }}</div>
                                <div class="text-[#8e89aa] mt-0.5">{{ $visitor->email }}</div>
                                @if($visitor->phone)
                                    <div class="text-[10px] text-[#6e688b]">WA: {{ $visitor->phone }}</div>
                                @endif
                            </td>
                            <td class="p-4 text-[#c7c2dd]">{{ $visitor->institution }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded bg-[#1e1c31] border border-[#2e2a4a] text-[10px] font-semibold text-[#00f5d4]">
                                    {{ $visitor->visitor_type }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($visitor->is_checked_in)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#00f5d4]/20 text-[#00f5d4] border border-[#00f5d4]/30 text-[10px] font-bold">
                                        <span>✅ Sudah Hadir</span>
                                    </span>
                                    <div class="text-[10px] text-[#8e89aa] mt-0.5">
                                        {{ $visitor->checked_in_at ? $visitor->checked_in_at->format('d M, H:i') : '' }}
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#27233f] text-[#8e89aa] text-[10px] font-medium">
                                        <span>Belum Hadir</span>
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.visitors.toggle-checkin', $visitor->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $visitor->is_checked_in ? 'bg-[#2a131b] text-[#ff8ba7] hover:bg-[#ff2e75] hover:text-white' : 'bg-[#e5ff45] text-[#090810] hover:bg-[#d6f030]' }}">
                                        {{ $visitor->is_checked_in ? 'Batalkan Check-in' : 'Check-In Sekarang' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-[#8e89aa]">Tidak ada data pengunjung yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#24213a]">
            {{ $visitors->links() }}
        </div>
    </div>
</div>
@endsection
