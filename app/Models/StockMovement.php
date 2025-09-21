<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'location_id',
        'movement_type',
        'transaction_type',
        'quantity',
        'unit_cost',
        'total_cost',
        'reference_type',
        'reference_id',
        'batch_number',
        'notes',
        'performed_by',
        'performed_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'performed_at' => 'datetime',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function location()
    {
        return $this->belongsTo(InventoryLocation::class, 'location_id');
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    // Scopes
    public function scopeInMovements($query)
    {
        return $query->where('movement_type', 'in');
    }

    public function scopeOutMovements($query)
    {
        return $query->where('movement_type', 'out');
    }

    public function scopeByTransactionType($query, $type)
    {
        return $query->where('transaction_type', $type);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('performed_at', [$startDate, $endDate]);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('performed_at', '>=', now()->subDays($days));
    }

    // Helper methods
    public function isInward()
    {
        return $this->movement_type === 'in';
    }

    public function isOutward()
    {
        return $this->movement_type === 'out';
    }

    public function getFormattedTotalCostAttribute()
    {
        return 'LKR ' . number_format($this->total_cost, 2);
    }

    public function getMovementDescriptionAttribute()
    {
        $descriptions = [
            'purchase' => 'Purchase from supplier',
            'sale' => 'Sale to customer',
            'return' => 'Product return',
            'transfer' => 'Location transfer',
            'adjustment' => 'Stock adjustment',
            'damage' => 'Damaged product',
            'theft' => 'Theft/Loss',
        ];

        return $descriptions[$this->transaction_type] ?? 'Stock movement';
    }
    public function hasChildren()
    {
        return $this->children()->exists();
    }
} 'active';
    



