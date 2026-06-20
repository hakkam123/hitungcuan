<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();

            $table->unique(['user_id', 'name']);
        });

        Schema::create('fixed_costs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('business_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('amount', 14, 2);
            $table->timestamps();

            $table->index(['business_id', 'name']);
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('business_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('purchase_qty', 12, 2);
            $table->string('unit', 20);
            $table->decimal('purchase_price', 14, 2);
            $table->decimal('unit_price', 16, 4);
            $table->timestamps();

            $table->unique(['business_id', 'name', 'unit']);
        });

        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('business_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('desired_margin', 5, 2);
            $table->timestamps();

            $table->unique(['business_id', 'name']);
        });

        Schema::create('product_ingredients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('ingredient_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity_needed', 12, 2);
            $table->timestamps();

            $table->unique(['product_id', 'ingredient_id']);
        });

        Schema::create('sales_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('business_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity_sold');
            $table->decimal('sold_at_price', 14, 2);
            $table->decimal('total_hpp', 14, 2);
            $table->timestamp('sold_at');
            $table->timestamps();

            $table->index(['business_id', 'sold_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_logs');
        Schema::dropIfExists('product_ingredients');
        Schema::dropIfExists('products');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('fixed_costs');
        Schema::dropIfExists('businesses');
    }
};
