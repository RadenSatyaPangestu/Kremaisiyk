<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'synopsis',
        'director_name',
        'director_note',
        'crew_info',
        'batch_year',
        'duration_minutes',
        'age_rating',
        'poster_url',
        'backdrop_url',
        'trailer_url',
        'award_badges',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'duration_minutes' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function screeningSchedules(): HasMany
    {
        return $this->hasMany(ScreeningSchedule::class);
    }
}
