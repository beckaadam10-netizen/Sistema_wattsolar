<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    const CAMPOS = ['empresa_nombre', 'empresa_nit', 'empresa_telefono', 'empresa_email', 'empresa_web', 'empresa_direccion', 'moneda'];

    public function index()
    {
        $config = collect(self::CAMPOS)->mapWithKeys(fn($c) => [$c => Configuracion::obtener($c)]);
        return view('config.index', compact('config'));
    }

    public function update(Request $request)
    {
        foreach (self::CAMPOS as $campo) {
            Configuracion::guardar($campo, $request->input($campo));
        }

        return redirect()->route('config.index')->with('success', 'Configuración guardada correctamente.');
    }
}
