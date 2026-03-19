<?php
// FILE LOCATION: app/Models/Product.php
// PURPOSE: The Product model — represents a row in the products table
// In Laravel, Models are PHP classes that talk to database tables

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // These are the fields allowed to be mass-assigned (for security)
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku',
        'short_description', 'description',
        'price', 'sale_price', 'stock_quantity',
        'brand', 'sizes', 'colors', 'images',
        'is_featured', 'is_active',
    ];

    // Tell Laravel which fields should be auto-converted (cast) to specific types
    protected $casts = [
        'sizes'       => 'array',   // Converts JSON string to PHP array automatically
        'colors'      => 'array',
        'images'      => 'array',
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
        'price'       => 'decimal:2',
        'sale_price'  => 'decimal:2',
    ];

    // ─── RELATIONSHIPS ──────────────────────────────────────────────────────
    // A product BELONGS TO one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // A product can appear in many cart_items
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // A product can appear in many order_items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ─── HELPER METHODS ─────────────────────────────────────────────────────
    // Returns the active price (sale price if available, otherwise regular price)
    public function getActivePriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    // Returns true if product is on sale
    public function isOnSale(): bool
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    // Returns discount percentage
    public function getDiscountPercentage(): int
    {
        if (!$this->isOnSale()) return 0;
        return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    // Returns true if product is in stock
    public function inStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    // Formats price in Naira
    public function formattedPrice(): string
    {
        return '₦' . number_format($this->active_price, 2);
    }

    // ─── QUERY SCOPES (filters you can chain onto queries) ──────────────────
    // Usage: Product::active()->get()
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Usage: Product::featured()->get()
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Usage: Product::inStock()->get()
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    // Usage: Product::search('shirt')->get()
    public function scopeSearch($query, $term)
    {
        return $query->where(function($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%")
              ->orWhere('brand', 'LIKE', "%{$term}%");
        });
    }
}