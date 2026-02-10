<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // database/migrations/xxxx_create_bon_de_livraison_details_table.php
public function up()
{
    Schema::create('bon_de_livraison_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bon_de_livraison_id')->constrained()->onDelete('cascade');
        $table->foreignId('produit_id')->constrained();
        $table->decimal('quantite', 10, 2);
        $table->decimal('prix_unitaire', 10, 2);
        $table->decimal('montant_ht', 12, 2);
        $table->decimal('tva', 5, 2)->default(20.00);
        $table->decimal('montant_ttc', 12, 2);
        $table->text('description')->nullable();
        $table->timestamps();
    });

    }

    public function down()
    {
        Schema::dropIfExists('bon_de_livraison_details');
         Schema::table('bon_de_livraisons', function (Blueprint $table) {
            $table->dropColumn('proforma_id');
              });
    }
};