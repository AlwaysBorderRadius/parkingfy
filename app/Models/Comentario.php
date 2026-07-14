<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    use HasFactory;

    protected $table = 'comentarios';
    protected $primaryKey = 'idComentario';

    public function getRouteKeyName()
    {
        return 'idComentario';
    }

    protected $fillable = [
        'user_id',
        'idParkingComentario',
        'contenido',
        'puntuacion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parking()
    {
        return $this->belongsTo(Parking::class, 'idParkingComentario', 'idParking');
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'comentarios_likes', 'idComentario', 'user_id')->withTimestamps();
    }
}
