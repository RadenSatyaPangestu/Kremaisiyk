<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VisitorController extends Controller
{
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
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil! Festival Pass Anda siap.',
            'visitor' => [
                'id' => $visitor->id,
                'ticket_code' => $visitor->ticket_code,
                'full_name' => $visitor->full_name,
                'email' => $visitor->email,
                'institution' => $visitor->institution,
                'visitor_type' => $visitor->visitor_type,
                'photo_url' => $visitor->photo_url,
                'qr_token' => $visitor->qr_code_token,
                'registered_at' => $visitor->created_at->format('d M Y, H:i'),
            ],
        ]);
    }

    public function showPass($ticketCode)
    {
        $visitor = Visitor::where('ticket_code', $ticketCode)->firstOrFail();
        return view('visitors.pass', compact('visitor'));
    }
}
