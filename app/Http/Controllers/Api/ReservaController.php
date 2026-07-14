<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Parking;
use App\Models\Plaza;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReservaController extends Controller
{
    // listado de reservas
    public function index()
    {
        // \Log::info('cargando mis reservas para user:', ['id' => auth()->id()]);
        return Reserva::with(['parking', 'plaza'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
    }

    // crear reserva
    public function store(Request $request)
    {
        $validated = $request->validate([
            'idParkingReserva' => 'required|exists:parkings,idParking',
            'idPlazaReserva'   => 'required|exists:plazas,idPlaza',
            'fechaInicio'      => 'required|date|after:now',
            'fechaFin'         => 'required|date|after:fechaInicio',
            'matricula'        => 'required|string|max:10',
            'tipoVehiculo'     => 'required|in:coche,moto,furgoneta',
        ]);

        $inicio = Carbon::parse($validated['fechaInicio']);
        $fin = Carbon::parse($validated['fechaFin']);

        // \Log::debug('intentando guardar reserva', ['inicio' => $inicio, 'fin' => $fin, 'plaza' => $validated['idPlazaReserva']]);

        // comprobar que la plaza esta libre
        $overlap = Reserva::where('idPlazaReserva', $validated['idPlazaReserva'])
            ->where('estado', '!=', 'cancelada')
            ->where('fechaInicio', '<', $fin)
            ->where('fechaFin', '>', $inicio)
            ->exists();

        if ($overlap) {
            // \Log::warning('choque de horas al intentar reservar la plaza');
            return response()->json(['message' => 'La plaza ya está reservada para el horario seleccionado.'], 422);
        }

        $reserva = new Reserva($validated);
        $reserva->user_id = auth()->id();
        $reserva->estado = 'en curso';
        $reserva->precioEstimado = $reserva->calcularPrecioEstimado();
        $reserva->save();

        // \Log::info('reserva creada de locos', ['id' => $reserva->idReserva]);

        return response()->json($reserva, 201);
    }

    // ver reserva
    public function show($id)
    {
        // \Log::info('consultando reserva', ['id' => $id]);
        $reserva = Reserva::with(['parking', 'plaza'])->findOrFail($id);
        
        if ($reserva->user_id !== auth()->id() && !auth()->user()->isAdmin) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return $reserva;
    }

    // cancelar reserva
    public function cancel($id)
    {
        // \Log::info('cancelando la reserva', ['id' => $id]);
        $reserva = Reserva::findOrFail($id);

        if ($reserva->user_id !== auth()->id() && !auth()->user()->isAdmin) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $reserva->cancelar();

        return response()->json(['message' => 'Reserva cancelada correctamente', 'reserva' => $reserva]);
    }

    // buscar plazas libres
    public function getPlazasDisponibles(Request $request, $idParking)
    {
        // \Log::info('pidiendo plazas disponibles', ['parking' => $idParking, 'req' => $request->all()]);
        $request->validate([
            'fechaInicio' => 'required|date',
            'fechaFin' => 'required|date|after:fechaInicio',
            'ignore_reserva_id' => 'nullable|integer'
        ]);

        $inicio = Carbon::parse($request->fechaInicio);
        $fin    = Carbon::parse($request->fechaFin);
        $ignoreReservaId = $request->input('ignore_reserva_id');
        
        // validar fechas
        if ($inicio->isPast()) {
            return response()->json(['message' => 'La fecha de inicio no puede ser en el pasado.'], 422);
        }
        if ($fin->lte($inicio)) {
            return response()->json(['message' => 'La fecha de fin debe ser posterior a la de inicio.'], 422);
        }

        // cerrar reservas caducadas primero
        \App\Models\Reserva::completarExpiradas();

        $plazasDisponibles = Plaza::whereHas('planta', function ($q) use ($idParking) {
            $q->where('idParkingPlanta', $idParking);
        })
        ->whereIn('estadoPlaza', ['libre', 'reservada'])
        ->whereDoesntHave('reservas', function ($q) use ($inicio, $fin, $ignoreReservaId) {
            $q->where('estado', '!=', 'cancelada')
              ->when($ignoreReservaId, function ($query, $ignoreReservaId) {
                  return $query->where('idReserva', '!=', $ignoreReservaId);
              })
              ->where('fechaInicio', '<', $fin)
              ->where('fechaFin', '>', $inicio);
        })
        ->get(['idPlaza', 'numeroPlaza', 'estadoPlaza']);

        return response()->json($plazasDisponibles);
    }

    // calcular precio final
    public function calcularPrecio(Request $request, $idParking)
    {
        // \Log::info('calculando pasta', ['parking' => $idParking, 'req' => $request->all()]);
        $request->validate([
            'fechaInicio' => 'required|date',
            'fechaFin' => 'required|date|after:fechaInicio',
            'tipoVehiculo' => 'required|in:coche,moto,furgoneta',
        ]);

        $parking = Parking::with('tarifas')->findOrFail($idParking);
        $tarifa = $parking->tarifas->where('tipoVehiculo', $request->tipoVehiculo)->first();
        
        if (!$tarifa) {
            return response()->json(['precio' => 'Gratuito']);
        }

        $inicio = Carbon::parse($request->fechaInicio);
        $fin = Carbon::parse($request->fechaFin);
        
        // minimo 1 hora
        $minutos = max(60, $inicio->diffInMinutes($fin));
        $precio = ($minutos / 60) * $tarifa->precio;

        return response()->json(['precio' => number_format($precio, 2, '.', '')]);
    }
}
