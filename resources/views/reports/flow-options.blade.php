<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Opsi &amp; Alur Pendaftaran — Pameran KREMA ISI 2026</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,400..600;1,9..144,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#070C18] text-[#DCC99D] selection:bg-[#6E2531] selection:text-[#FFF8E7] niskala-grain min-h-screen font-sans antialiased">

    <!-- =========================================================================
         STICKY PRESENTATION TOP BAR (NAVIGATION & QUICK DEMO LINKS)
    ========================================================================== -->
    <header class="sticky top-0 z-40 bg-[#070C18]/90 backdrop-blur-md border-b border-[#BC8133]/25">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-7 h-7 rounded bg-[#6E2531] border border-[#BC8133]/60 flex items-center justify-center text-[#FFF8E7] text-xs font-display font-bold">
                    ✦
                </span>
                <div>
                    <span class="font-display font-bold text-xs sm:text-sm text-[#FFF8E7] tracking-[0.18em] uppercase">
                        NISKALA · DOKUMEN PRESENTASI ALUR
                    </span>
                </div>
            </div>

            <!-- Section Jump Links & Demo Shortcuts -->
            <div class="flex items-center gap-2 sm:gap-3 text-[11px] font-mono-code">
                <a href="#konteks" class="hidden md:inline-block px-2.5 py-1 text-[#DCC99D]/75 hover:text-[#FFF8E7]">1. Konteks</a>
                <a href="#opsi-alur" class="hidden md:inline-block px-2.5 py-1 text-[#DCC99D]/75 hover:text-[#FFF8E7]">2. Opsi Alur</a>
                <a href="#matriks" class="hidden md:inline-block px-2.5 py-1 text-[#DCC99D]/75 hover:text-[#FFF8E7]">3. Matriks</a>
                <a href="#rekomendasi" class="hidden md:inline-block px-2.5 py-1 text-[#DCC99D]/75 hover:text-[#FFF8E7]">4. Rekomendasi</a>

                <span class="hidden md:inline-block text-[#BC8133]/30">|</span>

                <a href="{{ route('visitor.create') }}" target="_blank"
                   class="px-3 py-1.5 rounded bg-[#0F1A30] hover:bg-[#162647] border border-[#BC8133]/40 text-[#F5B041] transition-colors">
                    Demo Registrasi ↗
                </a>
                <a href="{{ route('admin.dashboard') }}" target="_blank"
                   class="px-3 py-1.5 rounded bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/50 text-[#FFF8E7] font-bold transition-colors">
                    Demo Admin ↗
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-5 sm:px-8 py-10 sm:py-14 space-y-14">

        <!-- =====================================================================
             SLIDE 1: JUDUL EKSEKUTIF & KONTEKS MASALAH
        ====================================================================== -->
        <section id="konteks" class="space-y-8">
            <div class="border-b border-[#BC8133]/25 pb-7">
                <div class="inline-flex items-center gap-2 text-[11px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] mb-2">
                    <span>✦ LAPORAN EVALUASI SISTEM TIKET &amp; KURSI</span>
                </div>
                <h1 class="font-display font-bold text-2xl sm:text-4xl text-[#FFF8E7] tracking-[0.1em] uppercase leading-snug">
                    Opsi &amp; Rekomendasi Alur Pendaftaran Pameran KREMA ISI 2026
                </h1>
                <p class="text-sm sm:text-base text-[#DCC99D]/80 mt-2.5 max-w-3xl leading-relaxed">
                    Kajian komparatif mekanisme registrasi pengunjung dan pengalokasian kursi untuk mengoptimalkan keterisian ruang teater tanpa menimbulkan bangku kosong (*no-show*).
                </p>
            </div>

            <!-- 3 Kartu Konteks Utama -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Card 1: Kapasitas -->
                <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[10px] font-mono-code text-[#BC8133] uppercase tracking-wider mb-2">
                            <span>01 · KAPASITAS RUANG</span>
                            <span>2 VENUE</span>
                        </div>
                        <h3 class="font-display font-bold text-base text-[#FFF8E7] uppercase tracking-wider">
                            Kuota Kursi Terbatas
                        </h3>
                        <p class="text-xs text-[#DCC99D]/75 mt-2 leading-relaxed">
                            Pemutaran karya terbagi menjadi ruang utama berkapasitas terbatas dan ruang penyangga terbuka:
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#BC8133]/20 space-y-2 text-xs font-mono-code">
                        <div class="flex items-center justify-between">
                            <span class="text-[#DCC99D]/70">Studio Utama (Teater)</span>
                            <span class="font-bold text-[#F5B041]">80 Kursi (A1–H10)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#DCC99D]/70">Ruang Alternatif</span>
                            <span class="font-bold text-[#38bdf8]">150 Tempat</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Risiko Tiket Gratis -->
                <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[10px] font-mono-code text-[#E74C3C] uppercase tracking-wider mb-2">
                            <span>02 · TANTANGAN UTAMA</span>
                            <span>ACARA GRATIS</span>
                        </div>
                        <h3 class="font-display font-bold text-base text-[#FFF8E7] uppercase tracking-wider">
                            Tingkat No-Show 30%–50%
                        </h3>
                        <p class="text-xs text-[#DCC99D]/75 mt-2 leading-relaxed">
                            Pada pameran gratis, pendaftar online sering kali memesan tiket jauh hari namun batal hadir di hari-H tanpa konfirmasi.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#BC8133]/20 text-xs font-mono-code">
                        <div class="flex items-center justify-between">
                            <span class="text-[#DCC99D]/70">Risiko Booking Kursi Online</span>
                            <span class="px-2 py-0.5 rounded bg-[#261017] text-[#F5B7B1] border border-[#E74C3C]/40 text-[10px]">
                                Bangku Kosong (Ghost Seats)
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Target Operasional -->
                <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[10px] font-mono-code text-[#2ECC71] uppercase tracking-wider mb-2">
                            <span>03 · TARGET KURATORIAL</span>
                            <span>100% TERISI</span>
                        </div>
                        <h3 class="font-display font-bold text-base text-[#FFF8E7] uppercase tracking-wider">
                            Optimalisasi Studio Utama
                        </h3>
                        <p class="text-xs text-[#DCC99D]/75 mt-2 leading-relaxed">
                            Memastikan seluruh 80 kursi Studio Utama benar-benar diduduki oleh pengunjung yang hadir secara fisik di lokasi pameran.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#BC8133]/20 text-xs font-mono-code">
                        <div class="flex items-center justify-between">
                            <span class="text-[#DCC99D]/70">Target Okupansi Riil</span>
                            <span class="font-bold text-[#2ECC71]">80 / 80 Penonton Fisik</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================================
             SLIDE 2: VISUALISASI 3 OPSI ALUR PENDAFTARAN
        ====================================================================== -->
        <section id="opsi-alur" class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-[#BC8133]/25 pb-4">
                <div>
                    <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] block">BAGIAN II · BEDAH ARSITEKTUR ALUR</span>
                    <h2 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] uppercase tracking-wider mt-1">
                        Perbandingan Visual 3 Opsi Alur Pendaftaran
                    </h2>
                </div>
                <span class="text-xs font-mono-code text-[#DCC99D]/60">3 Skenario Mekanisme Tiket &amp; Kursi</span>
            </div>

            <div class="space-y-6">

                <!-- =============================================================
                     OPSI 1: HYBRID GATE ALLOCATION (DIREKOMENDASIKAN / SAAT INI)
                ============================================================= -->
                <div class="bg-[#0A1224] border-2 border-[#F5B041]/70 rounded-2xl p-6 shadow-[0_15px_50px_rgba(0,0,0,0.6)] relative">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-md bg-[#6E2531] border border-[#F5B041] text-[#FFF8E7] font-mono-code font-bold text-xs uppercase">
                                OPSI 1 · SISTEM SAAT INI
                            </span>
                            <h3 class="font-display font-bold text-lg text-[#FFF8E7] uppercase tracking-wider">
                                Hybrid Gate Allocation (FCFS di Meja Gerbang)
                            </h3>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#0D211B] border border-[#2ECC71]/50 text-[#2ECC71] font-mono-code font-bold text-xs">
                            ★ REKOMENDASI UTAMA
                        </span>
                    </div>

                    <!-- Visual Stepper Flowchart -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/30 relative">
                            <span class="text-[10px] font-mono-code text-[#F5B041] font-bold block mb-1">TAHAP 1 · ONLINE</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Registrasi Pass</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Isi data diri di web tanpa perlu pusing memilih kursi.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/30 relative">
                            <span class="text-[10px] font-mono-code text-[#F5B041] font-bold block mb-1">TAHAP 2 · TIKET QR</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Paspor 4:3 Terbit</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Dapat kode QR unik (`KREMA-26-XXXX`) sebagai bukti akses masuk.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/30 relative">
                            <span class="text-[10px] font-mono-code text-[#2ECC71] font-bold block mb-1">TAHAP 3 · HARI-H</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Scan QR di Gerbang</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Panitia scan QR saat pengunjung tiba secara fisik di lokasi.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#0D211B]/70 border border-[#2ECC71]/50 relative">
                            <span class="text-[10px] font-mono-code text-[#2ECC71] font-bold block mb-1">TAHAP 4 · ALOKASI</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Kursi Terkunci Otomatis</div>
                            <p class="text-[11px] text-[#DCC99D]/85 mt-1">Hadir #1–80 masuk Studio Utama; #81+ otomatis ke Ruang Alternatif.</p>
                        </div>
                    </div>

                    <!-- Visual Simulation Bar & Pros/Cons -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 pt-4 border-t border-[#BC8133]/20 items-center">
                        <!-- Mini Visual Representation of Cinema Occupancy -->
                        <div class="lg:col-span-5 bg-[#050914] border border-[#BC8133]/25 rounded-xl p-4">
                            <div class="flex items-center justify-between text-[10px] font-mono-code mb-2">
                                <span class="text-[#DCC99D]/70 uppercase">SIMULASI HARI-H STUDIO UTAMA</span>
                                <span class="text-[#2ECC71] font-bold">80/80 HADIR FISIK (100%)</span>
                            </div>
                            <!-- 16 Mini Seat Blocks Representing 80 Seats -->
                            <div class="grid grid-cols-8 gap-1.5 my-2">
                                @for($i = 1; $i <= 16; $i++)
                                    <div class="h-5 rounded bg-[#2ECC71]/25 border border-[#2ECC71] flex items-center justify-center text-[8px] font-mono-code text-[#2ECC71] font-bold">
                                        ✓
                                    </div>
                                @endfor
                            </div>
                            <p class="text-[10px] font-mono-code text-[#DCC99D]/60 mt-2">
                                ✦ Semua kursi diberikan hanya kepada penonton yang sudah berdiri di gerbang. Nol bangku kosong.
                            </p>
                        </div>

                        <!-- Pros & Cons -->
                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="p-3.5 rounded-xl bg-[#0D211B]/30 border border-[#2ECC71]/25">
                                <span class="font-mono-code font-bold text-[10px] text-[#2ECC71] uppercase block mb-1.5">✓ Kelebihan Utama</span>
                                <ul class="space-y-1 text-[#DCC99D]/85 list-disc list-inside">
                                    <li><strong>0% Kursi Hantu</strong>: Studio Utama dijamin penuh.</li>
                                    <li>Registrasi online sangat cepat &amp; simpel.</li>
                                    <li>Adil: yang datang lebih awal dapat kursi utama.</li>
                                </ul>
                            </div>
                            <div class="p-3.5 rounded-xl bg-[#1F0F15]/40 border border-[#BC8133]/25">
                                <span class="font-mono-code font-bold text-[10px] text-[#F5B041] uppercase block mb-1.5">! Catatan Operasional</span>
                                <ul class="space-y-1 text-[#DCC99D]/75 list-disc list-inside">
                                    <li>Perlu edukasi di tiket bahwa nomor kursi didapatkan saat scan di lokasi.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================
                     OPSI 2: PILIH KURSI ONLINE LANGSUNG (ALA BIOSKOP XXI/CGV)
                ============================================================= -->
                <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-2xl p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-md bg-[#0F1A30] border border-[#BC8133]/40 text-[#DCC99D] font-mono-code font-bold text-xs uppercase">
                                OPSI 2 · ALTERNATIF A
                            </span>
                            <h3 class="font-display font-bold text-lg text-[#FFF8E7] uppercase tracking-wider">
                                Full Online Seat Selection (Pilih Kursi Saat Daftar di Web)
                            </h3>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#261017] border border-[#E74C3C]/50 text-[#F5B7B1] font-mono-code text-xs">
                            Risiko Tinggi Bangku Kosong
                        </span>
                    </div>

                    <!-- Visual Stepper Flowchart -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/25">
                            <span class="text-[10px] font-mono-code text-[#BC8133] font-bold block mb-1">TAHAP 1 · WEB</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Buka Denah Online</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Pendaftar melihat 80 kursi Studio Utama di form registrasi.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/25">
                            <span class="text-[10px] font-mono-code text-[#BC8133] font-bold block mb-1">TAHAP 2 · PILIH</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Klik Kursi A1–H10</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Memilih nomor kursi spesifik dari rumah sebelum mengisi form.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/25">
                            <span class="text-[10px] font-mono-code text-[#BC8133] font-bold block mb-1">TAHAP 3 · LOCK</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Kursi Langsung Dikunci</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Kursi otomatis berstatus penuh dan tidak bisa dipilih orang lain.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#261017]/60 border border-[#E74C3C]/40">
                            <span class="text-[10px] font-mono-code text-[#F5B7B1] font-bold block mb-1">TAHAP 4 · HARI-H</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Rawan Ghost Seats</div>
                            <p class="text-[11px] text-[#F5B7B1]/80 mt-1">Jika 35% pemesan batal datang, 28 kursi bioskop tampak bolong.</p>
                        </div>
                    </div>

                    <!-- Visual Simulation Bar & Pros/Cons -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 pt-4 border-t border-[#BC8133]/20 items-center">
                        <!-- Mini Visual Representation of Ghost Seats -->
                        <div class="lg:col-span-5 bg-[#050914] border border-[#BC8133]/25 rounded-xl p-4">
                            <div class="flex items-center justify-between text-[10px] font-mono-code mb-2">
                                <span class="text-[#DCC99D]/70 uppercase">SIMULASI HARI-H STUDIO UTAMA</span>
                                <span class="text-[#F5B7B1] font-bold">~35% BANGKU KOSONG (NO-SHOW)</span>
                            </div>
                            <div class="grid grid-cols-8 gap-1.5 my-2">
                                @for($i = 1; $i <= 16; $i++)
                                    @if(in_array($i, [3, 6, 7, 11, 14, 15]))
                                        <div class="h-5 rounded bg-[#261017] border border-[#E74C3C] flex items-center justify-center text-[8px] font-mono-code text-[#F5B7B1]" title="Dipesan online tapi tidak hadir">
                                            ✕
                                        </div>
                                    @else
                                        <div class="h-5 rounded bg-[#2ECC71]/25 border border-[#2ECC71] flex items-center justify-center text-[8px] font-mono-code text-[#2ECC71]">
                                            ✓
                                        </div>
                                    @endif
                                @endfor
                            </div>
                            <p class="text-[10px] font-mono-code text-[#F5B7B1]/80 mt-2">
                                ✕ Kursi merah = Sudah di-booking online tapi orangnya tidak datang. Penonton di luar tidak bisa masuk.
                            </p>
                        </div>

                        <!-- Pros & Cons -->
                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="p-3.5 rounded-xl bg-[#0D211B]/20 border border-[#BC8133]/20">
                                <span class="font-mono-code font-bold text-[10px] text-[#2ECC71] uppercase block mb-1.5">✓ Kelebihan</span>
                                <ul class="space-y-1 text-[#DCC99D]/80 list-disc list-inside">
                                    <li>Pengalaman interaktif mirip bioskop komersial (XXI/CGV).</li>
                                    <li>Penonton tahu nomor kursinya sejak dari rumah.</li>
                                </ul>
                            </div>
                            <div class="p-3.5 rounded-xl bg-[#261017]/40 border border-[#E74C3C]/30">
                                <span class="font-mono-code font-bold text-[10px] text-[#F5B7B1] uppercase block mb-1.5">✕ Kelemahan Fatal</span>
                                <ul class="space-y-1 text-[#DCC99D]/80 list-disc list-inside">
                                    <li>Kuota 80 kursi langsung habis dipesan dalam sekejap, namun saat pemutaran banyak kursi kosong.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================
                     OPSI 3: RESERVASI ONLINE + AUTO-RELEASE H-15 MENIT
                ============================================================= -->
                <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-2xl p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-md bg-[#0F1A30] border border-[#BC8133]/40 text-[#DCC99D] font-mono-code font-bold text-xs uppercase">
                                OPSI 3 · ALTERNATIF B
                            </span>
                            <h3 class="font-display font-bold text-lg text-[#FFF8E7] uppercase tracking-wider">
                                Pilih Kursi Online + Hangus Otomatis H-15 Menit
                            </h3>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#1F1A10] border border-[#F5B041]/50 text-[#F5B041] font-mono-code text-xs">
                            Butuh Disiplin Waktu Ketat
                        </span>
                    </div>

                    <!-- Visual Stepper Flowchart -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-5">
                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/25">
                            <span class="text-[10px] font-mono-code text-[#BC8133] font-bold block mb-1">TAHAP 1 · BOOKING</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Pilih Kursi Online</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Pendaftar memilih kursi A1–H10 saat registrasi di web.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/25">
                            <span class="text-[10px] font-mono-code text-[#F5B041] font-bold block mb-1">TAHAP 2 · BATAS WAKTU</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Wajib Scan H-15 Menit</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Wajib hadir fisik &amp; scan QR minimal 15 menit sebelum acara.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/25">
                            <span class="text-[10px] font-mono-code text-[#E74C3C] font-bold block mb-1">TAHAP 3 · AUTO-RELEASE</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Terlambat = Hangus</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Pada H-15 menit, kursi yang belum check-in otomatis dilepas.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#050914] border border-[#BC8133]/25">
                            <span class="text-[10px] font-mono-code text-[#38bdf8] font-bold block mb-1">TAHAP 4 · PENGGANTI</span>
                            <div class="font-display font-bold text-xs text-[#FFF8E7] uppercase">Diberikan ke Antrean</div>
                            <p class="text-[11px] text-[#DCC99D]/70 mt-1">Kursi yang hangus dialokasikan untuk penonton *walk-in* di lokasi.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pt-3 border-t border-[#BC8133]/20">
                        <div class="p-3.5 rounded-xl bg-[#0D211B]/20 border border-[#BC8133]/20">
                            <span class="font-mono-code font-bold text-[10px] text-[#2ECC71] uppercase block mb-1">✓ Kelebihan</span>
                            <p class="text-[#DCC99D]/80">Penonton tetap bisa pilih kursi online, namun bangku kosong bisa diisi ulang saat acara akan dimulai.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#1F1A10]/60 border border-[#F5B041]/30">
                            <span class="font-mono-code font-bold text-[10px] text-[#F5B041] uppercase block mb-1">! Risiko di Meja Gerbang</span>
                            <p class="text-[#DCC99D]/80">Rawan perdebatan di gerbang apabila pemegang tiket datang terlambat 5 menit dan mendapati kursinya sudah diberikan ke orang lain.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- =====================================================================
             SLIDE 3: MATRIKS PERBANDINGAN INDIKATOR
        ====================================================================== -->
        <section id="matriks" class="space-y-5">
            <div class="border-b border-[#BC8133]/25 pb-4">
                <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] block">BAGIAN III · TABEL EVALUASI</span>
                <h2 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] uppercase tracking-wider mt-1">
                    Matriks Perbandingan Kinerja Sistem
                </h2>
            </div>

            <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#050914] text-[10px] font-mono-code text-[#BC8133] uppercase border-b border-[#BC8133]/25">
                            <tr>
                                <th class="p-4">Indikator Penilaian</th>
                                <th class="p-4 text-[#F5B041]">Opsi 1: Gate FCFS (Saat Ini) ★</th>
                                <th class="p-4">Opsi 2: Pilih Kursi Online</th>
                                <th class="p-4">Opsi 3: Online + Auto-Release</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#BC8133]/15">
                            <tr class="hover:bg-[#0F1A30]/50">
                                <td class="p-4 font-semibold text-[#FFF8E7]">Keterisian Riil Studio Utama (80 Kursi)</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded bg-[#0D211B] text-[#2ECC71] border border-[#2ECC71]/40 font-mono-code font-bold text-[10px]">
                                        100% Optimal (80/80)
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded bg-[#261017] text-[#F5B7B1] border border-[#E74C3C]/40 font-mono-code text-[10px]">
                                        50% – 70% (Rawan Bolong)
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded bg-[#0D211B] text-[#2ECC71] border border-[#2ECC71]/40 font-mono-code text-[10px]">
                                        90% – 95%
                                    </span>
                                </td>
                            </tr>

                            <tr class="hover:bg-[#0F1A30]/50">
                                <td class="p-4 font-semibold text-[#FFF8E7]">Risiko Bangku Hantu (No-Show)</td>
                                <td class="p-4 font-mono-code text-[#2ECC71] font-bold">0% (Tidak Ada)</td>
                                <td class="p-4 font-mono-code text-[#F5B7B1]">Tinggi (30%–50%)</td>
                                <td class="p-4 font-mono-code text-[#F5B041]">Rendah</td>
                            </tr>

                            <tr class="hover:bg-[#0F1A30]/50">
                                <td class="p-4 font-semibold text-[#FFF8E7]">Kecepatan Registrasi User</td>
                                <td class="p-4 text-[#FFF8E7]">Sangat Cepat (&lt; 30 detik)</td>
                                <td class="p-4 text-[#DCC99D]/75">Sedang (Pilih kursi dulu)</td>
                                <td class="p-4 text-[#DCC99D]/75">Sedang</td>
                            </tr>

                            <tr class="hover:bg-[#0F1A30]/50">
                                <td class="p-4 font-semibold text-[#FFF8E7]">Potensi Komplain di Meja Gerbang</td>
                                <td class="p-4 text-[#2ECC71]">Sangat Minim</td>
                                <td class="p-4 text-[#F5B7B1]">Tinggi (Kuota web cepat habis)</td>
                                <td class="p-4 text-[#F5B041]">Sedang (Komplain kursi hangus)</td>
                            </tr>

                            <tr class="hover:bg-[#0F1A30]/50">
                                <td class="p-4 font-semibold text-[#FFF8E7]">Status Kesiapan Sistem Web</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded bg-[#6E2531] text-[#FFF8E7] border border-[#F5B041]/50 font-mono-code font-bold text-[10px]">
                                        ✓ 100% Siap Pakai
                                    </span>
                                </td>
                                <td class="p-4 font-mono-code text-[#DCC99D]/60">Perlu Ubah Form Registrasi</td>
                                <td class="p-4 font-mono-code text-[#DCC99D]/60">Perlu Timer Auto-Release</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- =====================================================================
             SLIDE 4: REKOMENDASI KEPUTUSAN & PANEL LIVE DEMO
        ====================================================================== -->
        <section id="rekomendasi" class="bg-[#0A1224] border-2 border-[#BC8133]/50 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#BC8133]/25 pb-5">
                <div>
                    <span class="text-[10px] font-mono-code text-[#F5B041] uppercase tracking-[0.25em] block">BAGIAN IV · KESIMPULAN &amp; DEMO LANGSUNG</span>
                    <h2 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] uppercase tracking-wider mt-1">
                        Rekomendasi Alur &amp; Simulasi Sistem
                    </h2>
                </div>
                <span class="px-3.5 py-1.5 rounded-lg bg-[#6E2531] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code text-xs font-bold self-start">
                    Rekomendasi: Opsi 1 (Hybrid Gate FCFS)
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs sm:text-sm leading-relaxed text-[#DCC99D]/85">
                <div class="space-y-2">
                    <h4 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider">
                        1. Mengapa Opsi 1 Paling Ideal untuk Pameran?
                    </h4>
                    <p>
                        Untuk pameran karya dengan tiket gratis, prioritas utama adalah memastikan <strong>80 kursi Studio Utama penuh oleh penonton fisik</strong> saat sesi pemutaran berlangsung, sekaligus tetap menampung pengunjung ke-81 dst. secara tertib di Ruang Alternatif.
                    </p>
                </div>

                <div class="space-y-2">
                    <h4 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider">
                        2. Fleksibilitas Jika Ingin Beralih ke Opsi 2
                    </h4>
                    <p>
                        Seluruh fondasi visual <strong>Denah Bioskop 80 Kursi (A1–H10)</strong> sudah tersedia di sistem kita. Apabila panitia memutuskan ingin memindahkan pemilihan kursi ke halaman registrasi pengunjung (Opsi 2), komponen denah sudah siap diaktifkan kapan saja.
                    </p>
                </div>
            </div>

            <!-- Interactive Live Demo Buttons for Presentation -->
            <div class="pt-4 border-t border-[#BC8133]/25">
                <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-wider block mb-3">
                    ✦ PINTASAN DEMO LANGSUNG SAAT PRESENTASI:
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <a href="{{ route('visitor.create') }}" target="_blank"
                       class="p-4 rounded-xl bg-[#050914] hover:bg-[#0F1A30] border border-[#BC8133]/35 hover:border-[#F5B041] transition-all flex items-center justify-between group">
                        <div>
                            <span class="text-[10px] font-mono-code text-[#F5B041] block">DEMO 01 · USER</span>
                            <span class="font-display font-bold text-xs text-[#FFF8E7] uppercase mt-0.5 block">Halaman Registrasi Tiket</span>
                        </div>
                        <span class="text-[#BC8133] group-hover:text-[#F5B041] font-mono-code text-sm">↗</span>
                    </a>

                    <a href="{{ route('visitor.pass', $sampleTicket) }}" target="_blank"
                       class="p-4 rounded-xl bg-[#050914] hover:bg-[#0F1A30] border border-[#BC8133]/35 hover:border-[#F5B041] transition-all flex items-center justify-between group">
                        <div>
                            <span class="text-[10px] font-mono-code text-[#2ECC71] block">DEMO 02 · PASPOR 4:3</span>
                            <span class="font-display font-bold text-xs text-[#FFF8E7] uppercase mt-0.5 block">Tiket &amp; Peta Kursi Penonton</span>
                        </div>
                        <span class="text-[#BC8133] group-hover:text-[#F5B041] font-mono-code text-sm">↗</span>
                    </a>

                    <a href="{{ route('admin.dashboard') }}" target="_blank"
                       class="p-4 rounded-xl bg-[#6E2531]/80 hover:bg-[#6E2531] border border-[#F5B041]/60 transition-all flex items-center justify-between group">
                        <div>
                            <span class="text-[10px] font-mono-code text-[#F5B041] block">DEMO 03 · BACKSTAGE</span>
                            <span class="font-display font-bold text-xs text-[#FFF8E7] uppercase mt-0.5 block">Simulasi Denah &amp; Scanner</span>
                        </div>
                        <span class="text-[#FFF8E7] font-mono-code text-sm">↗</span>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <footer class="border-t border-[#BC8133]/20 py-6 text-center text-[11px] font-mono-code text-[#DCC99D]/50">
        NISKALA · PAMERAN KARYA KREMA ISI YOGYAKARTA 2026
    </footer>

</body>
</html>

