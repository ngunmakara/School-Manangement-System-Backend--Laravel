<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('code', 20);
            $table->string('head_of_department', 120)->nullable();
            $table->string('description', 500)->nullable();
            $table->timestamps();

            $table->unique('name');
            $table->unique('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
