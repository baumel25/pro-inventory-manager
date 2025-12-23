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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            // Correct data types
            $table->date('date');
            $table->unsignedBigInteger('item_id');
            $table->integer('qty');

            // Long text stays as text
            $table->text('description');

            // Short values must be string (VARCHAR)
            $table->string('book')->default('-');
            $table->string('physical')->default('-');
            $table->string('difference')->default('-');
            $table->string('opname')->default('no');
            $table->string('status');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
