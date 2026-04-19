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
        Schema::create('ab_user', function (Blueprint $table) {
            $table->id(); // uint8, Pirmärschlüssel
            $table->string('ab_name', 80)->unique(); //varchar80, eindeutig
            $table->string('ab_password', 200);
            $table->string('ab_mail', 200)->unique();
            // NOT NULL ist standart sonst -> nullable();



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ab_user');
    }
};
