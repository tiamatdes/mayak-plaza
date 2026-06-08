<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    protected $fillable = [
        'name', 'number', 'floor', 'area', 'price_per_day', 'status', 'photo', 'description', 'amenities',
    ];

    protected function casts(): array
    {
        return [
            'area' => 'decimal:2',
            'price_per_day' => 'decimal:2',
            'amenities' => 'array',
        ];
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
