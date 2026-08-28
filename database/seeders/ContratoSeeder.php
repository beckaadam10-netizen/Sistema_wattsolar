<?php

namespace Database\Seeders;

use App\Models\Contrato;
use App\Models\ContratoItem;
use App\Models\Historial;
use Illuminate\Database\Seeder;

class ContratoSeeder extends Seeder
{
    public function run(): void
    {
        $contratos = [
            ['numero'=>'WS-2026-0001','cliente_id'=>1,'ingeniero_id'=>1,'tipo'=>'instalacion_solar','estado'=>'completado','inicio'=>'2026-01-15','fin_est'=>'2026-03-15','fin_real'=>'2026-03-12','valor'=>65000,'pagado'=>65000,'direccion'=>'Av. Blanco Galindo #1234','municipio'=>'Cochabamba','departamento'=>'Cochabamba','paneles'=>14,'descripcion'=>'Instalación sistema solar on-grid para vivienda unifamiliar de dos pisos. Incluye 14 paneles de 450W, inversor monofásico e instalación eléctrica.'],
            ['numero'=>'WS-2026-0002','cliente_id'=>2,'ingeniero_id'=>4,'tipo'=>'mantenimiento','estado'=>'activo','inicio'=>'2026-03-01','fin_est'=>'2026-03-30','fin_real'=>null,'valor'=>12000,'pagado'=>6000,'direccion'=>'Calle Murillo #234','municipio'=>'Santa Cruz','departamento'=>'Santa Cruz','paneles'=>null,'descripcion'=>'Mantenimiento preventivo semestral. Limpieza de paneles, revisión de conexiones y verificación del inversor.'],
            ['numero'=>'WS-2026-0003','cliente_id'=>3,'ingeniero_id'=>2,'tipo'=>'instalacion_solar','estado'=>'en_ejecucion','inicio'=>'2026-02-10','fin_est'=>'2026-05-10','fin_real'=>null,'valor'=>92000,'pagado'=>46000,'direccion'=>'Av. Camacho #1441','municipio'=>'La Paz','departamento'=>'La Paz','paneles'=>25,'descripcion'=>'Sistema solar para tres sedes empresariales. Proyecto integrado con medición neta.','notas'=>'Requiere permisos de la copropiedad para cada sede.'],
            ['numero'=>'WS-2026-0004','cliente_id'=>7,'ingeniero_id'=>null,'tipo'=>'consultoria','estado'=>'borrador','inicio'=>'2026-04-01','fin_est'=>'2026-04-30','fin_real'=>null,'valor'=>22000,'pagado'=>0,'direccion'=>'Carretera Potosí Km 3','municipio'=>'Sucre','departamento'=>'Chuquisaca','paneles'=>null,'descripcion'=>'Consultoría para diseño de sistema solar comunitario. Incluye estudio de viabilidad y anteproyecto.','notas'=>'Financiado por Fondesif. Pendiente firma contrato.'],
            ['numero'=>'WS-2026-0005','cliente_id'=>8,'ingeniero_id'=>5,'tipo'=>'revision','estado'=>'completado','inicio'=>'2026-01-20','fin_est'=>'2026-01-25','fin_real'=>'2026-01-24','valor'=>4500,'pagado'=>4500,'direccion'=>'Calle 6 de Octubre #456','municipio'=>'Oruro','departamento'=>'Oruro','paneles'=>8,'descripcion'=>'Revisión técnica de sistema existente. Diagnóstico de falla en microinversor e instalación de repuesto.'],
            ['numero'=>'WS-2026-0006','cliente_id'=>4,'ingeniero_id'=>3,'tipo'=>'instalacion_solar','estado'=>'cancelado','inicio'=>'2026-01-05','fin_est'=>'2026-03-05','fin_real'=>null,'valor'=>55000,'pagado'=>0,'direccion'=>'Calle Colón #567','municipio'=>'Tarija','departamento'=>'Tarija','paneles'=>18,'descripcion'=>'Cliente canceló por cambio de presupuesto.','notas'=>'Cancelado el 18 ene 2026.'],
            ['numero'=>'WS-2026-0007','cliente_id'=>5,'ingeniero_id'=>6,'tipo'=>'ampliacion','estado'=>'activo','inicio'=>'2026-03-15','fin_est'=>'2026-04-30','fin_real'=>null,'valor'=>27000,'pagado'=>13500,'direccion'=>'Av. 6 de Marzo #890','municipio'=>'El Alto','departamento'=>'La Paz','paneles'=>9,'descripcion'=>'Ampliación de sistema existente. Adición de 9 paneles y actualización de inversor.'],
            ['numero'=>'WS-2026-0008','cliente_id'=>9,'ingeniero_id'=>1,'tipo'=>'instalacion_solar','estado'=>'suspendido','inicio'=>'2026-02-01','fin_est'=>'2026-04-15','fin_real'=>null,'valor'=>40000,'pagado'=>10000,'direccion'=>'Av. 18 de Noviembre #234','municipio'=>'Trinidad','departamento'=>'Beni','paneles'=>12,'descripcion'=>'Sistema solar 5.5 kW. Suspendido por obra civil en la vivienda.','notas'=>'Reanudar cuando terminen obras. Estimado mayo 2026.'],
        ];

        foreach ($contratos as $data) {
            $contrato = Contrato::create($data);
            Historial::create([
                'tipo'        => 'contrato_creado',
                'descripcion' => "Contrato {$contrato->numero} creado.",
                'contrato_id' => $contrato->id,
                'cliente_id'  => $contrato->cliente_id,
            ]);
        }

        // Items para contrato 1
        $items = [
            [1, 1, 'Panel solar monocristalino 400W', 'PAN-400M', 14, 690],
            [1, 2, 'Inversor híbrido 5 kW', 'INV-5K', 1, 4900],
            [1, 4, 'Estructura aluminio para cubierta', 'EST-ALU', 4, 280],
            [1, 6, 'Instalación básica', 'INST-BASICA', 2, 1230],
        ];
        foreach ($items as [$cid, $pid, $nom, $cod, $qty, $price]) {
            ContratoItem::create([
                'contrato_id' => $cid, 'producto_id' => $pid,
                'nombre' => $nom, 'codigo' => $cod,
                'cantidad' => $qty, 'precio_unit' => $price, 'subtotal' => $qty * $price,
            ]);
        }
    }
}
