@extends('layouts.app')

@section('title', 'Artefak Pass Niskala — ' . $visitor->full_name . ' (' . $visitor->ticket_code . ')')

@section('content')
    <div class="pt-24 sm:pt-32 pb-14 sm:pb-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto text-center relative z-10">
        <!-- Back to Home -->
        <div class="mb-8 flex items-center justify-between max-w-[620px] mx-auto">
            <a href="{{ route('home') }}#daftar-pass"
                class="btn-niskala-secondary px-3.5 py-1.5 text-[10px] sm:text-xs font-mono-code uppercase tracking-wider inline-flex items-center gap-1.5">
                <span>← Kembali ke Niskala</span>
            </a>

            <a href="{{ route('visitor.create') }}"
                class="text-[10px] sm:text-xs font-mono-code text-[#BC8133] hover:text-[#FFF8E7] uppercase tracking-wider transition-colors inline-flex items-center gap-1">
                <span>✦ Pahat Paspor Baru</span>
            </a>
        </div>

        <!-- Section Header -->
        <div class="max-w-xl mx-auto mb-8 sm:mb-10">
            <div class="inline-flex items-center gap-2 text-[#BC8133] mb-2">
                <span>✦</span>
                <span class="text-[10px] sm:text-xs font-mono-code uppercase tracking-[0.25em]">
                    ARTEFAK IDENTITAS KOLEKTIBEL · KREMA 2026
                </span>
                <span>✦</span>
            </div>

            <h1 class="font-display font-bold text-2xl sm:text-4xl text-[#F2E8CF] tracking-wider uppercase mb-2">
                Paspor Kenang-Kenangan
            </h1>
            <p class="font-serif-editorial italic text-xs sm:text-sm text-[#DCC99D]/75">
                Simpan atau cetak kartu ini sebagai kenang-kenangan kolektibel kunjungan Anda di KREMA Niskala, Institut Seni Indonesia Yogyakarta.
            </p>
        </div>

        <!-- Collectible Keepsake Note -->
        <div class="max-w-[620px] mx-auto mb-8 text-left">
            <div class="p-4 rounded-lg bg-[#1A1829] border border-[#F5B041]/45 shadow-[0_10px_30px_rgba(245,176,65,0.08)] flex items-start gap-3.5">
                <div class="w-8 h-8 rounded-full bg-[#F5B041]/20 border border-[#F5B041] flex items-center justify-center shrink-0 text-[#F5B041]">
                    ✦
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-display font-bold text-xs sm:text-sm text-[#FFF8E7] tracking-wider uppercase">
                        EDISI KENANG-KENANGAN · KOLEKTIBEL
                    </h3>
                    <p class="text-[11px] sm:text-xs text-[#DCC99D]/85 mt-1 font-sans leading-relaxed">
                        Paspor digital ini diterbitkan khusus sebagai <strong>kenang-kenangan kolektibel</strong> KREMA Niskala (tidak digunakan untuk pemindaian gerbang atau tiket masuk).
                    </p>
                </div>
            </div>
        </div>

        <!-- =================================================================
             THE COLLECTIBLE 4:3 FESTIVAL PASS CARD (PRINT & DOWNLOAD READY)
        ================================================================== -->
        <div class="flex flex-col items-center">
            <!-- Dual Antique Brass Lanyard Hanging Tabs -->
            <div class="flex items-center justify-between w-full max-w-[620px] px-8 sm:px-14">
                <div class="flex flex-col items-center">
                    <div class="w-6 h-8 bg-[#6E2531] border-x border-[#BC8133]/60 flex items-center justify-center shadow-sm">
                        <span class="text-[6px] text-[#DCC99D] font-mono-code uppercase rotate-90 tracking-widest">NISKALA</span>
                    </div>
                    <div class="w-8 h-2.5 bg-[#0F1B2B] border border-[#BC8133]"></div>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-6 h-8 bg-[#6E2531] border-x border-[#BC8133]/60 flex items-center justify-center shadow-sm">
                        <span class="text-[6px] text-[#DCC99D] font-mono-code uppercase rotate-90 tracking-widest">KREMA26</span>
                    </div>
                    <div class="w-8 h-2.5 bg-[#0F1B2B] border border-[#BC8133]"></div>
                </div>
            </div>

            <!-- Standalone Pass Card Container -->
            <div id="standalonePassCard"
                class="js-tilt-card w-full max-w-[620px] bg-[#0E172A] border-2 border-[#BC8133] shadow-[0_25px_65px_rgba(4,9,20,0.95)] overflow-hidden relative text-[#DCC99D] p-6 sm:p-8 flex flex-col justify-between text-left">

                <!-- Inner Double Hairline Gold Border -->
                <div class="absolute inset-2 border border-[#DCC99D]/25 pointer-events-none z-10"></div>

                <!-- 4 Corner Star Constellation Ornaments -->
                <span class="absolute top-2.5 left-2.5 text-[#BC8133] text-xs pointer-events-none z-20">✦</span>
                <span class="absolute top-2.5 right-2.5 text-[#BC8133] text-xs pointer-events-none z-20">✦</span>
                <span class="absolute bottom-2.5 left-2.5 text-[#BC8133] text-xs pointer-events-none z-20">✦</span>
                <span class="absolute bottom-2.5 right-2.5 text-[#BC8133] text-xs pointer-events-none z-20">✦</span>

                <!-- Watermark Background Celestial Astrolabe -->
                <svg class="absolute right-[-40px] top-1/2 -translate-y-1/2 w-64 h-64 text-[#BC8133]/10 pointer-events-none z-0" viewBox="0 0 200 200" fill="none">
                    <circle cx="100" cy="100" r="90" stroke="currentColor" stroke-width="1.2" stroke-dasharray="4 6" />
                    <circle cx="100" cy="100" r="68" stroke="currentColor" stroke-width="0.8" />
                    <circle cx="100" cy="100" r="44" stroke="currentColor" stroke-width="0.8" stroke-dasharray="2 4" />
                </svg>

                <!-- CARD HEADER -->
                <div class="relative z-10 border-b border-[#BC8133]/35 pb-4 mb-5 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="text-[#BC8133] text-xl">✦</span>
                        <div class="leading-none">
                            <span class="font-display font-bold text-xl sm:text-2xl tracking-[0.22em] text-[#FFF8E7]">NISKALA</span>
                            <span class="block text-[7.5px] sm:text-[8px] font-mono-code text-[#BC8133] tracking-[0.2em] uppercase mt-1">
                                KREMA ISI YOGYAKARTA · 2026
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-[9px] sm:text-[10px] font-mono-code font-bold px-3 py-1 bg-[#6E2531] text-[#FFF8E7] border border-[#BC8133]/70 uppercase tracking-wider shadow-sm">
                            {{ $visitor->visitor_type }}
                        </span>
                    </div>
                </div>

                <!-- CARD BODY: 3 COLUMNS -->
                <div class="grid grid-cols-12 gap-5 items-center relative z-10">

                    <!-- Col 1: Portrait Photo & Wax Seal -->
                    <div class="col-span-4 sm:col-span-3 flex flex-col items-center text-center">
                        <div class="relative">
                            <div class="w-24 h-30 sm:w-28 sm:h-34 overflow-hidden border-2 border-[#BC8133] rounded-t-full p-1 bg-[#070D18] shadow-lg">
                                <img src="{{ $visitor->photo_url ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=300&auto=format&fit=crop' }}"
                                    alt="{{ $visitor->full_name }}" class="w-full h-full object-cover rounded-t-full">
                            </div>

                            @if($visitor->is_checked_in)
                                <!-- Verified Official Wax Stamp -->
                                <div class="absolute -bottom-3 -right-2 w-10 h-10 rounded-full bg-[#6E2531] border-2 border-[#F5B041] flex flex-col items-center justify-center text-[#FFF3D1] shadow-2xl rotate-[-12deg]">
                                    <span class="text-[8px] leading-none">✦</span>
                                    <span class="text-[5.5px] font-mono-code uppercase font-bold tracking-tighter leading-none mt-0.5">TERVALIDASI</span>
                                </div>
                            @endif
                        </div>
                        <span class="text-[7.5px] font-mono-code text-[#BC8133] mt-2 uppercase tracking-[0.2em]">
                            PASPOR AUDIENS
                        </span>
                    </div>

                    <!-- Col 2: Identity & Collectible Note (Expanded — QR Removed, Serial Kept) -->
                    <div class="col-span-8 sm:col-span-9 pl-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[7.5px] font-mono-code text-[#BC8133] uppercase tracking-[0.2em] block">
                                NAMA PEMEGANG PASPOR:
                            </span>
                            <h2 class="font-display font-bold text-lg sm:text-2xl text-[#FFF8E7] tracking-wider leading-tight mt-0.5 truncate">
                                {{ strtoupper($visitor->full_name) }}
                            </h2>
                            <p class="text-xs sm:text-sm text-[#DCC99D]/85 truncate mt-0.5">
                                {{ $visitor->institution }}
                            </p>

                            <!-- Serial Code -->
                            <div class="mt-2.5 py-1 px-2.5 bg-[#070D18] border border-[#BC8133]/45 inline-block">
                                <span class="text-[6.5px] font-mono-code text-[#DCC99D]/60 block uppercase tracking-widest">
                                    NOMOR SERI RASI:
                                </span>
                                <span class="font-mono-code font-bold text-xs sm:text-sm text-[#FFF8E7] tracking-[0.18em]">
                                    {{ $visitor->ticket_code }}
                                </span>
                            </div>
                        </div>

                        <!-- COLLECTIBLE EDITION NOTE -->
                        <div class="mt-3.5 pt-3 border-t border-[#BC8133]/30">
                            <div class="p-2.5 rounded bg-[#1A1829]/90 border border-dashed border-[#F5B041]/45">
                                <span class="text-[7.5px] font-mono-code text-[#F5B041] block uppercase tracking-wider font-bold">
                                    ✦ KOLEKSI RESMI PENGUNJUNG
                                </span>
                                <p class="text-[9.5px] text-[#FFF8E7] font-mono-code mt-0.5">
                                    Paspor Kenang-Kenangan KREMA Niskala
                                </p>
                                <p class="text-[8.5px] text-[#DCC99D]/70 font-sans mt-0.5">
                                    Simpan sebagai dokumentasi &amp; kenang-kenangan kunjungan Anda (bukan tiket masuk / scan gerbang).
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- CARD FOOTER STRIP -->
                <div class="relative z-10 border-t border-[#BC8133]/35 pt-3.5 mt-5 flex flex-wrap items-center justify-between gap-2 text-[7.5px] sm:text-[8px] font-mono-code text-[#DCC99D]/70 uppercase tracking-[0.18em]">
                    <span>12–14 JAN 2027 · KAMPUS ISI YOGYAKARTA</span>
                    <span class="text-[#BC8133]">NISKALA OFFICIAL SCREENING PASS</span>
                </div>
            </div>

            <!-- ACTION BUTTONS: EXPORT & PRINT -->
            <div class="mt-8 flex flex-wrap gap-3.5 justify-center max-w-[620px] w-full">
                <button onclick="downloadStandalonePass()"
                    class="flex-1 sm:flex-initial px-6 py-3.5 burgundy-seal font-display font-semibold text-xs tracking-[0.18em] uppercase transition-all flex items-center justify-center gap-2 cursor-pointer shadow-lg">
                    <span class="text-[#BC8133] constellation-star-node">✦</span>
                    <span>Unduh Paspor (PNG)</span>
                </button>
                <button onclick="window.print()"
                    class="flex-1 sm:flex-initial btn-niskala-secondary px-6 py-3.5 font-mono-code text-xs uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer">
                    <span class="text-[#BC8133] constellation-star-node">✦</span>
                    <span>Cetak Lembar Paspor</span>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('modals.cinema-seating')
@endpush

@push('scripts')
    <script>
        // High-Resolution PNG Exporter (anti-clip & portrait-safe)
        async function downloadStandalonePass() {
            const cardElement = document.getElementById("standalonePassCard");
            if (!cardElement) return;
            if (document.fonts && document.fonts.ready) {
                await document.fonts.ready;
            }
            const imgEl = cardElement.querySelector('img');
            let croppedDataUrl = null;
            if (imgEl && imgEl.src) {
                try {
                    const rect = imgEl.getBoundingClientRect();
                    const cw = Math.max(1, Math.round((rect.width || 112) * 3));
                    const ch = Math.max(1, Math.round((rect.height || 140) * 3));
                    const tmp = new Image();
                    tmp.crossOrigin = 'anonymous';
                    await new Promise((res, rej) => { tmp.onload = res; tmp.onerror = rej; tmp.src = imgEl.src; });
                    const off = document.createElement('canvas');
                    off.width = cw; off.height = ch;
                    const ctx = off.getContext('2d');
                    const sr = tmp.naturalWidth / tmp.naturalHeight;
                    const dr = cw / ch;
                    const dw = sr > dr ? ch * sr : cw;
                    const dh = sr > dr ? ch : cw / sr;
                    ctx.drawImage(tmp, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
                    croppedDataUrl = off.toDataURL('image/png');
                } catch (e) {}
            }
            const canvas = await html2canvas(cardElement, {
                scale: 3,
                backgroundColor: "#0B1222",
                useCORS: true,
                allowTaint: false,
                onclone: (clonedDoc) => {
                    const clonedCard = clonedDoc.getElementById("standalonePassCard");
                    if (!clonedCard) return;
                    clonedCard.style.transform = 'none';
                    clonedCard.style.boxShadow = 'none';
                    clonedCard.querySelectorAll('.truncate, h2, p, span').forEach(el => {
                        el.classList.remove('truncate');
                        el.style.overflow = 'visible';
                        el.style.lineHeight = '1.45';
                        el.style.paddingBottom = '4px';
                    });
                    const clonedImg = clonedCard.querySelector('img');
                    if (clonedImg && croppedDataUrl) {
                        clonedImg.src = croppedDataUrl;
                        clonedImg.style.objectFit = 'fill';
                    }
                }
            });
            const link = document.createElement('a');
            link.download = "NISKALA-KREMA26-PASS-{{ $visitor->ticket_code }}.png";
            link.href = canvas.toDataURL("image/png");
            link.click();
        }
    </script>
@endpush
