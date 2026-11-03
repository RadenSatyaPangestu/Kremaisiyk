@extends('layouts.app')

@section('title', 'Artefak Pass Niskala — ' . $visitor->full_name . ' (' . $visitor->ticket_code . ')')

@section('content')
    <div class="py-16 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto text-center relative z-10">
        <!-- Back to home -->
        <a href="{{ route('home') }}"
            class="btn-niskala-secondary px-4 py-2 text-xs font-mono-code mb-8 uppercase tracking-widest inline-flex items-center gap-2">
            <span>← Kembali ke Panggung Utama Niskala</span>
        </a>

        <div class="flex items-center justify-center gap-2 text-[#BC8133] mb-2">
            <span>✦</span>
            <span class="text-xs font-mono-code uppercase tracking-[0.25em]">
                ARTEFAK IDENTITAS RESMI · KREMA 2026
            </span>
            <span>✦</span>
        </div>

        <h1 class="font-display font-bold text-3xl sm:text-5xl text-[#F2E8CF] tracking-wider mb-3">
            Kartu Pass Kehadiran
        </h1>
        <p class="text-sm text-[#DCC99D]/75 mb-12 max-w-md mx-auto">
            Tunjukkan artefak pass ini kepada penjaga gerbang saat memasuki ruang proyeksi dan pameran KREMA ISI Yogyakarta.
        </p>

        <!-- Pass Card (Horizontal 4:3 Niskala Edition) -->
        <div class="flex flex-col items-center">
            <!-- Dual Antique Brass & Burgundy Straps -->
            <div class="flex items-center justify-between w-full max-w-[540px] px-10">
                <div class="flex flex-col items-center">
                    <div class="w-6 h-10 bg-[#6E2531] border-x border-[#BC8133]/60 flex items-center justify-center">
                        <span class="text-[6px] text-[#DCC99D] font-mono-code uppercase rotate-90 tracking-widest">NISKALA</span>
                    </div>
                    <div class="w-8 h-3 bg-[#18294A] border border-[#BC8133]"></div>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-6 h-10 bg-[#6E2531] border-x border-[#BC8133]/60 flex items-center justify-center">
                        <span class="text-[6px] text-[#DCC99D] font-mono-code uppercase rotate-90 tracking-widest">KREMA26</span>
                    </div>
                    <div class="w-8 h-3 bg-[#18294A] border border-[#BC8133]"></div>
                </div>
            </div>

            <div id="standalonePassCard"
                class="js-tilt-card w-full max-w-[540px] bg-[#18294A] border-2 border-[#BC8133] shadow-[0_25px_65px_rgba(4,9,20,0.95)] overflow-hidden relative text-[#DCC99D] p-6 sm:p-7 flex flex-col justify-between">

                <!-- Inner Double Hairline Gold Border -->
                <div class="absolute inset-2 border border-[#DCC99D]/25 pointer-events-none"></div>

                <!-- 4 Corner Star Ornaments -->
                <span class="absolute top-2.5 left-2.5 text-[#BC8133] text-xs pointer-events-none">✦</span>
                <span class="absolute top-2.5 right-2.5 text-[#BC8133] text-xs pointer-events-none">✦</span>
                <span class="absolute bottom-2.5 left-2.5 text-[#BC8133] text-xs pointer-events-none">✦</span>
                <span class="absolute bottom-2.5 right-2.5 text-[#BC8133] text-xs pointer-events-none">✦</span>

                <!-- Top Header -->
                <div class="relative z-10">
                    <div class="flex items-center justify-between border-b border-[#BC8133]/40 pb-3.5 mb-4">
                        <div class="flex items-center gap-2.5 text-left">
                            <span class="text-[#BC8133] text-lg">✦</span>
                            <div class="leading-none">
                                <span class="font-display font-bold text-xl sm:text-2xl tracking-[0.25em] text-[#F2E8CF]">NISKALA</span>
                                <span class="block text-[8px] font-mono-code text-[#BC8133] tracking-[0.22em] uppercase mt-0.5">
                                    KREMA ISI YOGYAKARTA · 2026
                                </span>
                            </div>
                        </div>

                        <span class="text-[10px] font-mono-code font-bold px-3 py-1 bg-[#6E2531] text-[#F2E8CF] border border-[#BC8133]/60 uppercase tracking-widest">
                            {{ $visitor->visitor_type }}
                        </span>
                    </div>

                    <!-- Main Body: 3-Column Horizontal Grid -->
                    <div class="grid grid-cols-12 gap-4 items-center">
                        <!-- Left Col (Avatar) -->
                        <div class="col-span-4 sm:col-span-3 flex flex-col items-center">
                            <div class="w-24 h-28 overflow-hidden border border-[#BC8133] p-1 bg-[#0E182E]">
                                <img src="{{ $visitor->photo_url ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=300&auto=format&fit=crop' }}"
                                    alt="{{ $visitor->full_name }}" class="w-full h-full object-cover">
                            </div>
                            <span class="text-[8px] font-mono-code text-[#BC8133] mt-1.5 uppercase tracking-[0.2em]">
                                ARKANA AUDIENS
                            </span>
                        </div>

                        <!-- Middle Col (Attendee Details) -->
                        <div class="col-span-8 sm:col-span-6 text-left pl-1">
                            <span class="text-[8px] font-mono-code text-[#BC8133] uppercase tracking-[0.18em]">
                                NAMA PEMEGANG PASS:
                            </span>
                            <h3 class="font-display font-bold text-lg sm:text-xl text-[#F2E8CF] tracking-wider leading-tight mt-0.5 truncate">
                                {{ strtoupper($visitor->full_name) }}
                            </h3>

                            <p class="text-xs text-[#DCC99D]/85 truncate mt-1">
                                {{ $visitor->institution }}
                            </p>

                            <!-- Ticket Code Box -->
                            <div class="mt-2.5 py-1.5 px-3 bg-[#0E182E] border border-[#BC8133]/50 inline-block">
                                <span class="text-[7px] font-mono-code text-[#DCC99D]/60 block uppercase tracking-widest">
                                    NOMOR SERI RASI:
                                </span>
                                <span class="font-mono-code font-bold text-sm text-[#DCC99D] tracking-[0.18em]">
                                    {{ $visitor->ticket_code }}
                                </span>
                            </div>

                            <div class="text-[10px] font-mono-code text-[#DCC99D]/80 mt-2 flex items-center gap-1.5">
                                <span>Status Gerbang:</span>
                                @if($visitor->is_checked_in)
                                    <span class="font-bold text-[#F2E8CF]">✦ Telah Hadir</span>
                                @else
                                    <span class="font-bold text-[#BC8133]">• Terdaftar</span>
                                @endif
                            </div>
                        </div>

                        <!-- Right Col (QR Code) -->
                        <div class="col-span-12 sm:col-span-3 flex sm:flex-col items-center justify-between sm:justify-center border-t sm:border-t-0 sm:border-l border-[#BC8133]/30 pt-3 sm:pt-0 sm:pl-3">
                            <div class="bg-[#F2E8CF] p-2 border border-[#BC8133] flex items-center justify-center"
                                id="standaloneQr"></div>
                            <span class="text-[8px] font-mono-code text-[#DCC99D]/70 sm:mt-2 uppercase tracking-[0.2em] text-center">
                                PINDAI GERBANG
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Bottom Strip -->
                <div class="relative z-10 border-t border-[#BC8133]/35 pt-3 mt-5 flex items-center justify-between text-[8px] font-mono-code text-[#DCC99D]/70 uppercase tracking-[0.18em]">
                    <span>25–28 NOV 2026 · KAMPUS ISI YOGYAKARTA</span>
                    <span class="text-[#BC8133]">NISKALA OFFICIAL PASS</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-wrap gap-4 justify-center">
                <button onclick="downloadStandalonePass()"
                    class="px-6 py-3.5 burgundy-seal font-display font-semibold text-xs tracking-[0.18em] uppercase transition-all flex items-center gap-2 cursor-pointer">
                    <span class="text-[#BC8133] constellation-star-node">✦</span>
                    <span>Unduh Artefak Pass (PNG)</span>
                </button>
                <button onclick="window.print()"
                    class="btn-niskala-secondary px-6 py-3.5 font-mono-code text-xs uppercase tracking-wider flex items-center gap-2 cursor-pointer">
                    <span class="text-[#BC8133] constellation-star-node">✦</span>
                    <span>Cetak Lembar Pass</span>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        new QRCode(document.getElementById("standaloneQr"), {
            text: "{{ $visitor->ticket_code }}|{{ $visitor->qr_code_token }}",
            width: 85,
            height: 85,
            colorDark: "#18294A",
            colorLight: "#F2E8CF",
            correctLevel: QRCode.CorrectLevel.H
        });

        function downloadStandalonePass() {
            const cardElement = document.getElementById("standalonePassCard");
            html2canvas(cardElement, {
                scale: 3,
                backgroundColor: "#18294A",
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = "NISKALA-KREMA26-PASS-{{ $visitor->ticket_code }}.png";
                link.href = canvas.toDataURL("image/png");
                link.click();
            });
        }
    </script>
@endpush
