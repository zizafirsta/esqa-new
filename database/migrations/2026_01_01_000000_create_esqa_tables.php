<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('category'); $t->string('grp');
            $t->unsignedInteger('price'); $t->unsignedTinyInteger('promo')->default(0);
            $t->unsignedInteger('sold')->default(0); $t->string('badge')->nullable(); $t->string('emoji')->default('💄');
            $t->string('net_weight')->nullable(); $t->text('ingredients')->nullable(); $t->text('benefits')->nullable(); $t->text('tips')->nullable();
            $t->boolean('is_halal')->default(false); $t->boolean('is_vegan')->default(false);
            $t->timestamp('released_at')->nullable(); $t->timestamps();
        });
        Schema::create('shades', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('hex', 7); $t->string('tone'); $t->string('undertone');
            $t->unsignedInteger('stock')->default(20); $t->string('bpom')->nullable(); $t->timestamps();
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('shade_name'); $t->string('reviewer'); $t->unsignedTinyInteger('rating'); $t->text('body');
            $t->boolean('verified')->default(false); $t->boolean('approved')->default(false); $t->boolean('dummy')->default(false); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('number')->unique(); $t->string('name'); $t->string('email'); $t->string('phone');
            $t->text('address'); $t->string('province'); $t->string('city'); $t->string('district'); $t->string('postal', 10);
            $t->string('shipping'); $t->unsignedInteger('shipping_cost'); $t->string('voucher')->nullable(); $t->unsignedInteger('discount')->default(0);
            $t->unsignedInteger('total'); $t->string('payment_method'); $t->string('payment_status')->default('Menunggu pembayaran');
            $t->string('status')->default('Diproses'); $t->string('tracking')->nullable(); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('product_id'); $t->unsignedBigInteger('shade_id');
            $t->string('product_name'); $t->string('shade_name'); $t->unsignedInteger('price'); $t->unsignedInteger('qty');
        });
        Schema::create('messages', function (Blueprint $t) {
            $t->id(); $t->string('type'); $t->string('email'); $t->text('body')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['messages','order_items','orders','reviews','shades','products'] as $n) Schema::dropIfExists($n);
    }
};
