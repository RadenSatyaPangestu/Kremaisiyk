@extends('layouts.admin')

@section('title', 'Dashboard & Monitor Kursi — NISKALA Backstage')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">

    <!-- =========================================================================
         PAGE HEADER: CLEAR ORIENTATION AT A GLANCE
    ========================================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#BC8133]/25 pb-4">
        <div>
            <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] block">
                PANEL UTAMA BACKSTAGE
            </span>
            <h1 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] tracking-wider uppercase mt-0.5">
                Monitor Kursi &amp; Kendali Pameran
            </h1>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.scan') }}"
               class="px-4 py-2 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] text-xs font-mono-code font-bold uppercase tracking-wider transition-all shadow-sm">
                Buka Kamera Scanner QR →
            </a>
        </div>
    </div>

    <!-- =========================================================================
         ZONA 1: 3 KARTU ANGKA BESAR (KPI CARDS + PROGRESS BAR)
    ========================================================================== -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <!-- KPI 1: STUDIO UTAMA (80 KURSI) -->
        <div class="bg-[#0A1224] border border-[#BC8133]/40 rounded-xl p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-wider block">
                        VENUE 1 · BIOSKOP TEATER
                    </span>
                    <h2 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider mt-0.5">
                        Studio Utama
                    </h2>
                </div>
                <span id="badgeMainFullTag"
                      class="px-2.5 py-0.5 rounded text-[10px] font-mono-code font-bold uppercase {{ $seatingData['main']['is_full'] ? 'bg-[#6E2531] text-[#FFF8E7] border border-[#F5B041]/50' : 'bg-[#0D211B] text-[#2ECC71] border border-[#2ECC71]/35' }}">
                    {{ $seatingData['main']['is_full'] ? 'Penuh' : 'Tersisa ' . $seatingData['main']['available'] }}
                </span>
            </div>

            <div class="my-3 flex items-baseline gap-2">
                <span id="statHeaderMainOccupied" class="font-mono-code font-bold text-3xl text-[#F5B041]">
                    {{ $seatingData['main']['occupied'] }}
                </span>
                <span class="font-mono-code text-sm text-[#DCC99D]/60">
                    / {{ $seatingData['main']['capacity'] }} Kursi
                </span>
            </div>

            <div>
                <div class="w-full h-2 rounded-full bg-[#050914] overflow-hidden border border-[#BC8133]/25">
                    <div id="statMainProgressBar" class="h-full bg-[#F5B041] transition-all duration-500"
                         style="width: {{ $seatingData['main']['percent'] }}%"></div>
                </div>
                <div class="flex justify-between text-[10px] font-mono-code text-[#DCC99D]/60 mt-1.5">
                    <span>Keterisian Teater</span>
                    <span id="statMainPctText">{{ $seatingData['main']['percent'] }}%</span>
                </div>
            </div>
        </div>

        <!-- KPI 2: RUANG ALTERNATIF (150 TEMPAT) -->
        <div class="bg-[#0A1224] border border-[#BC8133]/40 rounded-xl p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10px] font-mono-code text-[#38bdf8] uppercase tracking-wider block">
                        VENUE 2 · AREA OVERFLOW
                    </span>
                    <h2 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider mt-0.5">
                        Ruang Alternatif
                    </h2>
                </div>
                <span class="px-2.5 py-0.5 rounded bg-[#0B192E] border border-[#38bdf8]/35 text-[#38bdf8] text-[10px] font-mono-code uppercase">
                    Layar 2
                </span>
            </div>

            <div class="my-3 flex items-baseline gap-2">
                <span id="statHeaderOverflowOccupied" class="font-mono-code font-bold text-3xl text-[#38bdf8]">
                    {{ $seatingData['overflow']['occupied'] }}
                </span>
                <span class="font-mono-code text-sm text-[#DCC99D]/60">
                    / {{ $seatingData['overflow']['capacity'] }} Tempat
                </span>
            </div>

            <div>
                <div class="w-full h-2 rounded-full bg-[#050914] overflow-hidden border border-[#BC8133]/25">
                    <div id="statOverflowBar" class="h-full bg-[#38bdf8] transition-all duration-500"
                         style="width: {{ $seatingData['overflow']['percent'] }}%"></div>
                </div>
                <div class="flex justify-between text-[10px] font-mono-code text-[#DCC99D]/60 mt-1.5">
                    <span>Otomatis aktif saat Studio Utama penuh</span>
                    <span id="statOverflowPct">{{ $seatingData['overflow']['percent'] }}%</span>
                </div>
            </div>
        </div>

        <!-- KPI 3: TOTAL KEHADIRAN PENGUNJUNG -->
        <div class="bg-[#0A1224] border border-[#BC8133]/40 rounded-xl p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10px] font-mono-code text-[#2ECC71] uppercase tracking-wider block">
                        REKAPITULASI TIKET
                    </span>
                    <h2 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider mt-0.5">
                        Total Kehadiran
                    </h2>
                </div>
                <a href="{{ route('admin.visitors') }}" class="text-[10px] font-mono-code text-[#F5B041] hover:underline uppercase">
                    Lihat Tabel →
                </a>
            </div>

            <div class="my-3 flex items-baseline gap-2">
                <span id="statTotalCheckedIn" class="font-mono-code font-bold text-3xl text-[#2ECC71]">
                    {{ $checkedInVisitors }}
                </span>
                <span class="font-mono-code text-sm text-[#DCC99D]/60">
                    Hadir (dari {{ $totalVisitors }} Terdaftar)
                </span>
            </div>

            <div class="pt-2 border-t border-[#BC8133]/20 flex items-center justify-between text-[11px] font-mono-code text-[#DCC99D]/75">
                <span>Katalog Film: <strong class="text-[#FFF8E7]">{{ $totalFilms }}</strong></span>
                <span>Artikel: <strong class="text-[#FFF8E7]">{{ $totalArticles }}</strong></span>
            </div>
        </div>

    </div>

    <!-- =========================================================================
         ZONA 2 & 3: PETA KURSI (KIRI) + PANEL ALAT KERJA (KANAN)
    ========================================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- =================================================================
             ZONA 2 (KIRI - 8 KOLOM): PETA 80 KURSI STUDIO UTAMA
        ================================================================== -->
        <div class="lg:col-span-8 bg-[#0A1224] border border-[#BC8133]/40 rounded-xl p-5 sm:p-6">

            <!-- Judul & Instruksi Singkat Peta Kursi -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-5 border-b border-[#BC8133]/20">
                <div>
                    <h3 class="font-display font-bold text-base text-[#FFF8E7] uppercase tracking-wider">
                        Peta Kursi Studio Utama (A1 – H10)
                    </h3>
                    <p class="text-xs text-[#DCC99D]/70 mt-0.5">
                        Klik kursi <strong>Kosong</strong> untuk mengisi manual, atau klik kursi <strong>Terisi</strong> untuk melihat detail/mengosongkan.
                    </p>
                </div>

                <!-- Legenda Warna Jelas -->
                <div class="flex items-center gap-4 text-xs font-mono-code shrink-0 bg-[#050914] px-3 py-1.5 rounded-lg border border-[#BC8133]/25">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded bg-[#0F1A30] border border-[#BC8133]/40 inline-block"></span>
                        <span class="text-[#DCC99D]/80">Kosong</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded bg-[#6E2531] border border-[#F5B041] inline-block"></span>
                        <span class="text-[#FFF8E7] font-bold">Terisi</span>
                    </div>
                </div>
            </div>

            <!-- Visual Layar Proyektor Melengkung -->
            <div class="relative w-full max-w-md mx-auto text-center pt-1 pb-5">
                <div class="absolute inset-x-10 top-0 h-12 bg-gradient-to-b from-[#F5B041]/12 to-transparent pointer-events-none blur-sm"></div>
                <div class="relative z-10 w-full h-6 rounded-t-[50px] border-t-2 border-x border-[#F5B041]/80 bg-gradient-to-b from-[#F5B041]/20 to-transparent flex items-center justify-center">
                    <span class="text-[9px] font-mono-code uppercase tracking-[0.35em] text-[#FFF8E7] font-bold">
                        ✦ LAYAR PROYEKTOR BIOSKOP ✦
                    </span>
                </div>
            </div>

            <!-- Grid 80 Kursi (Baris A-H, Kolom 1-10) — Bersih Hanya Kode Kursi -->
            <div class="overflow-x-auto pb-2">
                <div class="min-w-[520px] max-w-xl mx-auto space-y-2">
                    @php
                        $rowLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
                        $seatsByRow = collect($seatingData['main']['seats'])->groupBy('row');
                    @endphp

                    @foreach($rowLetters as $row)
                        <div class="flex items-center gap-2.5">
                            <!-- Label Baris Kiri -->
                            <span class="w-5 text-center font-mono-code font-bold text-xs text-[#BC8133]">{{ $row }}</span>

                            <div class="flex-1 flex items-center justify-between gap-2">
                                @php $rowSeats = $seatsByRow->get($row, collect()); @endphp

                                <!-- Blok Kiri (Kursi 1-5) -->
                                <div class="grid grid-cols-5 gap-1.5 flex-1">
                                    @foreach($rowSeats->where('col', '<=', 5) as $seat)
                                        <button type="button"
                                            id="seatBtn-{{ $seat['index'] }}"
                                            onclick="handleSeatClick({{ $seat['index'] }})"
                                            data-index="{{ $seat['index'] }}"
                                            data-code="{{ $seat['code'] }}"
                                            data-occupied="{{ $seat['is_occupied'] ? 'true' : 'false' }}"
                                            data-occupant="{{ $seat['occupant'] ?? '' }}"
                                            data-fullname="{{ $seat['full_name'] ?? '' }}"
                                            data-ticket="{{ $seat['ticket_code'] ?? '' }}"
                                            data-visitor-id="{{ $seat['visitor_id'] ?? '' }}"
                                            data-role="{{ $seat['visitor_type'] ?? '' }}"
                                            data-institution="{{ $seat['institution'] ?? '' }}"
                                            data-time="{{ $seat['checked_in_at'] ?? '' }}"
                                            title="{{ $seat['is_occupied'] ? $seat['code'] . ' — Terisi: ' . $seat['full_name'] . ' (' . $seat['ticket_code'] . ')' : $seat['code'] . ' — Kosong (Klik untuk isi)' }}"
                                            class="seat-tile h-9 rounded-lg border font-mono-code text-xs font-bold transition-all flex items-center justify-center cursor-pointer {{ $seat['is_occupied'] ? 'bg-[#6E2531] border-[#F5B041] text-[#FFF8E7] shadow-sm hover:brightness-110' : 'bg-[#0F1A30] border-[#BC8133]/30 text-[#DCC99D]/75 hover:border-[#F5B041] hover:text-[#FFF8E7]' }}">
                                            {{ $seat['code'] }}
                                        </button>
                                    @endforeach
                                </div>

                                <!-- Lorong Jalan Tengah (Aisle) -->
                                <div class="w-6 text-center shrink-0">
                                    <span class="text-[9px] font-mono-code text-[#BC8133]/40">│</span>
                                </div>

                                <!-- Blok Kanan (Kursi 6-10) -->
                                <div class="grid grid-cols-5 gap-1.5 flex-1">
                                    @foreach($rowSeats->where('col', '>', 5) as $seat)
                                        <button type="button"
                                            id="seatBtn-{{ $seat['index'] }}"
                                            onclick="handleSeatClick({{ $seat['index'] }})"
                                            data-index="{{ $seat['index'] }}"
                                            data-code="{{ $seat['code'] }}"
                                            data-occupied="{{ $seat['is_occupied'] ? 'true' : 'false' }}"
                                            data-occupant="{{ $seat['occupant'] ?? '' }}"
                                            data-fullname="{{ $seat['full_name'] ?? '' }}"
                                            data-ticket="{{ $seat['ticket_code'] ?? '' }}"
                                            data-visitor-id="{{ $seat['visitor_id'] ?? '' }}"
                                            data-role="{{ $seat['visitor_type'] ?? '' }}"
                                            data-institution="{{ $seat['institution'] ?? '' }}"
                                            data-time="{{ $seat['checked_in_at'] ?? '' }}"
                                            title="{{ $seat['is_occupied'] ? $seat['code'] . ' — Terisi: ' . $seat['full_name'] . ' (' . $seat['ticket_code'] . ')' : $seat['code'] . ' — Kosong (Klik untuk isi)' }}"
                                            class="seat-tile h-9 rounded-lg border font-mono-code text-xs font-bold transition-all flex items-center justify-center cursor-pointer {{ $seat['is_occupied'] ? 'bg-[#6E2531] border-[#F5B041] text-[#FFF8E7] shadow-sm hover:brightness-110' : 'bg-[#0F1A30] border-[#BC8133]/30 text-[#DCC99D]/75 hover:border-[#F5B041] hover:text-[#FFF8E7]' }}">
                                            {{ $seat['code'] }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Label Baris Kanan -->
                            <span class="w-5 text-center font-mono-code font-bold text-xs text-[#BC8133]">{{ $row }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- =================================================================
             ZONA 3 (KANAN - 4 KOLOM): PANEL KENDALI & ALAT KERJA JELAS
        ================================================================== -->
        <div class="lg:col-span-4 space-y-5">

            <!-- KOTAK 1: CHECK-IN TIKET MANUAL CEPAT -->
            <div class="bg-[#0A1224] border border-[#BC8133]/40 rounded-xl p-5">
                <span class="text-[10px] font-mono-code text-[#F5B041] uppercase tracking-wider block">
                    ALAT 1 · GERBANG MASUK
                </span>
                <h3 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider mt-0.5 mb-2">
                    Check-In Kode Tiket
                </h3>
                <p class="text-xs text-[#DCC99D]/70 mb-3">
                    Ketik nomor tiket pengunjung untuk langsung mengalokasikan kursi:
                </p>

                <form onsubmit="handleQuickTicketCheckin(event)" class="flex gap-2">
                    <input type="text" id="dashQuickTicketInput" required
                           placeholder="Contoh: KREMA-26-0001"
                           class="flex-1 px-3 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/40 text-[#FFF8E7] font-mono-code text-xs uppercase focus:outline-none focus:border-[#F5B041]">
                    <button type="submit"
                            class="px-3.5 py-2 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code text-xs font-bold uppercase cursor-pointer shrink-0">
                        Check-In
                    </button>
                </form>

                <!-- Feedback Box Hasil Check-In Cepat -->
                <div id="quickCheckinFeedback" class="hidden mt-3 p-3 rounded-lg text-xs font-mono-code"></div>
            </div>

            <!-- KOTAK 2: ALAT SIMULASI PENGISI KURSI (UJI COBA) -->
            <div class="bg-[#0A1224] border border-[#BC8133]/40 rounded-xl p-5">
                <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-wider block">
                    ALAT 2 · SIMULASI KAPASITAS
                </span>
                <h3 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider mt-0.5 mb-1">
                    Simulasi Isi Kursi Otomatis
                </h3>
                <p class="text-xs text-[#DCC99D]/70 mb-3.5">
                    Gunakan tombol di bawah untuk menguji pengisian kursi &amp; pengalihan overflow:
                </p>

                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="triggerSeatSimulation('add_one')"
                            class="py-2 px-3 rounded-lg bg-[#0F1A30] hover:bg-[#162647] border border-[#BC8133]/40 text-xs font-mono-code font-bold text-[#FFF8E7] transition-colors cursor-pointer text-left flex items-center justify-between">
                        <span>Isi 1 Kursi</span>
                        <span class="text-[#2ECC71]">+1</span>
                    </button>

                    <button type="button" onclick="triggerSeatSimulation('add_ten')"
                            class="py-2 px-3 rounded-lg bg-[#0F1A30] hover:bg-[#162647] border border-[#BC8133]/40 text-xs font-mono-code font-bold text-[#FFF8E7] transition-colors cursor-pointer text-left flex items-center justify-between">
                        <span>Isi 10 Kursi</span>
                        <span class="text-[#F5B041]">+10</span>
                    </button>

                    <button type="button" onclick="triggerSeatSimulation('fill_main')"
                            class="col-span-2 py-2.5 px-3.5 rounded-lg bg-[#6E2531]/85 hover:bg-[#6E2531] border border-[#F5B041]/60 text-xs font-mono-code font-bold text-[#FFF8E7] transition-colors cursor-pointer flex items-center justify-between">
                        <span>Penuhi Studio Utama</span>
                        <span class="text-[#F5B041]">80 / 80 Kursi</span>
                    </button>

                    <button type="button" onclick="triggerSeatSimulation('fill_overflow')"
                            class="col-span-2 py-2 px-3.5 rounded-lg bg-[#0B192E] hover:bg-[#122847] border border-[#38bdf8]/40 text-xs font-mono-code font-bold text-[#38bdf8] transition-colors cursor-pointer flex items-center justify-between">
                        <span>Isi Ruang Alternatif</span>
                        <span>+15 Tempat</span>
                    </button>
                </div>

                <div class="mt-3 pt-3 border-t border-[#BC8133]/20">
                    <button type="button" onclick="confirmResetAllSeats()"
                            class="w-full py-2 px-3 rounded-lg bg-[#261017] hover:bg-[#3B1722] border border-[#E74C3C]/45 text-xs font-mono-code font-semibold text-[#F5B7B1] transition-colors cursor-pointer text-center">
                        Kosongkan Semua Kursi (Reset ke 0)
                    </button>
                </div>
            </div>

            <!-- KOTAK 3: LOG AKTIVITAS ALOKASI TERKINI -->
            <div class="bg-[#0A1224] border border-[#BC8133]/40 rounded-xl p-5">
                <div class="flex items-center justify-between mb-2.5">
                    <h3 class="font-display font-bold text-xs text-[#FFF8E7] uppercase tracking-wider">
                        Riwayat Aktivitas Kursi
                    </h3>
                    <span class="text-[10px] font-mono-code text-[#2ECC71]">● LIVE</span>
                </div>

                <div id="seatingEventLog" class="space-y-1.5 max-h-[180px] overflow-y-auto text-[11px] font-mono-code pr-1">
                    <div class="p-2.5 rounded-lg bg-[#050914] border border-[#BC8133]/20 text-[#DCC99D]/70">
                        Sistem siap. Klik kursi di denah atau gunakan tombol di atas.
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- =========================================================================
     MODAL 1: ISI KURSI SPESIFIK (SAAT KLIK KURSI KOSONG)
========================================================================== -->
<div id="modalAssignSeat" class="fixed inset-0 z-50 bg-[#03060E]/90 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-[#0A1224] border border-[#BC8133]/50 rounded-xl max-w-sm w-full p-5 relative shadow-2xl">
        <button type="button" onclick="closeModalAssignSeat()" class="absolute right-4 top-3.5 text-[#DCC99D]/60 hover:text-[#FFF8E7] text-lg cursor-pointer">&times;</button>

        <div class="flex items-center gap-3 mb-4">
            <span id="modalAssignSeatCodeBadge" class="w-10 h-10 rounded-lg bg-[#6E2531] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code font-bold text-sm flex items-center justify-center">
                A1
            </span>
            <div>
                <h3 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider">Isi Kursi Manual</h3>
                <p id="modalAssignSeatLabel" class="text-[11px] font-mono-code text-[#BC8133]">Studio Utama</p>
            </div>
        </div>

        <form id="formAssignSeat" onsubmit="submitAssignSpecificSeat(event)" class="space-y-3.5">
            <input type="hidden" id="assignSeatIndex" name="seat_index" value="">

            <div>
                <label class="block text-[10px] font-mono-code text-[#DCC99D]/75 uppercase mb-1">Pilih dari Pendaftar Terdaftar</label>
                <select id="assignVisitorSelect" name="visitor_id" class="w-full px-3 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] text-xs font-mono-code focus:outline-none focus:border-[#F5B041]">
                    <option value="">-- Buat Tamu Baru / Otomatis --</option>
                    @foreach($unassignedVisitors as $uv)
                        <option value="{{ $uv->id }}">{{ $uv->full_name }} ({{ $uv->ticket_code }})</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-2 border-t border-[#BC8133]/20 space-y-2">
                <span class="block text-[10px] font-mono-code text-[#DCC99D]/75 uppercase">Atau Ketik Nama Tamu Baru</span>
                <input type="text" id="assignGuestName" placeholder="Nama Lengkap Pengunjung"
                    class="w-full px-3 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] text-xs focus:outline-none focus:border-[#F5B041]">
                <input type="text" id="assignGuestInst" placeholder="Asal Instansi (Opsional)"
                    class="w-full px-3 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] text-xs focus:outline-none focus:border-[#F5B041]">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeModalAssignSeat()" class="px-3.5 py-1.5 rounded-lg bg-[#0F1A30] text-[#DCC99D]/80 text-xs font-mono-code cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] text-xs font-mono-code font-bold cursor-pointer">
                    Simpan Kursi ✓
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL 2: DETAIL KURSI TERISI (SAAT KLIK KURSI TERISI)
========================================================================== -->
<div id="modalDetailSeat" class="fixed inset-0 z-50 bg-[#03060E]/90 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-[#0A1224] border border-[#BC8133]/50 rounded-xl max-w-sm w-full p-5 relative shadow-2xl">
        <button type="button" onclick="closeModalDetailSeat()" class="absolute right-4 top-3.5 text-[#DCC99D]/60 hover:text-[#FFF8E7] text-lg cursor-pointer">&times;</button>

        <div class="flex items-center gap-3 mb-4">
            <span id="modalDetailSeatCode" class="w-10 h-10 rounded-lg bg-[#6E2531] border border-[#F5B041] text-[#FFF8E7] font-mono-code font-bold text-sm flex items-center justify-center">
                A1
            </span>
            <div class="min-w-0">
                <span class="text-[10px] font-mono-code text-[#F5B041] uppercase block">Detail Pemegang Kursi</span>
                <h3 id="modalDetailOccupantName" class="font-display font-bold text-sm text-[#FFF8E7] truncate">Nama</h3>
            </div>
        </div>

        <div class="space-y-2 bg-[#050914] p-3.5 rounded-lg border border-[#BC8133]/25 text-xs font-mono-code">
            <div class="flex justify-between">
                <span class="text-[#DCC99D]/60">Kode Tiket</span>
                <span id="modalDetailTicketCode" class="text-[#F5B041] font-bold">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-[#DCC99D]/60">Kategori</span>
                <span id="modalDetailVisitorType" class="text-[#FFF8E7]">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-[#DCC99D]/60">Instansi</span>
                <span id="modalDetailInstitution" class="text-[#FFF8E7] truncate max-w-[170px]">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-[#DCC99D]/60">Waktu Masuk</span>
                <span id="modalDetailCheckInTime" class="text-[#2ECC71]">-</span>
            </div>
        </div>

        <div class="flex items-center justify-between gap-2 pt-4">
            <button type="button" onclick="releaseCurrentSeat()"
                class="px-3.5 py-1.5 rounded-lg bg-[#261017] hover:bg-[#3B1722] border border-[#E74C3C]/50 text-[#F5B7B1] text-xs font-mono-code cursor-pointer">
                Kosongkan Kursi
            </button>
            <a id="modalDetailPassLink" href="#" target="_blank"
                class="px-3.5 py-1.5 rounded-lg bg-[#0F1A30] border border-[#BC8133]/40 text-[#F5B041] text-xs font-mono-code">
                Lihat Paspor ↗
            </a>
        </div>
    </div>
</div>

<script>
    let currentActiveSeatIndex = null;
    let currentActiveSeatVisitorId = null;

    function handleSeatClick(seatIndex) {
        const btn = document.getElementById(`seatBtn-${seatIndex}`);
        if (!btn) return;

        const isOccupied = btn.getAttribute('data-occupied') === 'true';
        const code = btn.getAttribute('data-code');
        currentActiveSeatIndex = seatIndex;

        if (isOccupied) {
            currentActiveSeatVisitorId = btn.getAttribute('data-visitor-id');
            document.getElementById('modalDetailSeatCode').textContent = code;
            document.getElementById('modalDetailOccupantName').textContent = btn.getAttribute('data-fullname') || 'Penonton';
            document.getElementById('modalDetailTicketCode').textContent = btn.getAttribute('data-ticket') || '-';
            document.getElementById('modalDetailVisitorType').textContent = btn.getAttribute('data-role') || 'Pengunjung';
            document.getElementById('modalDetailInstitution').textContent = btn.getAttribute('data-institution') || '-';
            document.getElementById('modalDetailCheckInTime').textContent = btn.getAttribute('data-time') || '-';

            const ticket = btn.getAttribute('data-ticket');
            const passLink = document.getElementById('modalDetailPassLink');
            if (passLink && ticket) passLink.href = `/pass/${ticket}`;
            document.getElementById('modalDetailSeat').classList.remove('hidden');
        } else {
            document.getElementById('assignSeatIndex').value = seatIndex;
            document.getElementById('modalAssignSeatCodeBadge').textContent = code;
            document.getElementById('modalAssignSeatLabel').textContent = `Kursi #${String(seatIndex).padStart(2, '0')} (${code}) · Studio Utama`;
            document.getElementById('modalAssignSeat').classList.remove('hidden');
        }
    }

    function closeModalAssignSeat() {
        document.getElementById('modalAssignSeat').classList.add('hidden');
    }

    function closeModalDetailSeat() {
        document.getElementById('modalDetailSeat').classList.add('hidden');
    }

    async function triggerSeatSimulation(action) {
        try {
            const res = await fetch("{{ route('admin.seats.simulate') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ action })
            });
            const data = await res.json();
            if (data.success) {
                updateDashboardSeatingDOM(data.venues);
                logEvent(data.message);
            }
        } catch (e) {}
    }

    async function confirmResetAllSeats() {
        if (!confirm("Kosongkan seluruh kursi Studio Utama & Ruang Alternatif ke 0?")) return;
        try {
            const res = await fetch("{{ route('admin.seats.reset-all') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            });
            const data = await res.json();
            if (data.success) {
                updateDashboardSeatingDOM(data.venues);
                logEvent("Seluruh kursi telah direset kembali ke 0.");
            }
        } catch (e) {}
    }

    async function submitAssignSpecificSeat(e) {
        e.preventDefault();
        const seatIndex = document.getElementById('assignSeatIndex').value;
        const visitorId = document.getElementById('assignVisitorSelect').value;
        const guestName = document.getElementById('assignGuestName').value;
        const guestInst = document.getElementById('assignGuestInst').value;

        try {
            const res = await fetch("{{ route('admin.seats.assign') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    seat_index: seatIndex,
                    visitor_id: visitorId,
                    full_name: guestName,
                    institution: guestInst
                })
            });
            const data = await res.json();
            if (data.success) {
                closeModalAssignSeat();
                updateDashboardSeatingDOM(data.venues);
                logEvent(data.message);
                document.getElementById('assignGuestName').value = '';
                document.getElementById('assignGuestInst').value = '';
            } else {
                alert(data.message || "Gagal menetapkan kursi.");
            }
        } catch (err) {}
    }

    async function releaseCurrentSeat() {
        try {
            const res = await fetch("{{ route('admin.seats.release') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    seat_index: currentActiveSeatIndex,
                    visitor_id: currentActiveSeatVisitorId
                })
            });
            const data = await res.json();
            if (data.success) {
                closeModalDetailSeat();
                updateDashboardSeatingDOM(data.venues);
                logEvent(data.message);
            }
        } catch (err) {}
    }

    async function handleQuickTicketCheckin(e) {
        e.preventDefault();
        const input = document.getElementById('dashQuickTicketInput');
        const feedback = document.getElementById('quickCheckinFeedback');
        const code = input.value.trim();
        if (!code) return;

        try {
            const res = await fetch("{{ route('admin.scan.process') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ code })
            });
            const data = await res.json();
            feedback.classList.remove('hidden');

            if (data.success) {
                const v = data.visitor;
                feedback.className = 'mt-3 p-3 rounded-lg bg-[#0D211B] border border-[#2ECC71]/50 text-[#2ECC71] text-xs font-mono-code';
                feedback.innerHTML = `✓ <strong>${v.full_name}</strong> berhasil masuk → <strong>${v.seat_number}</strong>`;
                input.value = '';
                if (data.venues) updateDashboardSeatingDOM(data.venues);
                logEvent(`Check-In: ${v.full_name} → ${v.seat_number}`);
            } else {
                feedback.className = 'mt-3 p-3 rounded-lg bg-[#261017] border border-[#E74C3C]/50 text-[#F5B7B1] text-xs font-mono-code';
                feedback.textContent = `✕ ${data.message || 'Tiket tidak ditemukan / sudah masuk.'}`;
            }
        } catch (err) {}
    }

    function updateDashboardSeatingDOM(venues) {
        if (!venues) return;
        const main = venues.main;
        const overflow = venues.overflow;

        document.getElementById('statHeaderMainOccupied').textContent = main.occupied;
        document.getElementById('statMainProgressBar').style.width = `${main.percent}%`;
        document.getElementById('statMainPctText').textContent = `${main.percent}%`;

        document.getElementById('statHeaderOverflowOccupied').textContent = overflow.occupied;
        document.getElementById('statOverflowBar').style.width = `${overflow.percent}%`;
        document.getElementById('statOverflowPct').textContent = `${overflow.percent}%`;

        document.getElementById('statTotalCheckedIn').textContent = main.occupied + overflow.occupied;

        const badgeFull = document.getElementById('badgeMainFullTag');
        if (badgeFull) {
            if (main.is_full) {
                badgeFull.className = 'px-2.5 py-0.5 rounded text-[10px] font-mono-code font-bold uppercase bg-[#6E2531] text-[#FFF8E7] border border-[#F5B041]/50';
                badgeFull.textContent = 'Penuh';
            } else {
                badgeFull.className = 'px-2.5 py-0.5 rounded text-[10px] font-mono-code font-bold uppercase bg-[#0D211B] text-[#2ECC71] border border-[#2ECC71]/35';
                badgeFull.textContent = `Tersisa ${main.available}`;
            }
        }

        if (main.seats && Array.isArray(main.seats)) {
            main.seats.forEach(s => {
                const btn = document.getElementById(`seatBtn-${s.index}`);
                if (!btn) return;

                btn.setAttribute('data-occupied', s.is_occupied ? 'true' : 'false');
                btn.setAttribute('data-occupant', s.occupant || '');
                btn.setAttribute('data-fullname', s.full_name || '');
                btn.setAttribute('data-ticket', s.ticket_code || '');
                btn.setAttribute('data-visitor-id', s.visitor_id || '');
                btn.setAttribute('data-role', s.visitor_type || '');
                btn.setAttribute('data-institution', s.institution || '');
                btn.setAttribute('data-time', s.checked_in_at || '');

                if (s.is_occupied) {
                    btn.className = 'seat-tile h-9 rounded-lg border font-mono-code text-xs font-bold transition-all flex items-center justify-center cursor-pointer bg-[#6E2531] border-[#F5B041] text-[#FFF8E7] shadow-sm hover:brightness-110';
                    btn.textContent = s.code;
                    btn.title = `${s.code} — Terisi: ${s.full_name} (${s.ticket_code})`;
                } else {
                    btn.className = 'seat-tile h-9 rounded-lg border font-mono-code text-xs font-bold transition-all flex items-center justify-center cursor-pointer bg-[#0F1A30] border-[#BC8133]/30 text-[#DCC99D]/75 hover:border-[#F5B041] hover:text-[#FFF8E7]';
                    btn.textContent = s.code;
                    btn.title = `${s.code} — Kosong (Klik untuk isi)`;
                }
            });
        }
    }

    function logEvent(msg) {
        const logBox = document.getElementById('seatingEventLog');
        if (!logBox) return;
        const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const item = document.createElement('div');
        item.className = 'p-2.5 rounded-lg bg-[#050914] border border-[#BC8133]/20 text-[#FFF8E7] flex items-start gap-2';
        item.innerHTML = `<span class="text-[#F5B041] shrink-0">${time}</span> <span>${msg}</span>`;
        logBox.insertBefore(item, logBox.firstChild);
    }
</script>
@endsection
