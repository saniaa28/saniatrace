<?php

namespace App\Models;

use App\Http\Controllers\DashboardController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(fn () => DashboardController::clearCache());
        static::deleted(fn () => DashboardController::clearCache());
    }

    protected $fillable = [
        'name',
        'code',
        'contact_email',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
