<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    public const TYPES = ['vinyl', 'rumput sintetis', 'interlock'];

    public const TYPE_CLASS = [
        'vinyl' => '',
        'rumput sintetis' => 't1',
        'interlock' => 't2',
    ];

    protected $fillable = [
        'name',
        'type',
        'price_per_hour',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_hour' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
