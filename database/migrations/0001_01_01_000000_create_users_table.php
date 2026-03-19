<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations — this creates the table
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();                          // Auto-incrementing ID (1, 2, 3...)
            $table->string('name');                // Customer's full name
            $table->string('email')->unique();     // Email — must be unique per user
            $table->string('phone')->nullable();   // Optional phone number
            $table->text('address')->nullable();   // Delivery address
            $table->string('city')->nullable();    // City
            $table->string('state')->nullable();   // State/Province
            $table->enum('role', ['customer', 'admin'])->default('customer'); // User type
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();               // For "remember me" login feature
            $table->timestamps();                  // created_at and updated_at columns
        });
    }

    /**
     * Reverse the migration — drops the table if you undo
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};