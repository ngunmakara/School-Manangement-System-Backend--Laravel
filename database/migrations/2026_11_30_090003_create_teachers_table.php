<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('teacher_id', 50);
            $table->string('full_name', 120);
            $table->string('email', 150);
            $table->string('phone', 30)->nullable();
            $table->string('department', 120);
            $table->string('specialization', 120);
            $table->date('hire_date');
            $table->string('status', 20)->default('Active');
            $table->timestamps();

            $table->unique('teacher_id');
            $table->unique('email');
            $table->index(['status', 'department']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
