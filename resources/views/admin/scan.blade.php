@extends('layouts.admin')

@section('title', 'Scanner Gerbang — NISKALA Backstage')

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">

    <!-- Compact Top Status Strip -->
    <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="w-2.5 h-2.5 rounded-full bg-[#2ECC71] animate-pulse"></span>
            <div>
                <h1 class="font-display font-bold text-base text-[#FFF8E7] tracking-[0.18em] uppercase">
                    Scanner Gerbang Masuk
                </h1>
            </div>
        </div>

        <!-- Live Venue Gauges -->
        <div class="flex flex-wrap items-center gap-3 text-xs font-mono-code">
            <div class="px-3 py-1.5 rounded-lg bg-[#050914] border border-[#BC8133]/25 flex items-center gap-2">
                <span class="text-[#DCC99D]/60 uppercase text-[10px]">Studio Utama</span>
                <span id="statMainRatio" class="font-bold text-[#F5B041]">{{ $mainCount }}/{{ $mainVenue['capacity'] ?? 80 }}</span>
            </div>

            <div class="px-3 py-1.5 rounded-lg bg-[#050914] border border-[#BC8133]/25 flex items-center gap-2">
                <span class="text-[#DCC99D]/60 uppercase text-[10px]">Alternatif</span>
                <span id="statOverflowRatio" class="font-bold text-[#38bdf8]">{{ $overflowCount }}/{{ $overflowVenue['capacity'] ?? 150 }}</span>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-[#0F1A30] border border-[#BC8133]/30 text-[#DCC99D] hover:text-[#FFF8E7] transition-colors">
                ← Denah Kursi
            </a>
        </div>
    </div>

    <!-- Main 2-Column Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- LEFT: CAMERA & MANUAL INPUT (COL-SPAN-6) -->
        <div class="lg:col-span-6 space-y-4">

            <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-display font-bold text-xs text-[#FFF8E7] uppercase tracking-wider">Kamera Pemindai QR</span>
                    <label class="inline-flex items-center gap-1.5 text-[11px] font-mono-code text-[#DCC99D]/75 cursor-pointer">
                        <input type="checkbox" id="checkSound" checked class="rounded bg-[#050914] border-[#BC8133]/40 text-[#6E2531] focus:ring-0">
                        <span>Suara</span>
                    </label>
                </div>

                <div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#050914] border border-[#BC8133]/30 flex items-center justify-center">
                    <div id="qrReaderViewport" class="w-full h-full"></div>

                    <div id="camIdlePlaceholder" class="absolute inset-0 flex flex-col items-center justify-center p-5 text-center bg-[#050914]">
                        <button type="button" onclick="startGateCamera()"
                            class="px-4 py-2 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code text-xs uppercase tracking-wider transition-all cursor-pointer">
                            ✦ Aktifkan Kamera QR
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-3 text-[11px] font-mono-code">
                    <button type="button" onclick="toggleGateCamera()"
                        class="px-3 py-1.5 rounded bg-[#0F1A30] hover:bg-[#162647] text-[#FFF8E7] border border-[#BC8133]/30 cursor-pointer">
                        <span id="lblToggleGateCam">Nyalakan Kamera</span>
                    </button>
                    <span id="gateCamStatus" class="text-[#DCC99D]/60">Siaga</span>
                </div>
            </div>

            <!-- Manual Code Form -->
            <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-4">
                <form onsubmit="submitManualGateCode(event)" class="flex gap-2">
                    <input type="text" id="inputManualGateCode" required
                        placeholder="Kode Tiket (KREMA-26-XXXX)..."
                        class="flex-1 px-3.5 py-2 rounded-lg bg-[#050914] border border-[#BC8133]/35 text-[#FFF8E7] font-mono-code text-xs uppercase focus:outline-none focus:border-[#F5B041]">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code text-xs font-bold uppercase cursor-pointer">
                        Verifikasi ↵
                    </button>
                </form>
            </div>
        </div>

        <!-- RIGHT: RESULT & RECENT FEED (COL-SPAN-6) -->
        <div class="lg:col-span-6 space-y-4">

            <!-- Verification Result Box -->
            <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-5 min-h-[250px] flex flex-col justify-between">
                <div id="stateIdle" class="flex flex-col items-center justify-center text-center my-auto py-8">
                    <span class="text-[#BC8133] text-xl mb-1.5">✦</span>
                    <h4 class="font-display font-bold text-sm text-[#FFF8E7] uppercase tracking-wider">Siap Memindai</h4>
                    <p class="text-xs font-mono-code text-[#DCC99D]/60 mt-1">Arahkan QR paspor ke kamera atau ketik kode tiket.</p>
                </div>

                <div id="stateSuccess" class="hidden space-y-3.5 my-auto">
                    <div class="p-3 rounded-lg bg-[#0D211B] border border-[#2ECC71]/50 flex items-center justify-between">
                        <span id="successTitle" class="font-mono-code font-bold text-xs text-[#2ECC71]">✓ Check-In Berhasil</span>
                        <span id="badgeSuccessVenue" class="px-2 py-0.5 rounded bg-[#2ECC71]/20 text-[#2ECC71] font-mono-code font-bold text-[10px]">
                            STUDIO UTAMA
                        </span>
                    </div>

                    <div class="p-3.5 rounded-lg bg-[#050914] border border-[#BC8133]/30 flex items-center gap-3.5">
                        <img id="resPhoto" src="" alt="Foto" class="w-12 h-14 rounded object-cover border border-[#BC8133]/40 shrink-0">
                        <div class="min-w-0 flex-1">
                            <span id="resBadgeType" class="text-[9px] font-mono-code uppercase px-2 py-0.5 rounded bg-[#6E2531] text-[#FFF8E7] inline-block mb-0.5">Pengunjung</span>
                            <h3 id="resName" class="font-display font-bold text-sm text-[#FFF8E7] truncate">NAMA</h3>
                            <p id="resInstitution" class="text-[11px] text-[#DCC99D]/70 truncate">Instansi</p>
                            <span id="resTicketCode" class="text-[11px] font-mono-code text-[#F5B041] block">KREMA-26-XXXX</span>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-lg bg-[#0F1A30] border border-[#F5B041]/50 flex items-center justify-between">
                        <span id="resVenueName" class="font-display font-bold text-xs text-[#FFF8E7]">Studio Utama</span>
                        <span id="resSeatNumber" class="font-mono-code font-bold text-lg text-[#F5B041]">Kursi #01</span>
                    </div>
                </div>

                <div id="stateError" class="hidden my-auto">
                    <div class="p-4 rounded-lg bg-[#261017] border border-[#E74C3C]/60">
                        <h4 id="errTitle" class="font-display font-bold text-xs text-[#F5B7B1] uppercase">Tiket Ditolak</h4>
                        <p id="errMessage" class="text-xs font-mono-code text-[#F5B7B1]/85 mt-1">-</p>
                    </div>
                </div>
            </div>

            <!-- Compact Recent Check-Ins Table -->
            <div class="bg-[#0A1224] border border-[#BC8133]/35 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="font-display font-bold text-xs text-[#FFF8E7] uppercase tracking-wider">Riwayat Masuk Terkini</span>
                    <span class="text-[10px] font-mono-code text-[#BC8133]">10 Terakhir</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-[10px] font-mono-code text-[#BC8133] uppercase border-b border-[#BC8133]/20">
                            <tr>
                                <th class="pb-2">Waktu</th>
                                <th class="pb-2">Nama</th>
                                <th class="pb-2">Kursi</th>
                                <th class="pb-2 text-right">Tiket</th>
                            </tr>
                        </thead>
                        <tbody id="recentFeedBody" class="divide-y divide-[#BC8133]/15 font-mono-code text-[11px]">
                            @forelse($recentCheckedIn as $item)
                                <tr>
                                    <td class="py-2 text-[#DCC99D]/60">{{ $item->checked_in_at?->format('H:i') ?? '-' }}</td>
                                    <td class="py-2 font-sans font-semibold text-[#FFF8E7] truncate max-w-[140px]">{{ $item->full_name }}</td>
                                    <td class="py-2 text-[#2ECC71]">{{ $item->seat_number }}</td>
                                    <td class="py-2 text-[#F5B041] text-right">{{ $item->ticket_code }}</td>
                                </tr>
                            @empty
                                <tr id="emptyFeedRow">
                                    <td colspan="4" class="py-4 text-center text-[#DCC99D]/50">Belum ada check-in.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let gateScanner = null;
    let isGateCamActive = false;
    let audioCtx = null;

    function playBeep(type = 'success') {
        if (!document.getElementById('checkSound')?.checked) return;
        try {
            if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            if (audioCtx.state === 'suspended') audioCtx.resume();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.connect(gain);
            gain.connect(audioCtx.destination);

            if (type === 'success') {
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, audioCtx.currentTime);
                osc.frequency.setValueAtTime(1320, audioCtx.currentTime + 0.08);
                gain.gain.setValueAtTime(0.18, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.3);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.3);
            } else {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(180, audioCtx.currentTime);
                gain.gain.setValueAtTime(0.25, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.4);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.4);
            }
        } catch (e) {}
    }

    async function processGateCode(code) {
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

            document.getElementById('stateIdle').classList.add('hidden');
            document.getElementById('stateSuccess').classList.add('hidden');
            document.getElementById('stateError').classList.add('hidden');

            if (data.success) {
                playBeep('success');
                const v = data.visitor;
                document.getElementById('successTitle').textContent = `✓ ${data.title}`;
                document.getElementById('badgeSuccessVenue').textContent = data.is_overflow ? 'ALTERNATIF' : 'STUDIO UTAMA';
                document.getElementById('resPhoto').src = v.photo_url || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200&auto=format&fit=crop';
                document.getElementById('resBadgeType').textContent = v.visitor_type || 'Pengunjung';
                document.getElementById('resName').textContent = v.full_name;
                document.getElementById('resInstitution').textContent = v.institution || '-';
                document.getElementById('resTicketCode').textContent = v.ticket_code;
                document.getElementById('resVenueName').textContent = v.allocated_venue;
                document.getElementById('resSeatNumber').textContent = v.seat_number;
                document.getElementById('stateSuccess').classList.remove('hidden');

                if (data.stats) {
                    document.getElementById('statMainRatio').textContent = `${data.stats.main_count}/${data.stats.main_capacity}`;
                    document.getElementById('statOverflowRatio').textContent = `${data.stats.overflow_count}/${data.stats.overflow_capacity}`;
                }

                const tbody = document.getElementById('recentFeedBody');
                document.getElementById('emptyFeedRow')?.remove();
                const tr = document.createElement('tr');
                const nowStr = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                tr.innerHTML = `
                    <td class="py-2 text-[#DCC99D]/60">${nowStr}</td>
                    <td class="py-2 font-sans font-semibold text-[#FFF8E7] truncate max-w-[140px]">${v.full_name}</td>
                    <td class="py-2 text-[#2ECC71]">${v.seat_number}</td>
                    <td class="py-2 text-[#F5B041] text-right">${v.ticket_code}</td>
                `;
                tbody.insertBefore(tr, tbody.firstChild);
            } else {
                playBeep('error');
                document.getElementById('errTitle').textContent = data.title || 'Tiket Ditolak';
                document.getElementById('errMessage').textContent = data.message || 'Tidak valid.';
                document.getElementById('stateError').classList.remove('hidden');
            }
        } catch (e) {}
    }

    function submitManualGateCode(e) {
        e.preventDefault();
        const input = document.getElementById('inputManualGateCode');
        const code = input.value.trim();
        if (!code) return;
        processGateCode(code);
        input.value = '';
    }

    function startGateCamera() {
        document.getElementById('camIdlePlaceholder')?.classList.add('hidden');
        if (!gateScanner) gateScanner = new Html5Qrcode("qrReaderViewport");

        gateScanner.start({ facingMode: "environment" }, { fps: 10, qrbox: { width: 220, height: 220 } }, (text) => {
            gateScanner.pause();
            processGateCode(text);
            setTimeout(() => { try { gateScanner.resume(); } catch(e){} }, 2200);
        }).then(() => {
            isGateCamActive = true;
            document.getElementById('gateCamStatus').textContent = "Aktif";
            document.getElementById('lblToggleGateCam').textContent = "Matikan Kamera";
        }).catch(() => {
            document.getElementById('gateCamStatus').textContent = "Gagal";
            document.getElementById('camIdlePlaceholder')?.classList.remove('hidden');
        });
    }

    function toggleGateCamera() {
        if (isGateCamActive && gateScanner) {
            gateScanner.stop().then(() => {
                isGateCamActive = false;
                document.getElementById('gateCamStatus').textContent = "Siaga";
                document.getElementById('lblToggleGateCam').textContent = "Nyalakan Kamera";
                document.getElementById('camIdlePlaceholder')?.classList.remove('hidden');
            });
        } else {
            startGateCamera();
        }
    }
</script>
@endsection
