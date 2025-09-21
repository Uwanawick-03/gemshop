<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'barcode',
        'qr_code',
        'name',
        'category_id',
        'product_type',

        // Gemstone fields
        'gemstone_type',
        'origin',
        'carat_weight',
        'cut_type',
        'clarity',
        'color',
        'shape',
        'treatment',
        'certification',
        'certificate_number',

        // Jewelry fields
        'metal_type',
        'metal_purity',
        'gross_weight',
        'net_weight',
        'stone_weight',
        'design_code',

        // Common fields
        'description',
        'images',
        'cost_price',
        'selling_price',
        'min_selling_price',
        'wholesale_price',
        'currency_code',

        // Inventory
        'current_stock',
        'minimum_stock',
        'maximum_stock',
        'reorder_level',

        // Status
        'status',
        'is_serialized',
        'tags',
        'created_by',
    ];

    protected $casts = [
        'images' => 'array',
        'tags' => 'array',
        'carat_weight' => 'decimal:3',
        'gross_weight' => 'decimal:3',
        'net_weight' => 'decimal:3',
        'stone_weight' => 'decimal:3',
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'min_selling_price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'current_stock' => 'integer',
        'minimum_stock' => 'integer',
        'maximum_stock' => 'integer',
        'reorder_level' => 'integer',
        'is_serialized' => 'boolean',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_code', 'code');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('product_type', $type);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('current_stock', '<=', 'minimum_stock');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('current_stock', '<=', 0);
    }

    public function scopeGemstones($query)
    {
        return $query->where('product_type', 'gemstone');
    }

    public function scopeJewelry($query)
    {
        return $query->where('product_type', 'jewelry');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%")
              ->orWhere('barcode', 'like', "%{$search}%")
              ->orWhere('gemstone_type', 'like', "%{$search}%");
        });
    }

    // Helper methods
    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isGemstone()
    {
        return $this->product_type === 'gemstone';
    }

    public function isJewelry()
    {
        return $this->product_type === 'jewelry';
    }

    public function isLowStock()
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    public function isOutOfStock()
    {
        return $this->current_stock <= 0;
    }

    public function getFormattedPriceAttribute()
    {
        return $this->currency->symbol . ' ' . number_format($this->selling_price, 2);
    }

    public function getFormattedCostPriceAttribute()
    {
        return $this->currency->symbol . ' ' . number_format($this->cost_price, 2);
    }

    public function getPrimaryImageAttribute()
    {
        return $this->images && count($this->images) > 0 ? $this->images[0] : null;
    }

    public function getStockStatusAttribute()
    {
        if ($this->isOutOfStock()) {
            return 'out_of_stock';
        }

        if ($this->isLowStock()) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function getStockStatusColorAttribute()
    {
        switch ($this->stock_status) {
            case 'out_of_stock':
                return 'red';
            case 'low_stock':
                return 'yellow';
            default:
                return 'green';
        }
    }

    public function generateBarcode()
    {
        if (!$this->barcode) {
            $this->barcode = 'GEM' . str_pad($this->id, 8, '0', STR_PAD_LEFT);
            $this->save();
        }

        return $this->barcode;
    }

    public function generateQrCode()
    {
        $qrData = [
            'id' => $this->id,
            'sku' => $this->sku,
            'name' => $this->name,
            'price' => $this->selling_price,
            'currency' => $this->currency_code
        ];

        $this->qr_code = json_encode($qrData);
        $this->save();

        return $this->qr_code;
    }

    public function updateStock($quantity, $type = 'adjustment', $options = [])
    {
        $oldStock = $this->current_stock;

        if ($type === 'increase') {
            $this->increment('current_stock', $quantity);
        } elseif ($type === 'decrease') {
            if ($this->current_stock < $quantity) {
                throw new \Exception("Insufficient stock. Available: {$this->current_stock}, Required: {$quantity}");
            }
            $this->decrement('current_stock', $quantity);
        } else {
            $this->current_stock = $quantity;
            $this->save();
        }

        // Create stock movement record
        $this->stockMovements()->create([
            'location_id' => $options['location_id'] ?? 1,
            'movement_type' => $type === 'increase' ? 'in' : ($type === 'decrease' ? 'out' : 'adjustment'),
            'transaction_type' => $options['transaction_type'] ?? 'adjustment',
            'quantity' => $type === 'adjustment' ? $quantity : abs($this->current_stock - $oldStock),
            'unit_cost' => $options['unit_cost'] ?? $this->cost_price,
            'total_cost' => ($options['unit_cost'] ?? $this->cost_price) * $quantity,
            'reference_type' => $options['reference_type'] ?? null,
            'reference_id' => $options['reference_id'] ?? null,
            'notes' => $options['notes'] ?? null,
            'performed_by' => auth()->id(),
        ]);

        return $this;
    }
}
