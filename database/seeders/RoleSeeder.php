<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(
            ['nombre' => 'Superadministrador'],
            ['descripcion' => 'Acceso total al sistema.', 'permisos' => null, 'es_sistema' => true]
        );

        Role::updateOrCreate(
            ['nombre' => 'Administrador'],
            [
                'descripcion' => 'Gestión completa de contratos, clientes y usuarios.',
                'es_sistema' => false,
                'permisos' => [
                    'contratos.ver', 'contratos.crear', 'contratos.editar', 'contratos.cambiar-estado', 'contratos.registrar-pago',
                    'clientes.ver', 'clientes.crear', 'clientes.editar',
                    'ingenieros.ver', 'ingenieros.crear', 'ingenieros.editar',
                    'documentos.ver', 'documentos.crear', 'documentos.descargar',
                    'productos.ver', 'productos.crear', 'productos.editar',
                    'categorias.ver', 'categorias.crear', 'categorias.editar',
                    'reportes.ver', 'reportes.exportar',
                ],
            ]
        );

        Role::updateOrCreate(
            ['nombre' => 'Coordinador'],
            [
                'descripcion' => 'Puede gestionar contratos y subir documentos.',
                'es_sistema' => false,
                'permisos' => [
                    'contratos.ver', 'contratos.crear', 'contratos.editar', 'contratos.cambiar-estado', 'contratos.registrar-pago',
                    'clientes.ver', 'documentos.ver', 'documentos.crear', 'productos.ver',
                ],
            ]
        );

        Role::updateOrCreate(
            ['nombre' => 'Visor'],
            [
                'descripcion' => 'Solo puede consultar información.',
                'es_sistema' => false,
                'permisos' => ['contratos.ver', 'clientes.ver', 'ingenieros.ver', 'documentos.ver', 'productos.ver', 'reportes.ver'],
            ]
        );
    }
}
