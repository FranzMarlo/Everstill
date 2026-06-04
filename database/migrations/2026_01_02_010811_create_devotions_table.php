<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('devotions', function (Blueprint $table) {
            $table->id(); // devotion_id
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->date('date_published')->nullable();
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devotions');
    }
};
