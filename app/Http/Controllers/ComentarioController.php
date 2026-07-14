<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Parking;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check()) {
            abort(403, 'Acceso denegado');
        }

        $query = Parking::with(['comentarios' => function($q) {
            $q->with(['user', 'likes'])->withCount('likes')->latest();
        }])->whereHas('comentarios');

        // Filtrar por parking si se ha seleccionado uno
        if ($request->filled('parking_id')) {
            $query->where('idParking', $request->parking_id);
        }

        $parkings = $query->get();

        // Paginación personalizable para el cliente (Alpine)
        $perPage = $request->input('per_page', 5);

        $parkingsList = Parking::orderBy('idParking')->get();

        return view('comentarios.index', compact('parkings', 'parkingsList', 'perPage'));
    }

    public function create(Request $request)
    {
        $parkings = Parking::orderBy('nombreParking')->get();
        $selectedParkingId = $request->input('parking_id');
        return view('comentarios.create', compact('parkings', 'selectedParkingId'));
    }

    public function edit(Comentario $comentario)
    {
        $parkings = Parking::orderBy('nombreParking')->get();
        return view('comentarios.edit', compact('comentario', 'parkings'));
    }

    public function update(Request $request, Comentario $comentario)
    {
        // Solo puede editarlo el dueño o un admin
        if (auth()->id() !== $comentario->user_id && !auth()->user()->isAdmin) {
            abort(403, 'No tienes permiso para editar este comentario.');
        }

        $validated = $request->validate([
            'contenido' => 'required|string|max:1000',
            'puntuacion' => 'required|integer|min:1|max:5',
            'idParkingComentario' => 'required|exists:parkings,idParking'
        ]);

        $comentario->update($validated);

        return redirect()->route('comentarios.index')->with('success', 'Comentario actualizado correctamente.');
    }

    public function store(Request $request, Parking $parking)
    {
        $validated = $request->validate([
            'contenido' => 'required|string|max:1000',
            'puntuacion' => 'required|integer|min:1|max:5',
        ]);

        $comentario = new Comentario($validated);
        $comentario->user_id = auth()->id();
        $comentario->idParkingComentario = $parking->idParking;
        $comentario->save();

        return redirect()->route('parkings.show', $parking->idParking)
            ->with('success', 'Comentario publicado correctamente.');
    }

    public function destroy(Comentario $comentario)
    {
        // Check if user is the author or an admin
        if (auth()->id() !== $comentario->user_id && !auth()->user()->isAdmin) {
            abort(403);
        }

        $comentario->delete();

        return back()->with('success', 'Comentario eliminado.');
    }

    public function toggleLike(Request $request, Comentario $comentario)
    {
        $user = auth()->user();
        
        // Toggle the like (attach if not exists, detach if exists)
        $comentario->likes()->toggle($user->id);

        return back();
    }
}
