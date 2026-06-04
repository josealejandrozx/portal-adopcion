<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $table = 'ubicaciones';

    protected $primaryKey = 'id_ubicacion';

    public $timestamps = false;

    protected $fillable = [
        'departamento',
        'ciudad',
        'barrio',
        'direccion'
    ];

    public function mascotas()
    {
        return $this->hasMany(
            Mascota::class,
            'id_ubicacion'
        );
    }
}