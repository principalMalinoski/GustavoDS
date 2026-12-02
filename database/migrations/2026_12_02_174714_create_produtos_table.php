<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

<<<<<<< HEAD
return new class extends Migration {

    public function up(): void{

        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->decimal('preco', 10, 2);
            $table->integer('uantidade');
=======
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
>>>>>>> a882fec2880f704382fe652c00efa7562c385247
            $table->timestamps();
        });
    }

<<<<<<< HEAD
    public function down(): void {
        Schemae::dropIfExists('produtos');
    }

};
=======
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
>>>>>>> a882fec2880f704382fe652c00efa7562c385247
