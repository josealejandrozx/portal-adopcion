<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImagenMascota extends Model
{
    protected $table = 'imagenes_mascota';

    protected $primaryKey = 'id_imagen';

    public $timestamps = false;

    protected $fillable = [
        'id_mascota',
        'ruta_imagen'
    ];

    public function mascota()
    {
        return $this->belongsTo(
            Mascota::class,
            'id_mascota'
        );
    }
}