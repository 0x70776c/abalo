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
        Schema::create('ab_articlecategory', function (Blueprint $table) {
            $table->id();
            $table->string('ab_name',100)->unique();
            $table->string('ab_description',1000)->nullable();
            // ab_parent: Referenz auf die mögliche Elternkategorie, nullable
            // Da es auf die eigene ID verweist, muss es auch ein unsignedBigInteger sein.
            $table->unsignedBigInteger('ab_parent')->nullable();
            // Der Fremdschlüssel verweist auf die gleiche Tabelle ('ab_articlecategory')
            $table->foreign('ab_parent')->references('id')->on('ab_articlecategory');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ab_articlecategory');
    }
};
