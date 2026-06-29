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
        Schema::create('ab_article', function (Blueprint $table) {
            $table->id();
            $table->string('ab_name', 80);
            $table->integer('ab_price');
            $table->string('ab_description', 1000);
            $table->unsignedBigInteger('ab_creator_id');//referenz auf ab user
            $table->foreign('ab_creator_id')->references('id')->on('ab_user');
            $table->timestamp('ab_createdate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): voidd
    {
        Schema::dropIfExists('ab_article');
    }
};
