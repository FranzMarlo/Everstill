<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bibleverses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('devotion_id')->constrained('devotions')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('biblebook')->onDelete('cascade');
            $table->integer('chapter');
            $table->integer('verse');
            $table->text('text');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bibleverses');
    }
};
