<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 
class Order extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'user_id', 'order_number', 'status',
        'subtotal', 'shipping_fee', 'discount_amount', 'total_amount',
        'payment_method', 'payment_status',
        'shipping_name', 'shipping_phone', 'shipping_address',
        'shipping_city', 'shipping_state', 'notes',
    ];
 
    // An order BELONGS TO a user (customer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    // An order HAS MANY order items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
 
    // Generates a unique order number like EM-2024-00123
    public static function generateOrderNumber(): string
    {
        $year   = date('Y');
        $latest = static::whereYear('created_at', $year)->count() + 1;
        return 'EM-' . $year . '-' . str_pad($latest, 5, '0', STR_PAD_LEFT);
    }
 
    // Returns a badge color class based on status (for Blade templates)
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'warning',
            'processing' => 'info',
            'shipped'    => 'primary',
            'delivered'  => 'success',
            'cancelled'  => 'danger',
            default      => 'secondary',
        };
    }
}
