<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('livraisons', function (Blueprint $table) {
            $table->foreignId('bon_de_livraison_id')
                ->nullable()
                ->after('id')
                ->constrained('bon_de_livraisons')
                ->onDelete('set null');
        });

        // database/migrations/xxxx_create_bon_de_livraisons_table.php

    Schema::create('bon_de_livraisons', function (Blueprint $table) {
        $table->id();
        $table->string('numero_bl')->unique(); // Doit être "numero_bl" pas "micro_bl"
        $table->date('date_bl');
        $table->foreignId('client_id')->constrained();
        $table->foreignId('livraison_id')->constrained()->unique();
        $table->text('adresse_livraison');
        $table->string('statut')->default('attente');
        $table->decimal('montant_total', 10, 2)->default(0);
        $table->text('notes')->nullable();
        $table->timestamps();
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