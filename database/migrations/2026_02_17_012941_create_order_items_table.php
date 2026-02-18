<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->enum('size', ['small', 'medium', 'large']);
            $table->integer('qty')->default(1);
            $table->primary(['order_id', 'product_id', 'size']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
