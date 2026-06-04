<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'direccion',
        'password',
        'rol',
        'estado'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // RELACIONES

    public function mascotas()
    {
        return $this->hasMany(Mascota::class, 'id_usuario');
    }

    public function perfilRescatista()
    {
        return $this->hasOne(
            PerfilRescatista::class,
            'id_usuario'
        );
    }

    public function solicitudes()
    {
        return $this->hasMany(
            SolicitudAdopcion::class,
            'id_adoptante'
        );
    }
}