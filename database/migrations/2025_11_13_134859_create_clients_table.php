<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('clients', function (Blueprint $table) {
        $table->id(); // Crée un champ 'id' auto-incrémenté
        $table->string('Nom');
        $table->string('Email');
        $table->string('Contact');
        $table->text('Adresse');
        $table->timestamps();
    });
}
};
