<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('biblebook', function (Blueprint $table) {
            $table->id('book_id');
            $table->string('name');
            $table->string('testament', 45);
        });
    }

    public function down()
    {
        Schema::dropIfExists('biblebook');
    }


};
