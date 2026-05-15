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
    Schema::create('shoes', function (Blueprint $table) {
        $table->id('shoe_id');
        $table->unsignedTinyInteger('rating_fk');
        $table->unsignedSmallInteger('gender_fk');
        $table->string('title');
        $table->decimal('price', 8, 2);

        $table->timestamps();

        $table->foreign('gender_fk')->references('gender_id')->on('genders');

        $table->text('text')->nullable();


    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shoes');
    }
};
