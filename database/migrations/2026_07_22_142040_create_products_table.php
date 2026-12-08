<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->longText('summary')->nullable();
            $table->string('brand_id')->nullable();
            $table->tinyInteger('is_active')->default(0);
            $table->tinyInteger('show_in_home')->default(0);
            $table->tinyInteger('featured')->default(0);
            $table->string('slug')->nullable();
            $table->string('stock')->nullable();
            $table->string('price')->nullable();
            $table->string('discunt')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
