<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Article;
use App\Models\Visitor;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar.');
    }

    public function dashboard()
    {
        $totalFilms = Film::count();
        $totalVisitors = Visitor::count();
        $checkedInVisitors = Visitor::where('is_checked_in', true)->count();
        $totalArticles = Article::count();
        $recentVisitors = Visitor::orderBy('created_at', 'desc')->take(8)->get();
        $latestFilms = Film::with('category')->orderBy('created_at', 'desc')->take(5)->get();

        $seatingData = $this->buildSeatingData();
        $mainVenue = config('festival.venues.main', [
            'name' => 'Studio Utama (Bioskop Mini FSRD)',
            'capacity' => 80,
        ]);
        $overflowVenue = config('festival.venues.overflow', [
            'name' => 'Ruang Alternatif (Panggung Terbuka & Layar 2)',
            'capacity' => 150,
        ]);

        $unassignedVisitors = Visitor::where('is_checked_in', false)
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();

        return view('admin.dashboard', compact(
            'totalFilms',
            'totalVisitors',
            'checkedInVisitors',
            'totalArticles',
            'recentVisitors',
            'latestFilms',
            'seatingData',
            'mainVenue',
            'overflowVenue',
            'unassignedVisitors'
        ));
    }

    public function visitors(Request $request)
    {
        $query = Visitor::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('ticket_code', 'like', "%{$search}%")
                  ->orWhere('institution', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('visitor_type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'checked_in') {
                $query->where('is_checked_in', true);
            } elseif ($request->status === 'not_yet') {
                $query->where('is_checked_in', false);
            }
        }

        $visitors = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.visitors.index', compact('visitors'));
    }

    public function toggleCheckIn($id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->is_checked_in = !$visitor->is_checked_in;
        $visitor->checked_in_at = $visitor->is_checked_in ? now() : null;
        if (!$visitor->is_checked_in) {
            $visitor->allocated_venue = null;
            $visitor->seat_number = null;
            $visitor->checkin_operator = null;
        } else if (empty($visitor->allocated_venue)) {
            $mainCap = (int) config('festival.venues.main.capacity', 80);
            $currentMain = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Studio Utama%')->count();
            if ($currentMain < $mainCap) {
                $visitor->allocated_venue = config('festival.venues.main.name', 'Studio Utama (Bioskop Mini FSRD)');
                $visitor->seat_number = sprintf('Kursi #%02d', $currentMain + 1);
            } else {
                $currentOverflow = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Ruang Alternatif%')->count();
                $visitor->allocated_venue = config('festival.venues.overflow.name', 'Ruang Alternatif (Panggung Terbuka & Layar 2)');
                $visitor->seat_number = sprintf('Tempat #%02d', $currentOverflow + 1);
            }
            $visitor->checkin_operator = Auth::user()->name ?? 'Panitia Gerbang';
        }
        $visitor->save();

        return back()->with('success', 'Status check-in untuk ' . $visitor->full_name . ' (' . $visitor->ticket_code . ') berhasil diperbarui.');
    }

    /**
     * Show Gatekeeper QR Scanner Page.
     */
    public function scanPage()
    {
        $mainVenue = config('festival.venues.main', [
            'name' => 'Studio Utama (Bioskop Mini FSRD)',
            'capacity' => 80,
        ]);
        $overflowVenue = config('festival.venues.overflow', [
            'name' => 'Ruang Alternatif (Panggung Terbuka & Layar 2)',
            'capacity' => 150,
        ]);

        $mainCount = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Studio Utama%')
            ->count();

        $overflowCount = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Ruang Alternatif%')
            ->count();

        $recentCheckedIn = Visitor::where('is_checked_in', true)
            ->orderBy('checked_in_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.scan', compact(
            'mainVenue',
            'overflowVenue',
            'mainCount',
            'overflowCount',
            'recentCheckedIn'
        ));
    }

    /**
     * Process QR code or ticket code scan at festival gate.
     */
    public function processScan(Request $request)
    {
        $rawCode = trim($request->input('code', ''));

        if (empty($rawCode)) {
            return response()->json([
                'success' => false,
                'error_type' => 'EMPTY_INPUT',
                'title' => 'Input Kosong',
                'message' => 'Silakan pindai kode QR atau ketik nomor seri tiket.',
            ], 400);
        }

        // Clean & parse code (e.g. KREMA-26-XXXX, or KREMA-26-XXXX|qr_token, or URL)
        $ticketCode = $rawCode;
        $qrToken = null;

        if (preg_match('/pass\/([A-Za-z0-9\-]+)/', $rawCode, $matches)) {
            $ticketCode = $matches[1];
        } elseif (str_contains($rawCode, '|')) {
            $parts = explode('|', $rawCode);
            $ticketCode = trim($parts[0]);
            $qrToken = trim($parts[1] ?? '');
        }

        // Query visitor
        $visitor = Visitor::where('ticket_code', $ticketCode)
            ->orWhere('qr_code_token', $rawCode)
            ->when($qrToken, function($q) use ($qrToken) {
                return $q->orWhere('qr_code_token', $qrToken);
            })
            ->first();

        if (!$visitor) {
            return response()->json([
                'success' => false,
                'error_type' => 'NOT_FOUND',
                'title' => 'Tiket Tidak Ditemukan',
                'message' => 'Nomor seri atau QR tidak terdaftar dalam pangkalan data festival.',
                'scanned_code' => $rawCode,
            ], 404);
        }

        // Check if already checked in (Duplicate / Fraud Detection)
        if ($visitor->is_checked_in) {
            return response()->json([
                'success' => false,
                'error_type' => 'ALREADY_CHECKED_IN',
                'title' => 'PERINGATAN: TIKET GANDA / SUDAH DIPINDAI',
                'message' => 'Tiket ini telah divalidasi pada ' . ($visitor->checked_in_at ? $visitor->checked_in_at->format('d M Y, H:i') : '-') . ' WIB.',
                'visitor' => [
                    'ticket_code' => $visitor->ticket_code,
                    'full_name' => $visitor->full_name,
                    'institution' => $visitor->institution,
                    'visitor_type' => $visitor->visitor_type,
                    'photo_url' => $visitor->photo_url,
                    'allocated_venue' => $visitor->allocated_venue,
                    'seat_number' => $visitor->seat_number,
                    'checked_in_at' => $visitor->checked_in_at ? $visitor->checked_in_at->format('d M Y, H:i') . ' WIB' : '-',
                    'operator' => $visitor->checkin_operator ?? 'Panitia Gerbang',
                ],
            ], 422);
        }

        // First-Come, First-Served Capacity Logic
        $mainCap = (int) config('festival.venues.main.capacity', 80);
        $mainName = config('festival.venues.main.name', 'Studio Utama (Bioskop Mini FSRD)');
        $overflowCap = (int) config('festival.venues.overflow.capacity', 150);
        $overflowName = config('festival.venues.overflow.name', 'Ruang Alternatif (Panggung Terbuka & Layar 2)');

        $currentMainCount = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Studio Utama%')
            ->count();

        if ($currentMainCount < $mainCap) {
            $allocatedVenue = $mainName;
            $seatNumber = sprintf('Kursi #%02d', $currentMainCount + 1);
            $isOverflow = false;
        } else {
            $currentOverflowCount = Visitor::where('is_checked_in', true)
                ->where('allocated_venue', 'like', '%Ruang Alternatif%')
                ->count();
            $allocatedVenue = $overflowName;
            $seatNumber = sprintf('Tempat #%02d', $currentOverflowCount + 1);
            $isOverflow = true;
        }

        $operatorName = Auth::user()->name ?? 'Panitia Gerbang';

        $visitor->update([
            'is_checked_in' => true,
            'checked_in_at' => now(),
            'allocated_venue' => $allocatedVenue,
            'seat_number' => $seatNumber,
            'checkin_operator' => $operatorName,
        ]);

        $updatedMainCount = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Studio Utama%')->count();
        $updatedOverflowCount = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Ruang Alternatif%')->count();

        return response()->json([
            'success' => true,
            'title' => $isOverflow ? 'Studio Utama Penuh · Dialihkan ke Ruang Alternatif' : 'Check-In Berhasil · Studio Utama',
            'message' => 'Tiket valid! Penonton diarahkan ke ' . $allocatedVenue . ' (' . $seatNumber . ').',
            'is_overflow' => $isOverflow,
            'visitor' => [
                'ticket_code' => $visitor->ticket_code,
                'full_name' => $visitor->full_name,
                'institution' => $visitor->institution,
                'visitor_type' => $visitor->visitor_type,
                'photo_url' => $visitor->photo_url,
                'allocated_venue' => $visitor->allocated_venue,
                'seat_number' => $visitor->seat_number,
                'checked_in_at' => $visitor->checked_in_at->format('d M Y, H:i') . ' WIB',
                'operator' => $visitor->checkin_operator,
            ],
            'stats' => [
                'main_count' => $updatedMainCount,
                'main_capacity' => $mainCap,
                'main_percent' => min(100, round(($updatedMainCount / max(1, $mainCap)) * 100)),
                'overflow_count' => $updatedOverflowCount,
                'overflow_capacity' => $overflowCap,
                'overflow_percent' => min(100, round(($updatedOverflowCount / max(1, $overflowCap)) * 100)),
                'total_checked_in' => $updatedMainCount + $updatedOverflowCount,
            ],
            'venues' => $this->buildSeatingData(),
        ]);
    }

    /**
     * Build seating data representation for Studio Utama (80 seats) and Ruang Alternatif.
     */
    private function buildSeatingData(): array
    {
        $mainCapacity = (int) config('festival.venues.main.capacity', 80);
        $overflowCapacity = (int) config('festival.venues.overflow.capacity', 150);

        // Fetch all checked-in visitors in Studio Utama
        $occupiedMain = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Studio Utama%')
            ->get();

        $occupiedMap = [];
        foreach ($occupiedMain as $v) {
            $seatIdx = null;
            if (preg_match('/Kursi\s*#(\d+)/i', $v->seat_number, $m)) {
                $seatIdx = (int) $m[1];
            } elseif (preg_match('/([A-H])(\d+)/i', $v->seat_number, $m)) {
                $r = strtoupper($m[1]);
                $c = (int) $m[2];
                $seatIdx = ((ord($r) - 65) * 10) + $c;
            } elseif (preg_match('/(\d+)/', $v->seat_number, $m)) {
                $seatIdx = (int) $m[1];
            }

            if ($seatIdx && $seatIdx >= 1 && $seatIdx <= 80) {
                $occupiedMap[$seatIdx] = [
                    'id' => $v->id,
                    'ticket_code' => $v->ticket_code,
                    'full_name' => $v->full_name,
                    'short_name' => Str::limit($v->full_name, 14),
                    'institution' => $v->institution,
                    'visitor_type' => $v->visitor_type,
                    'seat_number' => $v->seat_number,
                    'photo_url' => $v->photo_url,
                    'checked_in_at' => $v->checked_in_at?->format('H:i') . ' WIB',
                    'checkin_operator' => $v->checkin_operator ?? 'Panitia',
                ];
            }
        }

        // Build 80 seats grid: 8 rows (A-H), 10 seats per row
        $rowLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        $seats = [];
        $seatNumberIndex = 1;

        foreach ($rowLetters as $rowLetter) {
            for ($col = 1; $col <= 10; $col++) {
                $isOccupied = isset($occupiedMap[$seatNumberIndex]);
                $occ = $isOccupied ? $occupiedMap[$seatNumberIndex] : null;

                $seats[] = [
                    'index' => $seatNumberIndex,
                    'code' => $rowLetter . $col,
                    'seat_label' => sprintf('Kursi #%02d (%s%d)', $seatNumberIndex, $rowLetter, $col),
                    'row' => $rowLetter,
                    'col' => $col,
                    'block' => $col <= 5 ? 'left' : 'right',
                    'is_occupied' => $isOccupied,
                    'visitor_id' => $occ['id'] ?? null,
                    'occupant' => $occ['short_name'] ?? null,
                    'full_name' => $occ['full_name'] ?? null,
                    'institution' => $occ['institution'] ?? null,
                    'visitor_type' => $occ['visitor_type'] ?? null,
                    'ticket_code' => $occ['ticket_code'] ?? null,
                    'photo_url' => $occ['photo_url'] ?? null,
                    'checked_in_at' => $occ['checked_in_at'] ?? null,
                    'operator' => $occ['checkin_operator'] ?? null,
                ];
                $seatNumberIndex++;
            }
        }

        $mainOccupiedCount = count($occupiedMain);
        $mainAvailableCount = max(0, $mainCapacity - $mainOccupiedCount);

        $overflowVisitors = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Ruang Alternatif%')
            ->orderBy('checked_in_at', 'desc')
            ->get();
        $overflowOccupiedCount = $overflowVisitors->count();
        $overflowAvailableCount = max(0, $overflowCapacity - $overflowOccupiedCount);

        return [
            'main' => [
                'name' => config('festival.venues.main.name', 'Studio Utama (Bioskop Mini FSRD)'),
                'short_name' => 'Studio Utama',
                'capacity' => $mainCapacity,
                'occupied' => $mainOccupiedCount,
                'available' => $mainAvailableCount,
                'is_full' => $mainOccupiedCount >= $mainCapacity,
                'percent' => min(100, round(($mainOccupiedCount / max(1, $mainCapacity)) * 100)),
                'seats' => $seats,
            ],
            'overflow' => [
                'name' => config('festival.venues.overflow.name', 'Ruang Alternatif (Panggung Terbuka & Layar 2)'),
                'short_name' => 'Ruang Alternatif',
                'capacity' => $overflowCapacity,
                'occupied' => $overflowOccupiedCount,
                'available' => $overflowAvailableCount,
                'is_full' => $overflowOccupiedCount >= $overflowCapacity,
                'percent' => min(100, round(($overflowOccupiedCount / max(1, $overflowCapacity)) * 100)),
                'recent_visitors' => $overflowVisitors->take(6)->map(fn($v) => [
                    'id' => $v->id,
                    'name' => $v->full_name,
                    'institution' => $v->institution,
                    'seat_number' => $v->seat_number,
                    'ticket_code' => $v->ticket_code,
                    'time' => $v->checked_in_at?->format('H:i') . ' WIB',
                ]),
            ],
        ];
    }

    /**
     * Generate simulated visitor data for test / fast fill.
     */
    private function generateMockVisitor(): Visitor
    {
        $firstNames = ['Arya', 'Bima', 'Citra', 'Danang', 'Eka', 'Fajar', 'Gita', 'Hendra', 'Indah', 'Joko', 'Kusuma', 'Laras', 'Mega', 'Nadia', 'Oki', 'Pratama', 'Ratih', 'Surya', 'Tirta', 'Utari', 'Vina', 'Wawan', 'Yudha', 'Zahra'];
        $lastNames = ['Bimasena', 'Wicaksana', 'Dewi', 'Airlangga', 'Pranata', 'Santoso', 'Larasati', 'Nugroho', 'Kusuma', 'Saputra', 'Ramadhan', 'Wijaya', 'Setiawan', 'Hidayat', 'Firmansyah', 'Putri', 'Pratiwi', 'Adinata', 'Mahendra'];
        $roles = ['Apresiator Umum', 'Mahasiswa ISI', 'Jurnalis & Media', 'Delegasi Seni'];
        $institutions = [
            'ISI Yogyakarta - FSRD',
            'ISI Yogyakarta - Rekam Medis & Film',
            'Institut Seni Indonesia Surakarta',
            'Universitas Gadjah Mada',
            'Komunitas Layar Nuswantara',
            'Apresiator Film Indie Jogja',
            'Sinema Kampus ISI',
            'Kineforum Festival',
        ];

        $name = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
        $role = $roles[array_rand($roles)];
        $inst = $institutions[array_rand($institutions)];

        $seq = Visitor::count() + rand(10, 9999);
        $ticketCode = sprintf('KREMA-26-SIM%04d', $seq % 10000);

        return Visitor::create([
            'ticket_code' => $ticketCode,
            'full_name' => $name,
            'email' => Str::slug($name, '.') . rand(1, 99) . '@festival.krema.id',
            'phone' => '081' . rand(10000000, 99999999),
            'institution' => $inst,
            'visitor_type' => $role,
            'photo_url' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200&auto=format&fit=crop',
            'qr_code_token' => Str::random(32),
            'is_checked_in' => false,
        ]);
    }

    /**
     * Check in the next available visitor in sequence or generate mock visitor.
     */
    private function checkInNextVisitor(string $operator = 'Simulasi Admin'): Visitor
    {
        // 1. Prefer un-checked-in real registered visitor
        $visitor = Visitor::where('is_checked_in', false)->orderBy('id', 'asc')->first();

        // 2. If none, generate a simulated visitor
        if (!$visitor) {
            $visitor = $this->generateMockVisitor();
        }

        $mainCap = (int) config('festival.venues.main.capacity', 80);
        $currentMain = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Studio Utama%')->count();

        $visitor->is_checked_in = true;
        $visitor->checked_in_at = now();
        $visitor->checkin_operator = $operator;

        if ($currentMain < $mainCap) {
            // Find lowest available seat number from 1 to 80
            $takenSeats = Visitor::where('is_checked_in', true)
                ->where('allocated_venue', 'like', '%Studio Utama%')
                ->whereNotNull('seat_number')
                ->pluck('seat_number')
                ->map(function ($s) {
                    if (preg_match('/Kursi\s*#(\d+)/i', $s, $m)) {
                        return (int) $m[1];
                    }
                    if (preg_match('/([A-H])(\d+)/i', $s, $m)) {
                        return ((ord(strtoupper($m[1])) - 65) * 10) + (int) $m[2];
                    }
                    if (preg_match('/(\d+)/', $s, $m)) {
                        return (int) $m[1];
                    }
                    return 0;
                })
                ->filter()
                ->toArray();

            $nextSeat = 1;
            while (in_array($nextSeat, $takenSeats) && $nextSeat <= $mainCap) {
                $nextSeat++;
            }

            if ($nextSeat <= $mainCap) {
                $row = chr(65 + intdiv($nextSeat - 1, 10));
                $col = (($nextSeat - 1) % 10) + 1;
                $visitor->allocated_venue = config('festival.venues.main.name', 'Studio Utama (Bioskop Mini FSRD)');
                $visitor->seat_number = sprintf('Kursi #%02d (%s%d)', $nextSeat, $row, $col);
            } else {
                $currentOverflow = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Ruang Alternatif%')->count();
                $visitor->allocated_venue = config('festival.venues.overflow.name', 'Ruang Alternatif (Panggung Terbuka & Layar 2)');
                $visitor->seat_number = sprintf('Tempat #%02d', $currentOverflow + 1);
            }
        } else {
            $currentOverflow = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Ruang Alternatif%')->count();
            $visitor->allocated_venue = config('festival.venues.overflow.name', 'Ruang Alternatif (Panggung Terbuka & Layar 2)');
            $visitor->seat_number = sprintf('Tempat #%02d', $currentOverflow + 1);
        }

        $visitor->save();
        return $visitor;
    }

    /**
     * API: Get live seating status and venue stats.
     */
    public function getSeatingStatusApi()
    {
        return response()->json([
            'success' => true,
            'venues' => $this->buildSeatingData(),
        ]);
    }

    /**
     * Action: Fast simulate filling seats or reset all.
     */
    public function simulateSeats(Request $request)
    {
        $action = $request->input('action', 'add_one');
        $operator = 'Simulasi Admin (' . (Auth::user()->name ?? 'Operator') . ')';

        if ($action === 'reset_all') {
            return $this->resetAllSeats($request);
        }

        $mainCap = (int) config('festival.venues.main.capacity', 80);
        $added = [];

        if ($action === 'add_one') {
            $v = $this->checkInNextVisitor($operator);
            $added[] = $v;
            $msg = "1 Pengunjung ({$v->full_name} → {$v->seat_number}) berhasil masuk!";
        } elseif ($action === 'add_ten') {
            for ($i = 0; $i < 10; $i++) {
                $added[] = $this->checkInNextVisitor($operator);
            }
            $msg = "10 Pengunjung berhasil dialokasikan ke kursi secara FCFS!";
        } elseif ($action === 'fill_main') {
            $currMain = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Studio Utama%')->count();
            $needed = max(0, $mainCap - $currMain);
            for ($i = 0; $i < $needed; $i++) {
                $added[] = $this->checkInNextVisitor($operator);
            }
            $msg = "Studio Utama berhasil dipenuhi ({$mainCap} / {$mainCap} Kursi)! Status penuh aktif.";
        } elseif ($action === 'fill_overflow') {
            for ($i = 0; $i < 15; $i++) {
                $visitor = Visitor::where('is_checked_in', false)->orderBy('id', 'asc')->first() ?? $this->generateMockVisitor();
                $currentOverflow = Visitor::where('is_checked_in', true)->where('allocated_venue', 'like', '%Ruang Alternatif%')->count();
                $visitor->is_checked_in = true;
                $visitor->checked_in_at = now();
                $visitor->allocated_venue = config('festival.venues.overflow.name', 'Ruang Alternatif (Panggung Terbuka & Layar 2)');
                $visitor->seat_number = sprintf('Tempat #%02d', $currentOverflow + 1);
                $visitor->checkin_operator = $operator;
                $visitor->save();
                $added[] = $visitor;
            }
            $msg = "15 Pengunjung berhasil dialokasikan ke Ruang Alternatif (Overflow)!";
        } else {
            return response()->json(['success' => false, 'message' => 'Aksi simulasi tidak dikenal.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => $msg,
            'added_count' => count($added),
            'venues' => $this->buildSeatingData(),
        ]);
    }

    /**
     * Action: Explicitly assign a specific seat (A1..H10) to a visitor or guest.
     */
    public function assignSpecificSeat(Request $request)
    {
        $seatIndex = (int) $request->input('seat_index');
        if ($seatIndex < 1 || $seatIndex > 80) {
            return response()->json(['success' => false, 'message' => 'Indeks kursi tidak valid (1-80).'], 422);
        }

        $row = chr(65 + intdiv($seatIndex - 1, 10));
        $col = (($seatIndex - 1) % 10) + 1;
        $seatLabel = sprintf('Kursi #%02d (%s%d)', $seatIndex, $row, $col);

        // Check if seat is already occupied
        $existing = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Studio Utama%')
            ->where(function ($q) use ($seatIndex, $row, $col) {
                $padded = sprintf('%02d', $seatIndex);
                $q->where('seat_number', 'like', "%#{$seatIndex}%")
                  ->orWhere('seat_number', 'like', "%#{$padded}%")
                  ->orWhere('seat_number', 'like', "%{$row}{$col}%");
            })
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => "Kursi {$seatLabel} sudah diduduki oleh {$existing->full_name}.",
            ], 422);
        }

        $visitor = null;
        if ($request->filled('visitor_id')) {
            $visitor = Visitor::find($request->visitor_id);
        }

        if (!$visitor) {
            $name = trim($request->input('full_name', ''));
            if (empty($name)) {
                $visitor = $this->generateMockVisitor();
            } else {
                $seq = Visitor::count() + 1;
                $visitor = Visitor::create([
                    'ticket_code' => sprintf('KREMA-26-%04d', $seq),
                    'full_name' => $name,
                    'email' => Str::slug($name, '.') . '@festival.krema.id',
                    'institution' => $request->input('institution', 'Tamu Undangan KREMA'),
                    'visitor_type' => $request->input('visitor_type', 'Apresiator Umum'),
                    'qr_code_token' => Str::random(32),
                    'is_checked_in' => false,
                ]);
            }
        }

        $visitor->is_checked_in = true;
        $visitor->checked_in_at = now();
        $visitor->allocated_venue = config('festival.venues.main.name', 'Studio Utama (Bioskop Mini FSRD)');
        $visitor->seat_number = $seatLabel;
        $visitor->checkin_operator = Auth::user()->name ?? 'Panitia Admin';
        $visitor->save();

        return response()->json([
            'success' => true,
            'message' => "Kursi {$seatLabel} berhasil dialokasikan ke {$visitor->full_name}!",
            'venues' => $this->buildSeatingData(),
        ]);
    }

    /**
     * Action: Release / unassign a specific seat.
     */
    public function releaseSeat(Request $request)
    {
        $visitor = null;
        if ($request->filled('visitor_id')) {
            $visitor = Visitor::find($request->visitor_id);
        } elseif ($request->filled('seat_index')) {
            $seatIndex = (int) $request->seat_index;
            $row = chr(65 + intdiv($seatIndex - 1, 10));
            $col = (($seatIndex - 1) % 10) + 1;

            $visitor = Visitor::where('is_checked_in', true)
                ->where('allocated_venue', 'like', '%Studio Utama%')
                ->where(function ($q) use ($seatIndex, $row, $col) {
                    $padded = sprintf('%02d', $seatIndex);
                    $q->where('seat_number', 'like', "%#{$seatIndex}%")
                      ->orWhere('seat_number', 'like', "%#{$padded}%")
                      ->orWhere('seat_number', 'like', "%{$row}{$col}%");
                })
                ->first();
        }

        if (!$visitor) {
            return response()->json(['success' => false, 'message' => 'Pengunjung atau kursi tidak ditemukan.'], 404);
        }

        $oldSeat = $visitor->seat_number;
        $name = $visitor->full_name;

        // Reset check-in state
        $visitor->is_checked_in = false;
        $visitor->checked_in_at = null;
        $visitor->allocated_venue = null;
        $visitor->seat_number = null;
        $visitor->checkin_operator = null;
        $visitor->save();

        return response()->json([
            'success' => true,
            'message' => "Kursi {$oldSeat} ({$name}) berhasil dikosongkan.",
            'venues' => $this->buildSeatingData(),
        ]);
    }

    /**
     * Action: Reset all seats & check-ins.
     */
    public function resetAllSeats(Request $request)
    {
        // 1. Delete simulated visitors created during test
        Visitor::where('ticket_code', 'like', 'KREMA-26-SIM%')->delete();

        // 2. Reset real visitors check-in state
        Visitor::where('is_checked_in', true)->update([
            'is_checked_in' => false,
            'checked_in_at' => null,
            'allocated_venue' => null,
            'seat_number' => null,
            'checkin_operator' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Seluruh kursi Studio Utama & Ruang Alternatif berhasil dikosongkan kembali ke 0!',
            'venues' => $this->buildSeatingData(),
        ]);
    }
}
