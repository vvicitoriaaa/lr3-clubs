<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Создаём таблицу clubs
    public function up(): void
    {
        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country');
            $table->date('founded_at');
            $table->string('leader');
            $table->text('description');
            $table->text('trophies')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
            $table->softDeletes(); // колонка deleted_at для "мягкого" удаления
        });
    }

    // Удаляем таблицу (откат миграции)
    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }
};
