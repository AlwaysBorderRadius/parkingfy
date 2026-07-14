<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';
    protected $primaryKey = 'idReserva';

    protected $fillable = [
        'user_id',
        'idParkingReserva',
        'idPlazaReserva',
        'fechaInicio',
        'fechaFin',
        'estado',
        'matricula',
        'tipoVehiculo',
        'precioEstimado',
    ];

    protected $casts = [
        'fechaInicio' => 'datetime',
        'fechaFin' => 'datetime',
        'precioEstimado' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parking()
    {
        return $this->belongsTo(Parking::class, 'idParkingReserva', 'idParking');
    }

    public function plaza()
    {
        return $this->belongsTo(Plaza::class, 'idPlazaReserva', 'idPlaza');
    }

    // utilidades
    public function confirmar()
    {
        $this->update(['estado' => 'en curso']);
    }

    public function cancelar()
    {
        $this->update(['estado' => 'cancelada']);
    }

    // cierra las reservas caducadas
    public static function completarExpiradas(): void
    {
        $expiradas = static::whereIn('estado', ['pendiente', 'en curso'])
            ->where('fechaFin', '<', now())
            ->get();

        foreach ($expiradas as $reserva) {
            $reserva->update(['estado' => 'completada']);
        }
    }

    protected static function booted()
    {
        // reservar plaza al crear
        static::created(function ($reserva) {
            if ($reserva->plaza) {
                $reserva->plaza->update(['estadoPlaza' => 'reservada']);
            }
        });

        // liberar plaza al cancelar/completar
        static::updated(function ($reserva) {
            if (in_array($reserva->estado, ['cancelada', 'completada']) && $reserva->plaza) {
                // mira si hay mas reservas para esta plaza
                $hasActive = static::where('idPlazaReserva', $reserva->idPlazaReserva)
                    ->whereIn('estado', ['pendiente', 'en curso'])
                    ->exists();
                
                if (!$hasActive && $reserva->plaza->estadoPlaza === 'reservada') {
                    $reserva->plaza->update(['estadoPlaza' => 'libre']);
                }
            }
        });
    }

    public function calcularPrecioEstimado()
    {
        if (!$this->fechaInicio || !$this->fechaFin || !$this->idParkingReserva) return null;
        
        $parking = Parking::with('tarifas')->find($this->idParkingReserva);
        if (!$parking) return null;

        $tarifa = $parking->tarifas->where('tipoVehiculo', $this->tipoVehiculo)->first();
        if (!$tarifa) return null;

        $minutos = max(60, $this->fechaInicio->diffInMinutes($this->fechaFin));
        return round(($minutos / 60) * $tarifa->precio, 2);
    }
}
