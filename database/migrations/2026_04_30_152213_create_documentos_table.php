<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('documento_tipos', function (Blueprint $table) {
        $table->integer('id')->primary(); // El código de columna de la columna de tipo de documento (1, 2, 13)
        $table->string('descripcion');    // El nombre tipo de documento (DNI, Pasaporte, extranjero...)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
