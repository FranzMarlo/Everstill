<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('devotion_verse', function (Blueprint $table) {
            $table->foreignId('devotion_id')->constrained('devotions')->onDelete('cascade');
            $table->foreignId('verse_id')->constrained('bibleverses')->onDelete('cascade');
            $table->primary(['devotion_id', 'verse_id']); // composite PK
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devotion_verse');
    }
};
