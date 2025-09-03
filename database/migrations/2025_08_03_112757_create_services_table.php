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
        Schema::create('services', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_service');
            $table->decimal('price', 12, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('is_active', ['active', 'inactive'])->default('active');
            // FK
            $table->uuid('categories_id');
            $table->foreign('categories_id')->references('id')->on('categories')->cascadeOnDelete();
            // TS
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
