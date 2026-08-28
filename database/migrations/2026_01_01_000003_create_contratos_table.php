<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('ingeniero_id')->nullable()->constrained('ingenieros')->nullOnDelete();
            $table->string('tipo')->default('instalacion_solar');
            $table->string('estado')->default('borrador');
            $table->date('inicio')->nullable();
            $table->date('fin_est')->nullable();
            $table->date('fin_real')->nullable();
            $table->decimal('valor', 12, 2)->default(0);
            $table->decimal('pagado', 12, 2)->default(0);
            $table->string('direccion')->nullable();
            $table->string('municipio')->nullable();
            $table->string('departamento')->nullable();
            $table->integer('paneles')->nullable();
            $table->text('descripcion')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('contratos'); }
};
