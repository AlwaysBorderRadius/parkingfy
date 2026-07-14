<?php

namespace App\Http\Controllers;


use App\Models\Reserva;
use App\Models\Parking;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        // Actualizar reservas expiradas antes de mostrar el listado
        Reserva::completarExpiradas();

        $query = Reserva::with(['user', 'parking', 'plaza']);

        // Filtros
        if ($request->filled('parking')) {
            $query->where('idParkingReserva', $request->parking);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('matricula', 'like', "%$search%")
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                  });
            });
        }

        $reservas = $query->latest()->paginate(15);
        $parkings = Parking::all();

        return view('reservas.index', compact('reservas', 'parkings'));
    }

    public function userIndex()
    {
        $parkings = Parking::select('idParking', 'nombreParking', 'direccionParking', 'ciudadParking')
            ->withCount(['plantas as plazas_libres' => function ($q) {
                $q->select(\Illuminate\Support\Facades\DB::raw('COUNT(plazas.idPlaza)'))
                  ->join('plazas', 'plantas.idPlanta', '=', 'plazas.idPlantaPlaza')
                  ->where('plazas.estadoPlaza', 'libre');
            }])
            ->get()
            ->map(fn($p) => [
                'idParking'        => $p->idParking,
                'nombreParking'    => $p->nombreParking,
                'direccionParking' => $p->direccionParking,
                'ciudadParking'    => $p->ciudadParking,
                'plazasDisponibles' => $p->plazas_libres,
            ]);

        return view('reservas.publico.index', compact('parkings'));
    }

    public function create()
    {
        $parkings = Parking::all();
        $users = \App\Models\User::all();
        return view('reservas.create', compact('parkings', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'idParkingReserva' => 'required|exists:parkings,idParking',
            'idPlazaReserva' => 'required|exists:plazas,idPlaza',
            'fechaInicio' => 'required|date',
            'fechaFin' => 'required|date|after:fechaInicio',
            'matricula' => 'required|string|max:10',
            'tipoVehiculo' => 'required|in:coche,moto,furgoneta',
            'estado' => 'required|in:pendiente,en curso,cancelada,completada',
        ]);

        $reserva = new Reserva($validated);
        $reserva->precioEstimado = $reserva->calcularPrecioEstimado();
        $reserva->save();

        return redirect()->route('reservas.admin.index')->with('success', 'Reserva creada correctamente.');
    }

    public function show(Reserva $reserva)
    {
        $reserva->load(['user', 'parking', 'plaza']);
        return view('reservas.show', compact('reserva'));
    }

    public function edit(Reserva $reserva)
    {
        $parkings = Parking::all();
        $users = \App\Models\User::all();
        return view('reservas.edit', compact('reserva', 'parkings', 'users'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'idParkingReserva' => 'required|exists:parkings,idParking',
            'idPlazaReserva' => 'required|exists:plazas,idPlaza',
            'fechaInicio' => 'required|date',
            'fechaFin' => 'required|date|after:fechaInicio',
            'matricula' => 'required|string|max:10',
            'tipoVehiculo' => 'required|in:coche,moto,furgoneta',
            'estado' => 'required|in:pendiente,en curso,cancelada,completada',
        ]);

        $reserva->fill($validated);
        $reserva->precioEstimado = $reserva->calcularPrecioEstimado();
        $reserva->save();

        return redirect()->route('reservas.admin.index')->with('success', 'Reserva actualizada correctamente.');
    }

    public function updateStatus(Request $request, Reserva $reserva)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,en curso,cancelada,completada'
        ]);

        $reserva->update(['estado' => $request->estado]);

        return back()->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->delete();
        return back()->with('success', 'Reserva eliminada.');
    }
}
