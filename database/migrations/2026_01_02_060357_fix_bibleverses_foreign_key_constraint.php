<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        // For SQLite, we need to recreate the table to fix foreign keys

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Backup existing data
        $verses = DB::table('bibleverses')->get();

        // Drop and recreate table
        Schema::dropIfExists('bibleverses');

        Schema::create('bibleverses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('devotion_id');
            $table->unsignedBigInteger('book_id');
            $table->integer('chapter');
            $table->integer('verse');
            $table->text('text');
            $table->timestamps();

            // Correct foreign key constraint
            $table->foreign('devotion_id')->references('id')->on('devotions')->onDelete('cascade');
            $table->foreign('book_id')->references('book_id')->on('biblebook')->onDelete('cascade');
        });

        // Restore data
        foreach ($verses as $verse) {
            DB::table('bibleverses')->insert((array) $verse);
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down()
    {
        Schema::dropIfExists('bibleverses');
    }
};