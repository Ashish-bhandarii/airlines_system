<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeatLock extends Model
{
    protected $fillable = [
        'flight_id',
        'user_id',
        'seat_number',
        'session_id',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the lock is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Scope to get only active (non-expired) locks
     */
    public function scopeActive($query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * Lock seats for a user
     */
    public static function lockSeats(int $flightId, int $userId, array $seatNumbers, int $minutes = 10): bool
    {
        $sessionId = session()->getId();
        $expiresAt = now()->addMinutes($minutes);

        // Clean up expired locks first
        self::where('expires_at', '<', now())->delete();

        try {
            foreach ($seatNumbers as $seatNumber) {
                self::updateOrCreate(
                    [
                        'flight_id' => $flightId,
                        'seat_number' => $seatNumber,
                    ],
                    [
                        'user_id' => $userId,
                        'session_id' => $sessionId,
                        'expires_at' => $expiresAt,
                    ]
                );
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Release seats locked by a user
     */
    public static function releaseSeats(int $flightId, int $userId, array $seatNumbers = []): void
    {
        $query = self::where('flight_id', $flightId)->where('user_id', $userId);
        
        if (!empty($seatNumbers)) {
            $query->whereIn('seat_number', $seatNumbers);
        }
        
        $query->delete();
    }

    /**
     * Check if seats are available (not locked by others or already booked)
     */
    public static function areSeatsAvailable(int $flightId, int $userId, array $seatNumbers): array
    {
        $unavailable = [];
        
        // Check for active locks by other users
        $lockedSeats = self::where('flight_id', $flightId)
            ->where('user_id', '!=', $userId)
            ->whereIn('seat_number', $seatNumbers)
            ->active()
            ->pluck('seat_number')
            ->toArray();
        
        // Check for already booked seats
        $bookedSeats = \App\Models\Ticket::where('flight_id', $flightId)
            ->whereIn('seat_number', $seatNumbers)
            ->where('status', '!=', 2) // Not cancelled
            ->pluck('seat_number')
            ->toArray();
        
        return [
            'available' => empty($lockedSeats) && empty($bookedSeats),
            'locked' => $lockedSeats,
            'booked' => $bookedSeats,
        ];
    }
}
