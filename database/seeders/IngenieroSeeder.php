<?php

namespace Database\Seeders;

use App\Models\Ingeniero;
use Illuminate\Database\Seeder;

class IngenieroSeeder extends Seeder
{
    public function run(): void
    {
        $ingenieros = [
            ['nombre'=>'Andrés','apellido'=>'Vargas','especialidad'=>'Instalación on-grid','telefono'=>'72100001','email'=>'a.vargas@wattsolar.com','zona'=>'Cochabamba','activo'=>true],
            ['nombre'=>'Lucía','apellido'=>'Fernández','especialidad'=>'Sistemas híbridos','telefono'=>'72100002','email'=>'l.fernandez@wattsolar.com','zona'=>'La Paz','activo'=>true],
            ['nombre'=>'Miguel','apellido'=>'Salazar','especialidad'=>'Mantenimiento preventivo','telefono'=>'72100003','email'=>'m.salazar@wattsolar.com','zona'=>'Santa Cruz','activo'=>true],
            ['nombre'=>'Patricia','apellido'=>'Rojas','especialidad'=>'Sistemas off-grid','telefono'=>'72100004','email'=>'p.rojas@wattsolar.com','zona'=>'Oruro','activo'=>true],
            ['nombre'=>'Diego','apellido'=>'Oporto','especialidad'=>'Instalación residencial','telefono'=>'72100005','email'=>'d.oporto@wattsolar.com','zona'=>'Tarija','activo'=>true],
            ['nombre'=>'Carmen','apellido'=>'Bellido','especialidad'=>'Auditoría energética','telefono'=>'72100006','email'=>'c.bellido@wattsolar.com','zona'=>'El Alto','activo'=>false],
        ];

        foreach ($ingenieros as $i) {
            Ingeniero::create($i);
        }
    }
}
