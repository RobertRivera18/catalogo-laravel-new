<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ajustes de la tienda y del sorteo (clave → JSON)
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value');
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('model')->nullable();
            $table->enum('gender', ['hombre', 'mujer', 'unisex'])->default('unisex');
            $table->string('sku')->nullable()->index();
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedTinyInteger('discount')->default(0);
            $table->integer('stock')->default(0);
            $table->json('images')->nullable();
            $table->json('variants')->nullable();
            $table->string('size')->nullable();
            $table->string('notes')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_new')->default(false);
            $table->boolean('active')->default(true);
            $table->integer('order')->default(100);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('image_url')->nullable();
            $table->string('link')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('city', 40)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('comment');
            $table->json('photos')->nullable();
            $table->boolean('approved')->default(false);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();
            $table->json('items');
            $table->decimal('total', 10, 2);
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->string('customer_city');
            $table->text('customer_notes')->nullable();
            $table->enum('status', ['nuevo', 'confirmado', 'enviado', 'entregado', 'cancelado'])->default('nuevo')->index();
            $table->boolean('stock_applied')->default(false);
            $table->unsignedInteger('coupons')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('settings');
    }
};
