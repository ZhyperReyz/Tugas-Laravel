<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'name',
        'description',
        'location',
        'event_date',
        'price',
        'quota',
    ];

    protected $casts = [
        'event_date' => 'date',
        'price' => 'integer',
        'quota' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function remainingQuota(): int
    {
        $used = $this->bookings()->whereNotNull('quantity')->sum('quantity');

        return max(0, (int) $this->quota - (int) $used);
    }
}
