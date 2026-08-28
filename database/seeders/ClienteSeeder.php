<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['nombre'=>'Carlos','apellido'=>'Mendoza','tipo'=>'persona_natural','nit'=>'1234567','telefono'=>'72345678','email'=>'carlos.m@email.com','ciudad'=>'Cochabamba','departamento'=>'Cochabamba','activo'=>true],
            ['nombre'=>'Inversiones','apellido'=>'del Oriente SRL','tipo'=>'empresa','nit'=>'987654321','telefono'=>'33456789','email'=>'contacto@inversionesoriente.com','ciudad'=>'Santa Cruz','departamento'=>'Santa Cruz','activo'=>true],
            ['nombre'=>'María','apellido'=>'Chávez Ríos','tipo'=>'persona_natural','nit'=>'2345678','telefono'=>'77654321','email'=>'maria.chavez@gmail.com','ciudad'=>'La Paz','departamento'=>'La Paz','activo'=>true],
            ['nombre'=>'Agropecuaria','apellido'=>'Los Pinos Ltda','tipo'=>'empresa','nit'=>'456789123','telefono'=>'46789012','email'=>'info@agrospinos.com','ciudad'=>'Tarija','departamento'=>'Tarija','activo'=>true],
            ['nombre'=>'Juan','apellido'=>'Quispe Mamani','tipo'=>'persona_natural','nit'=>'3456789','telefono'=>'70123456','email'=>'jquispe@hotmail.com','ciudad'=>'El Alto','departamento'=>'La Paz','activo'=>true],
            ['nombre'=>'Municipio','apellido'=>'de Potosí','tipo'=>'institucion','nit'=>'111222333','telefono'=>'26234567','email'=>'sistemas@municipiopot.gob.bo','ciudad'=>'Potosí','departamento'=>'Potosí','activo'=>false],
            ['nombre'=>'Cooperativa','apellido'=>'Agropecuaria San Isidro','tipo'=>'cooperativa','nit'=>'222333444','telefono'=>'64567890','email'=>'coop.sanisidro@gmail.com','ciudad'=>'Sucre','departamento'=>'Chuquisaca','activo'=>true],
            ['nombre'=>'Instituto','apellido'=>'Tecnológico del Beni','tipo'=>'institucion','nit'=>'333444555','telefono'=>'34678901','email'=>'rector@itbeni.edu.bo','ciudad'=>'Trinidad','departamento'=>'Beni','activo'=>true],
            ['nombre'=>'Rosa','apellido'=>'Torrico Vda. de Luna','tipo'=>'persona_natural','nit'=>'4567890','telefono'=>'76543210','email'=>'rosa.torrico@gmail.com','ciudad'=>'Oruro','departamento'=>'Oruro','activo'=>true],
            ['nombre'=>'ONG','apellido'=>'Energía Para Todos','tipo'=>'ong','nit'=>'444555666','telefono'=>'62345678','email'=>'proyectos@energiaparatodos.org','ciudad'=>'Cobija','departamento'=>'Pando','activo'=>true],
        ];

        foreach ($clientes as $c) {
            Cliente::create($c);
        }
    }
}
