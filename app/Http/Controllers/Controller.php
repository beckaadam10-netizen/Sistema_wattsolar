<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Responde con JSON cuando la petición viene del formulario flotante (AJAX),
     * o con la redirección normal cuando es una navegación de página completa.
     */
    protected function respond(Request $request, string $message, Closure $redirect): RedirectResponse|JsonResponse
    {
        $response = $redirect()->with('success', $message);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true, 'redirect' => $response->getTargetUrl(), 'message' => $message]);
        }

        return $response;
    }
}
