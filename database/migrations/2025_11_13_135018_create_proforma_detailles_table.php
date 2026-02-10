<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('proforma_details', function (Blueprint $table) {
            $table->decimal('prix_unitaire', 15, 2)->change(); // Augmente à 15 chiffres au total
        });
    }

    public function down()
    {
        Schema::table('proforma_details', function (Blueprint $table) {
            $table->decimal('prix_unitaire', 10, 2)->change();
        });
    }
};