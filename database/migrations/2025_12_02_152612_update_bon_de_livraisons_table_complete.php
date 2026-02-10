<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bon_de_livraisons', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            if (!Schema::hasColumn('bon_de_livraisons', 'numero_bl')) {
                $table->string('numero_bl')->unique()->after('id');
            }
            
            if (!Schema::hasColumn('bon_de_livraisons', 'date_bl')) {
                $table->date('date_bl')->after('numero_bl');
            }
            
            if (!Schema::hasColumn('bon_de_livraisons', 'client_id')) {
                $table->foreignId('client_id')->after('date_bl')->constrained()->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('bon_de_livraisons', 'livraison_id')) {
                $table->foreignId('livraison_id')->nullable()->after('client_id')->constrained()->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('bon_de_livraisons', 'adresse_livraison')) {
                $table->text('adresse_livraison')->after('livraison_id');
            }
            
            if (!Schema::hasColumn('bon_de_livraisons', 'statut')) {
                $table->enum('statut', ['en_preparation', 'expedie', 'livre', 'annule'])
                    ->default('en_preparation')
                    ->after('adresse_livraison');
            }
            
            if (!Schema::hasColumn('bon_de_livraisons', 'montant_total')) {
                $table->decimal('montant_total', 12, 2)->default(0)->after('statut');
            }
            
            if (!Schema::hasColumn('bon_de_livraisons', 'notes')) {
                $table->text('notes')->nullable()->after('montant_total');
            }
        });
    }

    public function down()
    {
        Schema::table('bon_de_livraisons', function (Blueprint $table) {
            // Ne pas supprimer pour éviter la perte de données
        });
    }
};