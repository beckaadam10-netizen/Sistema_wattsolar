<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->string('tipo')->default('otro');
            $table->string('nombre');
            $table->string('archivo');
            $table->bigInteger('tamanio')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('ruta')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('documentos'); }
};
