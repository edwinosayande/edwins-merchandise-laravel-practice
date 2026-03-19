<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class CartItem extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'quantity',
        'selected_size', 'selected_color',
    ];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
 
    // Returns the total price for this cart line (price × quantity)
    public function getLineTotalAttribute(): float
    {
        return $this->product->active_price * $this->quantity;
    }
}
