<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comentario;
use App\Models\Parking;
use App\Models\User;

class ComentarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parkings = Parking::all();
        $users = User::all();

        if ($parkings->isEmpty() || $users->isEmpty()) {
            return;
        }

        // Crear 5 comentarios para cada parking
        foreach ($parkings as $parking) {
            $numComentarios = 5;
            
            for ($i = 0; $i < $numComentarios; $i++) {
                
                $comentario = Comentario::create([
                    'user_id' => User::where('name', 'Sistema')->first()->id,
                    'idParkingComentario' => $parking->idParking,
                    'contenido' => 'Este es un comentario automático de prueba ' . ($i + 1) . ' para el parking ' . $parking->nombreParking . '.',
                    'puntuacion' => rand(1, 5), // Puntuaciones aleatorias entre 1 y 5
                ]);

                // Dar likes aleatorios
                $numLikes = $users->where('name', '=', 'Sistema')->count();
                if ($numLikes > 0) {
                    $likers = $users->where('name', '=', 'Sistema')->pluck('id');
                    $comentario->likes()->attach($likers);
                }
            }
        }
    }
}
