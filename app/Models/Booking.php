<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'date',
        'hour',
        'client_name',
        'client_email',
        'client_phone',
        'notes',
        'status',
        'total_price',
    ];

    protected $casts = [
        'date' => 'date',
        'hour' => 'integer',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the user who made this booking (nullable for guests)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the service for this booking
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Scope for confirmed bookings only
     */
    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope for active bookings (not cancelled)
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'confirmed']);
    }

    /**
     * Get formatted time for this booking
     */
    public function getFormattedTimeAttribute(): string
    {
        return $this->hour . ':00 - ' . ($this->hour + 1) . ':00';
    }
}
