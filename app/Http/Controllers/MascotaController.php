<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use App\Models\User;
use App\Models\Mascota;
use App\Models\ImagenMascota;
use Illuminate\Http\Request;
use App\Models\SolicitudAdopcion;

class MascotaController extends Controller
{
    public function create()
    {
        if (auth()->user()->rol !== 'rescatista') {
            abort(403);
        }

        return view('mascotas.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->rol !== 'rescatista') {
            abort(403);
        }

        $request->validate([
            'nombre' => 'required|max:100',
            'especie' => 'required',
            'raza' => 'required|max:100',
            'sexo' => 'required',
            'edad' => 'required|integer|min:0',
            'unidad_edad' => 'required',
            'tamano' => 'required',
            'descripcion' => 'required',

            'departamento' => 'required|max:100',
            'ciudad' => 'required|max:100',
            'barrio' => 'required|max:100',
            'direccion' => 'required|max:255',

            'estado_salud' => 'nullable|max:255',
            'imagenes.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $ubicacion = Ubicacion::create([
            'departamento' => $request->departamento,
            'ciudad' => $request->ciudad,
            'barrio' => $request->barrio,
            'direccion' => $request->direccion
        ]);

        $mascota = Mascota::create([
    'id_usuario' => auth()->user()->id_usuario,
    'id_ubicacion' => $ubicacion->id_ubicacion,

    'nombre' => $request->nombre,
    'especie' => $request->especie,
    'raza' => $request->raza,
    'sexo' => $request->sexo,
    'edad' => $request->edad,
    'unidad_edad' => $request->unidad_edad,
    'tamano' => $request->tamano,
    'descripcion' => $request->descripcion,
    'estado_salud' => $request->estado_salud,

    'estado_adopcion' => 'disponible'
]);

        if ($request->hasFile('imagenes')) {

            foreach ($request->file('imagenes') as $imagen) {

                $ruta = $imagen->store(
                    'mascotas',
                    'public'
                );

                ImagenMascota::create([
                    'id_mascota' => $mascota->id_mascota,
                    'ruta_imagen' => $ruta
                ]);
            }
        }

        return redirect('/rescatista')
            ->with('success', 'Mascota publicada correctamente');
    }
    public function index(Request $request)
{
    $query = Mascota::with([
        'ubicacion',
        'imagenes'
    ])
    ->where(
        'estado_adopcion',
        'disponible'
    );

    if ($request->filled('especie')) {

        $query->where(
            'especie',
            $request->especie
        );

    }

    if ($request->filled('sexo')) {

        $query->where(
            'sexo',
            $request->sexo
        );

    }

    if ($request->filled('tamano')) {

        $query->where(
            'tamano',
            $request->tamano
        );

    }

    if ($request->filled('ciudad')) {

        $query->whereHas(
            'ubicacion',
            function ($q) use ($request) {

                $q->where(
                    'ciudad',
                    'LIKE',
                    '%' . $request->ciudad . '%'
                );

            }
        );

    }

    $mascotas = $query->get();

    return view(
        'mascotas.index',
        compact('mascotas')
    );
}
public function show($id)
{
    $mascota = Mascota::with([
        'imagenes',
        'ubicacion',
        'usuario'
    ])->findOrFail($id);

    return view(
        'mascotas.show',
        compact('mascota')
    );
}
public function solicitarAdopcion(Request $request, $id)
{

    if (auth()->user()->rol !== 'adoptante') {
        abort(403);
    }

    $request->validate([
        'mensaje' => 'required|max:1000'
    ]);

    SolicitudAdopcion::create([
        'id_mascota' => $id,
        'id_adoptante' => auth()->user()->id_usuario,
        'mensaje' => $request->mensaje,
        'estado' => 'pendiente'
    ]);

    return redirect()
        ->back()
        ->with(
            'success',
            'Solicitud enviada correctamente'
        );
}
public function solicitudesRecibidas()
{
    $solicitudes = SolicitudAdopcion::with([
        'mascota',
        'adoptante'
    ])->get();

    return view(
        'rescatista.solicitudes',
        compact('solicitudes')
    );
}

public function verPerfilAdoptante($id)
{
    $adoptante = User::findOrFail($id);

    return view(
        'rescatista.perfil-adoptante',
        compact('adoptante')
    );
}

public function aprobarSolicitud($id)
{
    $solicitud = SolicitudAdopcion::findOrFail($id);

    $solicitud->update([
        'estado' => 'aprobada'
    ]);

    Mascota::where(
        'id_mascota',
        $solicitud->id_mascota
    )->update([
        'estado_adopcion' => 'adoptada'
    ]);

    SolicitudAdopcion::where(
        'id_mascota',
        $solicitud->id_mascota
    )
    ->where(
        'id_solicitud',
        '!=',
        $solicitud->id_solicitud
    )
    ->update([
        'estado' => 'rechazada'
    ]);

    return redirect()
        ->back()
        ->with(
            'success',
            'Solicitud aprobada correctamente'
        );
}

public function rechazarSolicitud($id)
{
    $solicitud = SolicitudAdopcion::findOrFail($id);

    $solicitud->update([
        'estado' => 'rechazada'
    ]);

    return redirect()
        ->back()
        ->with(
            'success',
            'Solicitud rechazada correctamente'
        );
}

public function misPublicaciones()
{
    $mascotas = Mascota::with([
        'imagenes',
        'ubicacion'
    ])
    ->where(
        'id_usuario',
        auth()->user()->id_usuario
    )
    ->get();

    return view(
        'rescatista.publicaciones',
        compact('mascotas')
    );
}
public function edit($id)
{
    $mascota = Mascota::with('ubicacion')
        ->findOrFail($id);

    if ($mascota->id_usuario != auth()->user()->id_usuario) {
        abort(403);
    }

    return view(
        'rescatista.editar-mascota',
        compact('mascota')
    );
}

public function update(Request $request, $id)
{
    $mascota = Mascota::with('ubicacion')
        ->findOrFail($id);

    if ($mascota->id_usuario != auth()->user()->id_usuario) {
        abort(403);
    }

    $request->validate([
        'nombre' => 'required|max:100',
        'especie' => 'required',
        'raza' => 'required|max:100',
        'sexo' => 'required',
        'edad' => 'required|integer|min:0',
        'unidad_edad' => 'required',
        'tamano' => 'required',
        'descripcion' => 'required',
        'departamento' => 'required',
        'ciudad' => 'required',
        'barrio' => 'required',
        'direccion' => 'required'
    ]);

    $mascota->update([

        'nombre' => $request->nombre,
        'especie' => $request->especie,
        'raza' => $request->raza,
        'sexo' => $request->sexo,
        'edad' => $request->edad,
        'unidad_edad' => $request->unidad_edad,
        'tamano' => $request->tamano,
        'descripcion' => $request->descripcion,
        'estado_salud' => $request->estado_salud,
        'direccion' => $request->direccion

    ]);

    $mascota->ubicacion->update([

        'departamento' => $request->departamento,
        'ciudad' => $request->ciudad,
        'barrio' => $request->barrio,
        'direccion' => $request->direccion

    ]);

    if ($request->hasFile('imagenes')) {

        foreach ($request->file('imagenes') as $imagen) {

            $ruta = $imagen->store(
                'mascotas',
                'public'
            );

            ImagenMascota::create([
                'id_mascota' => $mascota->id_mascota,
                'ruta_imagen' => $ruta
            ]);
        }
    }

    return redirect()
        ->route('rescatista.publicaciones')
        ->with(
            'success',
            'Mascota actualizada correctamente'
        );
}

public function destroy($id)
{
    $mascota = Mascota::findOrFail($id);

    if ($mascota->id_usuario != auth()->user()->id_usuario) {
        abort(403);
    }

    ImagenMascota::where(
        'id_mascota',
        $mascota->id_mascota
    )->delete();

    SolicitudAdopcion::where(
        'id_mascota',
        $mascota->id_mascota
    )->delete();

    $mascota->delete();

    return redirect()
        ->route('rescatista.publicaciones')
        ->with(
            'success',
            'Mascota eliminada correctamente'
        );
}

public function misSolicitudes()
{
    $solicitudes = SolicitudAdopcion::with('mascota')
        ->where(
            'id_adoptante',
            auth()->user()->id_usuario
        )
        ->get();

    return view(
        'adoptante.solicitudes',
        compact('solicitudes')
    );
}

public function editarSolicitud($id)
{
    $solicitud = SolicitudAdopcion::findOrFail($id);

    if (
        $solicitud->id_adoptante
        != auth()->user()->id_usuario
    ) {
        abort(403);
    }

    return view(
        'adoptante.editar-solicitud',
        compact('solicitud')
    );
}

public function actualizarSolicitud(Request $request, $id)
{
    $solicitud = SolicitudAdopcion::findOrFail($id);

    if (
        $solicitud->id_adoptante
        != auth()->user()->id_usuario
    ) {
        abort(403);
    }

    if ($solicitud->estado != 'pendiente') {
        abort(403);
    }

    $solicitud->update([
        'mensaje' => $request->mensaje
    ]);

    return redirect()
        ->route('adoptante.solicitudes')
        ->with(
            'success',
            'Solicitud actualizada'
        );
}

public function cancelarSolicitud($id)
{
    $solicitud = SolicitudAdopcion::findOrFail($id);

    if (
        $solicitud->id_adoptante
        != auth()->user()->id_usuario
    ) {
        abort(403);
    }

    $solicitud->delete();

    return redirect()
        ->route('adoptante.solicitudes')
        ->with(
            'success',
            'Solicitud cancelada'
        );
}


}