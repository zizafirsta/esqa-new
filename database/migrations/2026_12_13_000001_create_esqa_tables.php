<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category', 60);       // jenis: Foundation, Lip Matte, ...
            $table->string('grp', 30);            // grup: Wajah, Mata, Bibir
            $table->unsignedInteger('price');
            $table->unsignedInteger('promo')->nullable(); // harga promo (null = tanpa promo)
            $table->unsignedInteger('sold')->default(0);
            $table->string('badge', 30)->nullable();
            $table->string('emoji', 16)->default('💄');
            $table->string('net_weight', 30);
            $table->text('description')->nullable();
            $table->text('ingredients');
            $table->text('benefits');
            $table->text('tips');
            $table->boolean('is_halal')->default(false);
            $table->boolean('is_vegan')->default(false);
            $table->date('released_at');
            $table->timestamps();
            $table->index(['grp', 'category']);
        });

        Schema::create('shades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('hex', 7);
            $table->enum('tone', ['light', 'medium', 'tan', 'deep']);
            $table->enum('undertone', ['warm', 'cool', 'neutral']);
            $table->unsignedInteger('stock')->default(0);
            $table->string('bpom', 40);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('shade_name', 60);
            $table->string('reviewer', 40);
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->boolean('verified')->default(false);
            $table->boolean('approved')->default(false);
            $table->boolean('dummy')->default(false);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->string('name', 80);
            $table->string('email', 120);
            $table->string('phone', 20);
            $table->string('address', 255);
            $table->string('province', 60);
            $table->string('city', 60);
            $table->string('district', 60);
            $table->string('postal', 5);
            $table->string('shipping', 20);
            $table->unsignedInteger('shipping_cost');
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('promo_discount')->default(0);
            $table->string('voucher', 20)->nullable();
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('total');
            $table->string('payment_method', 20);
            $table->string('payment_status', 30)->default('Belum dibayar');
            $table->string('status', 20)->default('Diproses');
            $table->string('tracking', 40)->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('shade_id');
            $table->string('product_name');
            $table->string('shade_name', 60);
            $table->unsignedInteger('price');
            $table->unsignedTinyInteger('qty');
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // newsletter | contact
            $table->string('email', 120);
            $table->text('body')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('shades');
        Schema::dropIfExists('products');
    }
};
