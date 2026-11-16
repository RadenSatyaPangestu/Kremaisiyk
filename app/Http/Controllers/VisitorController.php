<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VisitorController extends Controller
{
    public function create()
    {
        $venues = config('festival.venues', []);
        $festival = config('festival.festival', []);
        return view('visitors.create', compact('venues', 'festival'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'institution' => 'required|string|max:120',
            'visitor_type' => 'required|string|in:Mahasiswa ISI,Pengunjung Umum,Media & Pers,Delegasi Seni',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Generate unique ticket code
        do {
            $ticketCode = 'KREMA-26-' . mt_rand(1000, 9999);
        } while (Visitor::where('ticket_code', $ticketCode)->exists());

        $qrCodeToken = Str::random(32);
        $photoUrl = null;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('visitors', 'public');
            $photoUrl = asset('storage/' . $path);
        }

        $visitor = Visitor::create([
            'ticket_code' => $ticketCode,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'institution' => $validated['institution'],
            'visitor_type' => $validated['visitor_type'],
            'photo_url' => $photoUrl,
            'qr_code_token' => $qrCodeToken,
            'is_checked_in' => false,
            'checked_in_at' => null,
            'allocated_venue' => null,
            'seat_number' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil! Paspor Niskala Anda siap dibawa ke gerbang festival.',
            'visitor' => [
                'id' => $visitor->id,
                'ticket_code' => $visitor->ticket_code,
                'full_name' => $visitor->full_name,
                'email' => $visitor->email,
                'institution' => $visitor->institution,
                'visitor_type' => $visitor->visitor_type,
                'photo_url' => $visitor->photo_url,
                'qr_token' => $visitor->qr_code_token,
                'pass_url' => route('visitor.pass', $visitor->ticket_code),
                'registered_at' => $visitor->created_at->format('d M Y, H:i'),
            ],
        ]);
    }

    public function showPass($ticketCode)
    {
        $visitor = Visitor::where('ticket_code', $ticketCode)->firstOrFail();
        $venues = config('festival.venues', []);
        $festival = config('festival.festival', []);
        return view('visitors.pass', compact('visitor', 'venues', 'festival'));
    }

    /**
     * Check real-time check-in and seat allocation status.
     */
    public function checkStatus($ticketCode)
    {
        $visitor = Visitor::where('ticket_code', $ticketCode)->firstOrFail();

        return response()->json([
            'success' => true,
            'is_checked_in' => (bool) $visitor->is_checked_in,
            'allocated_venue' => $visitor->allocated_venue,
            'seat_number' => $visitor->seat_number,
            'checked_in_at' => $visitor->checked_in_at ? $visitor->checked_in_at->format('d M Y, H:i') . ' WIB' : null,
            'checkin_operator' => $visitor->checkin_operator,
        ]);
    }

    /**
     * Get real-time cinema seating map data (Studio Utama 80 seats & Ruang Alternatif).
     */
    public function getSeatingMap(Request $request)
    {
        $mainCapacity = (int) config('festival.venues.main.capacity', 80);
        $overflowCapacity = (int) config('festival.venues.overflow.capacity', 150);

        // Fetch all checked-in visitors in Studio Utama
        $occupiedMain = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Studio Utama%')
            ->get(['ticket_code', 'full_name', 'seat_number', 'checked_in_at']);

        $occupiedMap = [];
        foreach ($occupiedMain as $v) {
            if (preg_match('/(\d+)/', $v->seat_number, $m)) {
                $seatIdx = (int) $m[1];
                $occupiedMap[$seatIdx] = [
                    'ticket_code' => $v->ticket_code,
                    'name' => Str::limit($v->full_name, 14),
                    'seat_number' => $v->seat_number,
                    'checked_in_at' => $v->checked_in_at?->format('H:i') . ' WIB',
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
                $seats[] = [
                    'index' => $seatNumberIndex,
                    'code' => $rowLetter . $col,
                    'seat_label' => sprintf('Kursi #%02d (%s%d)', $seatNumberIndex, $rowLetter, $col),
                    'row' => $rowLetter,
                    'col' => $col,
                    'block' => $col <= 5 ? 'left' : 'right',
                    'is_occupied' => $isOccupied,
                    'occupant' => $isOccupied ? $occupiedMap[$seatNumberIndex]['name'] : null,
                    'ticket_code' => $isOccupied ? $occupiedMap[$seatNumberIndex]['ticket_code'] : null,
                    'checked_in_at' => $isOccupied ? $occupiedMap[$seatNumberIndex]['checked_in_at'] : null,
                ];
                $seatNumberIndex++;
            }
        }

        $mainOccupiedCount = count($occupiedMain);
        $mainAvailableCount = max(0, $mainCapacity - $mainOccupiedCount);

        $overflowOccupiedCount = Visitor::where('is_checked_in', true)
            ->where('allocated_venue', 'like', '%Ruang Alternatif%')
            ->count();
        $overflowAvailableCount = max(0, $overflowCapacity - $overflowOccupiedCount);

        return response()->json([
            'success' => true,
            'venues' => [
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
                    'percent' => min(100, round(($overflowOccupiedCount / max(1, $overflowCapacity)) * 100)),
                ],
            ],
        ]);
    }
}
