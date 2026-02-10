<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bon_de_commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_bon_commande')->unique();
            $table->foreignId('proforma_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->date('date_commande');
            $table->decimal('montant_ht', 10, 2);
            $table->decimal('tva', 10, 2)->default(0);
            $table->decimal('montant_ttc', 10, 2);
            $table->enum('statut', ['en_attente', 'en_cours', 'livre', 'annule'])->default('en_attente');
            $table->text('notes')->nullable();
            $table->text('conditions_paiement')->nullable();
            $table->date('date_livraison_prevue')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bon_de_commandes');
    }
};