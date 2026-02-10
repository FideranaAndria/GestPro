<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('livraisons', function (Blueprint $table) {
            // Ajoutez la colonne qui fait référence à bon_de_livraisons
            $table->foreignId('bon_de_livraison_id')
                  ->nullable()
                  ->constrained('bon_de_livraisons')
                  ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('livraisons', function (Blueprint $table) {
            $table->dropForeign(['bon_de_livraison_id']);
            $table->dropColumn('bon_de_livraison_id');
        });
    }
};