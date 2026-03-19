<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CART ITEMS TABLE — products a user has added but not yet ordered
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);       // How many of this item
            $table->string('selected_size')->nullable();   // Size chosen e.g. "L"
            $table->string('selected_color')->nullable();  // Color chosen e.g. "Blue"
            $table->timestamps();
        });

        // ORDERS TABLE — confirmed purchases
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();      // e.g. "EM-2024-00123"
            $table->enum('status', [
                'pending',      // Just placed, payment not confirmed
                'processing',   // Payment confirmed, preparing to ship
                'shipped',      // On the way to customer
                'delivered',    // Customer received it
                'cancelled'     // Order was cancelled
            ])->default('pending');
            $table->decimal('subtotal', 10, 2);           // Cost before shipping
            $table->decimal('shipping_fee', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);       // Final amount paid
            $table->string('payment_method')->default('cash_on_delivery');
            $table->string('payment_status')->default('unpaid');
            // Shipping address (saved at time of order in case user changes address later)
            $table->string('shipping_name');
            $table->string('shipping_phone');
            $table->text('shipping_address');
            $table->string('shipping_city');
            $table->string('shipping_state');
            $table->text('notes')->nullable();            // Special instructions
            $table->timestamps();
        });

        // ORDER ITEMS TABLE — the individual products in each order
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('product_name');               // Saved so it doesn't change if product is renamed
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);         // Price at time of purchase
            $table->decimal('total_price', 10, 2);        // quantity × unit_price
            $table->string('selected_size')->nullable();
            $table->string('selected_color')->nullable();
            $table->timestamps();
        });

        // WISHLISTS TABLE — products saved for later
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'product_id']); // Can't add same product twice
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
    }
};