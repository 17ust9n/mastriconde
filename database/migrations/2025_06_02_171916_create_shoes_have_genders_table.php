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
        Schema::create('shoes_have_genders', function (Blueprint $table) {
            $table->foreignId('shoe_fk')->constrained(table: 'shoes', column: 'shoe_id');
            $table->unsignedSmallInteger('gender_fk');
            $table->foreign('gender_fk')->references('gender_id')->on('genders');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shoes_have_genders');
    }
};
