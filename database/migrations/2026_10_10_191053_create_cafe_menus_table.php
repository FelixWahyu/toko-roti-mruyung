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
        Schema::create('cafe_menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['coffee', 'non-coffee', 'food', 'snack'])->default('food');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 0)->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_best_seller')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cafe_menus');
    }
};
