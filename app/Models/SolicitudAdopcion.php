<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudAdopcion extends Model
{
    protected $table = 'solicitudes_adopcion';

    protected $primaryKey = 'id_solicitud';

    public $timestamps = false;

    protected $fillable = [
        'id_mascota',
        'id_adoptante',
        'mensaje',
        'estado'
    ];

    public function mascota()
    {
        return $this->belongsTo(
            Mascota::class,
            'id_mascota'
        );
    }

    public function adoptante()
    {
        return $this->belongsTo(
            User::class,
            'id_adoptante'
        );
    }
}