<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = Role::where('nombre', 'Superadministrador')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@wattsolar.com'],
            [
                'name' => 'Administrador',
                'password' => 'Wattsolar2024!',
                'role_id' => $superadmin->id,
                'activo' => true,
            ]
        );
    }
}
