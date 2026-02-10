<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('proforma_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('proforma_id')->constrained()->onDelete('cascade');
        $table->string('designation'); // ancien nom
        $table->integer('quantite');
        $table->decimal('prix', 10, 2); // ancien nom
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('proforma_details');
    }
};