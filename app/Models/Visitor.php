<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'full_name',
        'email',
        'phone',
        'institution',
        'visitor_type',
        'photo_url',
        'qr_code_token',
        'is_checked_in',
        'checked_in_at',
        'allocated_venue',
        'seat_number',
        'checkin_operator',
    ];

    protected $casts = [
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    /**
     * Check if visitor has been assigned a venue and seat.
     */
    public function isAllocated(): bool
    {
        return !empty($this->allocated_venue) && !empty($this->seat_number);
    }

    /**
     * Check if allocated to Studio Utama.
     */
    public function isMainVenue(): bool
    {
        return str_contains(strtolower($this->allocated_venue ?? ''), 'studio utama');
    }

    /**
     * Scope query for checked-in visitors.
     */
    public function scopeCheckedIn($query)
    {
        return $query->where('is_checked_in', true);
    }

    /**
     * Scope query for Studio Utama checked-in visitors.
     */
    public function scopeStudioUtama($query)
    {
        return $query->where('is_checked_in', true)
                     ->where('allocated_venue', 'like', '%Studio Utama%');
    }

    /**
     * Scope query for Ruang Alternatif checked-in visitors.
     */
    public function scopeRuangAlternatif($query)
    {
        return $query->where('is_checked_in', true)
                     ->where('allocated_venue', 'like', '%Ruang Alternatif%');
    }
}
