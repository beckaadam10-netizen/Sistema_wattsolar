<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('historial', function (Blueprint $table) {
            $table->foreignId('usuario_id')->nullable()->after('tipo')->constrained('users')->nullOnDelete();
            $table->string('estado_de')->nullable()->after('descripcion');
            $table->string('estado_a')->nullable()->after('estado_de');
        });
    }

    public function down(): void
    {
        Schema::table('historial', function (Blueprint $table) {
            $table->dropConstrainedForeignId('usuario_id');
            $table->dropColumn(['estado_de', 'estado_a']);
        });
    }
};
