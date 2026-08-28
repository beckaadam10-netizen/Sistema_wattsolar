<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['codigo'=>'PAN-400M','nombre'=>'Panel solar monocristalino 400W','categoria'=>'Paneles','precio'=>690,'unidad'=>'un','stock'=>120,'activo'=>true,'descripcion'=>'Monocristalino PERC, 400W, 21.3% eficiencia'],
            ['codigo'=>'INV-5K','nombre'=>'Inversor híbrido 5 kW','categoria'=>'Inversores','precio'=>4900,'unidad'=>'un','stock'=>8,'activo'=>true,'descripcion'=>'Monofásico, 48V DC, WiFi incluido'],
            ['codigo'=>'BAT-200AH','nombre'=>'Batería litio 200Ah 48V','categoria'=>'Baterías','precio'=>7800,'unidad'=>'un','stock'=>5,'activo'=>true,'descripcion'=>'LiFePO4, BMS integrado, 10 años garantía'],
            ['codigo'=>'EST-ALU','nombre'=>'Estructura aluminio para cubierta','categoria'=>'Estructuras','precio'=>280,'unidad'=>'kit','stock'=>30,'activo'=>true,'descripcion'=>'Kit 4 paneles, anclaje universal'],
            ['codigo'=>'CAB-6MM','nombre'=>'Cable solar 6 mm² (rojo/negro)','categoria'=>'Cables','precio'=>9,'unidad'=>'m','stock'=>500,'activo'=>true,'descripcion'=>'Doble aislamiento UV, norma IEC'],
            ['codigo'=>'INST-BASICA','nombre'=>'Instalación básica','categoria'=>'Servicios','precio'=>1230,'unidad'=>'gl','stock'=>null,'activo'=>true,'descripcion'=>'Mano de obra + puesta en marcha'],
            ['codigo'=>'MC4-PAR','nombre'=>'Conectores MC4 par H/M','categoria'=>'Cables','precio'=>18,'unidad'=>'un','stock'=>200,'activo'=>true,'descripcion'=>'IP67, certificado TÜV'],
            ['codigo'=>'INV-3K-OFF','nombre'=>'Inversor/cargador 3 kW off-grid','categoria'=>'Inversores','precio'=>2840,'unidad'=>'un','stock'=>3,'activo'=>false,'descripcion'=>'Onda senoidal pura, 24 V DC'],
        ];

        $categoriaIds = [];
        foreach ($productos as $p) {
            $nombreCategoria = $p['categoria'];
            unset($p['categoria']);
            $categoriaIds[$nombreCategoria] ??= Categoria::firstOrCreate(['nombre' => $nombreCategoria])->id;
            $p['categoria_id'] = $categoriaIds[$nombreCategoria];

            Producto::create($p);
        }
    }
}
