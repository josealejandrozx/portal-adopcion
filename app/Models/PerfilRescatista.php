<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilRescatista extends Model
{
    protected $table = 'perfil_rescatista';

    protected $primaryKey = 'id_perfil';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'tipo_rescatista',
        'descripcion',
        'ciudad',
        'estado_verificacion'
    ];

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'id_usuario'
        );
    }
}