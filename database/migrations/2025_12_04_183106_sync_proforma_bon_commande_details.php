<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Vérifier que les colonnes existent dans bon_de_commande_details
        if (!Schema::hasColumn('bon_de_commande_details', 'article')) {
            Schema::table('bon_de_commande_details', function (Blueprint $table) {
                $table->string('article')->after('bon_de_commande_id');
            });
        }
        
        if (!Schema::hasColumn('bon_de_commande_details', 'description')) {
            Schema::table('bon_de_commande_details', function (Blueprint $table) {
                $table->text('description')->nullable()->after('article');
            });
        }
        
        if (!Schema::hasColumn('bon_de_commande_details', 'quantite')) {
            Schema::table('bon_de_commande_details', function (Blueprint $table) {
                $table->integer('quantite')->default(1)->after('description');
            });
        }
        
        if (!Schema::hasColumn('bon_de_commande_details', 'prix_unitaire')) {
            Schema::table('bon_de_commande_details', function (Blueprint $table) {
                $table->decimal('prix_unitaire', 10, 2)->after('quantite');
            });
        }
    }

    public function down()
    {
        // Pas de rollback nécessaire
    }
};