<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'package_id', 'coffin_id', 'ambulance_id', 
        'scheduled_at', 'total_price', 'status', 'notes', 
        'deceased_name', 'date_of_death',
        'subtotal', 'discount', 'location_address', 
        'latitude', 'longitude', 'payment_method', 'payment_status',
        'verified_at', 'verified_by_id', 'verified_by', 'assigned_staff_id'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function coffin()
    {
        return $this->belongsTo(Coffin::class);
    }

    public function ambulance()
    {
        return $this->belongsTo(Ambulance::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function documents()
    {
        return $this->hasMany(OrderDocument::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderByDesc('created_at');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by_id');
    }

    public function assignedStaff()
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['cancelled', 'completed']);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isVerified()
    {
        return $this->payment_status === 'verified';
    }

    public function canBeVerified()
    {
        return $this->status === 'pending' && $this->documents()->count() > 0;
    }
}
