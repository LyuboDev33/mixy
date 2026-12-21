<?php

namespace App\Models;

use App\Models\CourierOffice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function offices(): HasMany
    {
        return $this->hasMany(CourierOffice::class);
    }
}
