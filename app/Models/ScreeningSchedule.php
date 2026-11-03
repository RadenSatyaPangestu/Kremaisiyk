<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScreeningSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'film_id',
        'screening_date',
        'start_time',
        'end_time',
        'hall_location',
        'session_type',
    ];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }
}
