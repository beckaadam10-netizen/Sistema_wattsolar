<?php

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->foreignId('categoria_id')->nullable()->after('categoria')->constrained('categorias')->nullOnDelete();
        });

        Producto::whereNotNull('categoria')->where('categoria', '!=', '')->distinct()->pluck('categoria')
            ->each(function (string $nombre) {
                $categoria = Categoria::firstOrCreate(['nombre' => $nombre]);
                Producto::where('categoria', $nombre)->update(['categoria_id' => $categoria->id]);
            });

        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('categoria');
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('categoria')->nullable()->after('nombre');
        });

        Producto::with('categoria')->get()->each(function (Producto $producto) {
            $producto->update(['categoria' => $producto->categoria?->nombre]);
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('categoria_id');
        });
    }
};
