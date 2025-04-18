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
        $table->string('product_type');
        $table->string('name');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->enum('unit', ['dona', 'kg'])->default('dona');
        $table->unsignedInteger('price'); // Butun son, manfiy bo'lmasin
        $table->unsignedInteger('stock'); // Butun son, manfiy bo'lmasin
        $table->text('description')->nullable();
        $table->string('image_url')->nullable();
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
