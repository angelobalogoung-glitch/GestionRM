<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('echantillons', function (Blueprint $table) {
            $table->id();
            $table->string('nom_reference');
            $table->string('rm_numero');
            $table->string('gamme');
            $table->string('partie'); // Indique si c'est "Partie 1" ou "Partie 2"
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('echantillons');
    }
};