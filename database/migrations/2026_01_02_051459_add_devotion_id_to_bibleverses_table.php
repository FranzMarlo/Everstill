<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bibleverses', function (Blueprint $table) {
            $table->foreignId('devotion_id')
                ->constrained('devotions')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bibleverses', function (Blueprint $table) {
            $table->dropForeign(['devotion_id']);
            $table->dropColumn('devotion_id');
        });
    }
};

