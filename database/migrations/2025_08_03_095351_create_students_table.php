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
        Schema::create('students', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_student');
            $table->string('code_student')->nullable();
            $table->string('nisn')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['l', 'p'])->default('l');
            $table->enum('religion', ['islam', 'christian', 'budha', 'hindu', 'konghucu', 'others'])->default('islam');
            $table->text('address')->nullable();
            $table->string('hobbies')->nullable();
            $table->string('aspiration')->nullable();
            $table->string('images_src')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            // FK
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            // TS
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
