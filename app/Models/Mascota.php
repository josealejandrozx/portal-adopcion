<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $table = 'mascotas';

    protected $primaryKey = 'id_mascota';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_ubicacion',
        'nombre',
        'especie',
        'raza',
        'sexo',
        'edad',
        'unidad_edad',
        'tamano',
        'descripcion',
        'estado_salud',
        'estado_adopcion'
    ];

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'id_usuario'
        );
    }

    public function ubicacion()
    {
        return $this->belongsTo(
            Ubicacion::class,
            'id_ubicacion'
        );
    }

    public function imagenes()
    {
        return $this->hasMany(
            ImagenMascota::class,
            'id_mascota'
        );
    }

    public function solicitudes()
    {
        return $this->hasMany(
            SolicitudAdopcion::class,
            'id_mascota'
        );
    }
}