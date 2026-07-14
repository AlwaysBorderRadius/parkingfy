<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reserva;
use App\Models\Parking;
use App\Models\Plaza;
use App\Models\User;
use App\Models\Tarifa;
use Carbon\Carbon;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        $tiposVehiculo = ['coche', 'moto', 'furgoneta'];

        // Letras válidas para la matrícula
        $letrasValidas = str_split('BCDEFGHJKLMPRSTUVWXYZ');

        // Usuario "Sistema" para datos de prueba
        $sistema = User::where('name', 'Sistema')->first() ?? User::first();
        if (!$sistema) return;

        //Genera una matrícula aleatoria
        $generarMatricula = function () use ($letrasValidas): string {
            $nums   = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            $letras = $letrasValidas[array_rand($letrasValidas)]
                    . $letrasValidas[array_rand($letrasValidas)]
                    . $letrasValidas[array_rand($letrasValidas)];
            return $nums . $letras;
        };

        // Fecha de inicio: la hora en punto más reciente (en hora local de España)
        $fechaBase = Carbon::now('Europe/Madrid')->setMinutes(0)->setSeconds(0);

        Parking::all()->each(function ($parking) use ($sistema, $tiposVehiculo, $generarMatricula, $fechaBase) {
            // Coger las 5 primeras plazas libres de este parking
            $plazas = Plaza::whereHas('planta', function ($q) use ($parking) {
                $q->where('idParkingPlanta', $parking->idParking);
            })->where('estadoPlaza', 'libre')->take(5)->get();

            foreach ($plazas as $plaza) {
                $tipoVehiculo = $tiposVehiculo[array_rand($tiposVehiculo)];

                // Precio según tarifa real del parking
                $tarifa = Tarifa::where('idParkingTarifa', $parking->idParking)
                    ->where('tipoVehiculo', $tipoVehiculo)
                    ->first();

                // Duración aleatoria: entre 2 y 8 horas
                $horas = rand(2, 8);
                $fechaInicio = $fechaBase->copy();
                $fechaFin    = $fechaBase->copy()->addHours($horas);

                // Precio basado en tarifa real × horas
                $precioEstimado = $tarifa
                    ? round((float) $tarifa->precio * $horas, 2)
                    : null;

                Reserva::create([
                    'user_id'          => $sistema->id,
                    'idParkingReserva' => $parking->idParking,
                    'idPlazaReserva'   => $plaza->idPlaza,
                    'fechaInicio'      => $fechaInicio,
                    'fechaFin'         => $fechaFin,
                    'estado'           => 'en curso',
                    'matricula'        => $generarMatricula(),
                    'tipoVehiculo'     => $tipoVehiculo,
                    'precioEstimado'   => $precioEstimado,
                ]);
            }
        });
    }
}
