<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PerfilRescatista;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
  public function store(Request $request): RedirectResponse
{
    $request->validate([

        'nombre' => [
            'required',
            'string',
            'max:255'
        ],

        'apellido' => [
            'required',
            'string',
            'max:255'
        ],

        'correo' => [
            'required',
            'string',
            'email',
            'max:255',
            'unique:usuarios,correo'
        ],
        'telefono' => [
    'required',
    'string',
    'max:20'
],

'direccion' => [
    'required',
    'string',
    'max:255'
],

        'rol' => [
            'required',
            'in:adoptante,rescatista'
        ],

        'tipo_rescatista' => [
            'nullable',
            'required_if:rol,rescatista',
            'in:independiente,hogar_transito,refugio,fundacion'
        ],

        'descripcion' => [
            'nullable',
            'required_if:rol,rescatista',
            'string'
        ],

        'ciudad' => [
            'nullable',
            'required_if:rol,rescatista',
            'string',
            'max:100'
        ],

        'password' => [
            'required',
            'confirmed',
            Rules\Password::defaults()
        ],
    ]);

    /*
    |--------------------------------------------------------------------------
    | Crear usuario
    |--------------------------------------------------------------------------
    */

   $user = User::create([
    'nombre' => $request->nombre,
    'apellido' => $request->apellido,
    'correo' => $request->correo,
    'telefono' => $request->telefono,
    'direccion' => $request->direccion,
    'password' => Hash::make($request->password),
    'rol' => $request->rol,
]);

    /*
    |--------------------------------------------------------------------------
    | Si es rescatista -> crear perfil
    |--------------------------------------------------------------------------
    */

    if ($request->rol === 'rescatista') {

        PerfilRescatista::create([

            'id_usuario' => $user->id_usuario,

            'tipo_rescatista' =>
                $request->tipo_rescatista,

            'descripcion' =>
                $request->descripcion,

            'ciudad' =>
                $request->ciudad,

            'estado_verificacion' =>
                'pendiente',
        ]);
    }

    event(new Registered($user));

    Auth::login($user);

    return redirect(route(
        'dashboard',
        absolute: false
    ));
}
}