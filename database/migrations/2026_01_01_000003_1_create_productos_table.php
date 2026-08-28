<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->string('categoria')->nullable();
            $table->decimal('precio', 12, 2)->default(0);
            $table->string('unidad')->default('un');
            $table->integer('stock')->nullable();
            $table->boolean('activo')->default(true);
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('productos'); }
};
