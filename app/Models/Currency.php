<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'exchange_rate',
        'is_base',
        'is_active',
        'updated_by',
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:6',
        'is_base' => 'boolean',
        'is_active' => 'boolean',
        'last_updated' => 'datetime',
    ];

    // Relationships
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'currency_code', 'code');
    }

    public function exchangeRateHistory()
    {
        return $this->hasMany(ExchangeRateHistory::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBase($query)
    {
        return $query->where('is_base', true);
    }

    // Helper methods
    public function isBase()
    {
        return $this->is_base;
    }

    public function isActive()
    {
        return $this->is_active;
    }

    public static function getBaseCurrency()
    {
        return static::where('is_base', true)->first();
    }
}
