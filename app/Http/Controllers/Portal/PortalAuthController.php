<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalAuthController extends Controller
{
    public function show()
    {
        if (Auth::guard('cliente')->check()) {
            return redirect()->route('portal.dashboard');
        }

        return view('portal.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nombre_completo' => ['required', 'string'],
            'nit'             => ['required', 'string'],
        ]);

        $nit = trim($request->nit);
        $nombreBuscado = $this->normalizar($request->nombre_completo);

        $cliente = Cliente::where('nit', $nit)->where('activo', true)->first();

        if (! $cliente || $this->normalizar($cliente->nombre_completo) !== $nombreBuscado) {
            return back()
                ->withErrors(['nombre_completo' => 'No encontramos un cliente con ese nombre y NIT/CI. Verifica tus datos.'])
                ->onlyInput('nombre_completo');
        }

        Auth::guard('cliente')->login($cliente);
        $request->session()->regenerate();

        return redirect()->route('portal.dashboard');
    }

    private function normalizar(string $valor): string
    {
        return trim(preg_replace('/\s+/', ' ', mb_strtolower($valor)));
    }

    public function logout(Request $request)
    {
        Auth::guard('cliente')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }
}
