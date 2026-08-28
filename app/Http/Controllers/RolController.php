<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RolController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('usuarios')->orderByDesc('es_sistema')->orderBy('nombre')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $modulos = config('permisos');
        return view('roles.create', compact('modulos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:80|unique:roles,nombre',
        ]);

        Role::create([
            'nombre'      => $request->nombre,
            'descripcion' => $request->descripcion,
            'permisos'    => $this->permisosValidos($request->input('permisos', [])),
            'es_sistema'  => false,
        ]);

        return $this->respond($request, "Rol «{$request->nombre}» creado correctamente.", fn () => redirect()->route('roles.index'));
    }

    public function edit(Role $role)
    {
        abort_if($role->es_sistema, 403, 'El rol de sistema no se puede editar.');
        $modulos = config('permisos');
        return view('roles.edit', compact('role', 'modulos'));
    }

    public function update(Request $request, Role $role)
    {
        abort_if($role->es_sistema, 403, 'El rol de sistema no se puede editar.');

        $request->validate([
            'nombre' => ['required', 'string', 'max:80', Rule::unique('roles', 'nombre')->ignore($role->id)],
        ]);

        $role->update([
            'nombre'      => $request->nombre,
            'descripcion' => $request->descripcion,
            'permisos'    => $this->permisosValidos($request->input('permisos', [])),
        ]);

        return $this->respond($request, 'Rol actualizado correctamente.', fn () => redirect()->route('roles.index'));
    }

    public function destroy(Role $role)
    {
        abort_if($role->es_sistema, 403, 'El rol de sistema no se puede eliminar.');

        if ($role->usuarios()->exists()) {
            return back()->with('error', 'No puedes eliminar un rol con usuarios asignados.');
        }

        $nombre = $role->nombre;
        $role->delete();

        return redirect()->route('roles.index')->with('success', "Rol «{$nombre}» eliminado.");
    }

    private function permisosValidos(array $seleccionados): array
    {
        $todos = collect(config('permisos'))
            ->flatMap(fn ($acciones, $modulo) => collect($acciones)->map(fn ($a) => "{$modulo}.{$a}"))
            ->all();

        return array_values(array_intersect($seleccionados, $todos));
    }
}
