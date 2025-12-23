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
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            // Short strings
            $table->string('image')->nullable(); // if image path or URL
            $table->string('item_code');
            $table->string('item_name');

            // Foreign keys (unsignedBigInteger)
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('rack_id');

            $table->text('description')->nullable();

            // Stock is numeric
            $table->integer('stock')->default(0);

            $table->timestamps();

            // Optional: Foreign key constraints (if categories/racks table exists)
            // $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            // $table->foreign('rack_id')->references('id')->on('racks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
