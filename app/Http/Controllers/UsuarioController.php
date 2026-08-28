<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $q = User::with('role');

        if ($request->filled('buscar')) {
            $s = $request->buscar;
            $q->where(fn ($x) => $x->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }
        if ($request->filled('role_id')) $q->where('role_id', $request->role_id);
        if ($request->filled('activo') && $request->activo !== '') $q->where('activo', $request->activo);

        $usuarios = $q->orderBy('name')->paginate(20)->withQueryString();
        $roles = Role::orderBy('nombre')->get();

        return view('usuarios.index', compact('usuarios', 'roles'));
    }

    public function create()
    {
        $roles = Role::orderBy('nombre')->get();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id'  => ['required', Rule::exists('roles', 'id')],
        ]);

        User::create($request->only(['name', 'email', 'password', 'role_id']) + ['activo' => $request->boolean('activo', true)]);

        return $this->respond($request, 'Usuario creado correctamente.', fn () => redirect()->route('usuarios.index'));
    }

    public function edit(User $usuario)
    {
        $roles = Role::orderBy('nombre')->get();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => 'nullable|string|min:8',
            'role_id'  => ['required', Rule::exists('roles', 'id')],
        ]);

        $data = $request->only(['name', 'email', 'role_id']) + ['activo' => $request->boolean('activo')];
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $usuario->update($data);

        return $this->respond($request, 'Usuario actualizado.', fn () => redirect()->route('usuarios.index'));
    }

    public function toggleActivo(User $usuario)
    {
        abort_if($usuario->id === auth()->id(), 403, 'No puedes desactivar tu propio usuario.');
        $usuario->update(['activo' => !$usuario->activo]);
        $estado = $usuario->activo ? 'activado' : 'desactivado';
        return back()->with('success', "Usuario {$usuario->name} {$estado}.");
    }

    public function destroy(User $usuario)
    {
        abort_if($usuario->id === auth()->id(), 403, 'No puedes eliminar tu propio usuario.');
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado.');
    }
}
