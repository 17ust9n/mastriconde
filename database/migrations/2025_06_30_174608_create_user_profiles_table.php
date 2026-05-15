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
    Schema::create('userprofiles', function (Blueprint $table) {
        $table->bigInteger('user_id')->primary(); // 'user_id' como PRIMARY KEY
        $table->string('name'); // 'name' (varchar)
        $table->string('category'); // 'category' (varchar)
        $table->unsignedSmallInteger('gender_fk'); // 'gender_fk' (foreign key a tabla gender)
        $table->string('text'); // 'text' (varchar)
        $table->integer('age'); // 'age' (integer)
        $table->timestamps();

        $table->foreign('gender_fk')->references('gender_id')->on('genders')->onDelete('cascade');// Tiempos de creación y actualización
    });
    }

    public function down()
    {
    Schema::dropIfExists('userprofiles');
    }
};
