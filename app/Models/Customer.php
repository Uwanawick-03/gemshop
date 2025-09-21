<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'title',
        'first_name',
        'last_name',
        'email',
        'phone',
        'whatsapp',
        'date_of_birth',
        'anniversary_date',
        'gender',
        'nationality',
        'passport_no',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'customer_type',
        'credit_limit',
        'loyalty_points',
        'referral_source',
        'notes',
        'status',
        'created_by',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'anniversary_date' => 'date',
        'credit_limit' => 'decimal:2',
        'loyalty_points' => 'integer',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function workshopJobs()
    {
        return $this->hasMany(WorkshopJob::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('customer_type', $type);
    }

    public function scopeVip($query)
    {
        return $query->where('customer_type', 'vip');
    }

    // Helper methods
    public function getFullNameAttribute()
    {
        $name = collect([$this->title, $this->first_name, $this->last_name])
            ->filter()
            ->implode(' ');

        return $name;
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ?
            Carbon::parse($this->date_of_birth)->age : null;
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isVip()
    {
        return $this->customer_type === 'vip';
    }

    public function getTotalPurchasesAttribute()
    {
        return $this->salesOrders()->where('status', 'completed')->sum('total_amount');
    }

    public function getFullAddressAttribute()
    {
        $address = collect([
            $this->address_line_1,
            $this->address_line_2,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country,
        ])->filter()->implode(', ');

        return $address;
    }
}
