<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MascotaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Página principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard general (redirige según rol)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->rol === 'adoptante') {
        return redirect('/adoptante');
    }

    if ($user->rol === 'rescatista') {
        return redirect('/rescatista');
    }

    if ($user->rol === 'admin') {
        return redirect('/admin');
    }

})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard Adoptante
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/adoptante', function () {
    return view('adoptante.dashboard');
})->name('adoptante.dashboard');

});

/*
|--------------------------------------------------------------------------
| Dashboard Rescatista
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/rescatista', function () {
    return view('rescatista.dashboard');
})->name('rescatista.dashboard');

});

/*
|--------------------------------------------------------------------------
| Dashboard Admin
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

});

/*
|--------------------------------------------------------------------------
| Perfil
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware('auth')->group(function () {

    Route::get('/mascotas/create', [MascotaController::class, 'create'])
        ->name('mascotas.create');

     Route::post('/mascotas', [MascotaController::class, 'store'])
        ->name('mascotas.store');

        Route::get('/mascotas', [MascotaController::class, 'index'])
        ->name('mascotas.index');

        Route::get('/mascotas/{id}', [MascotaController::class, 'show'])
    ->name('mascotas.show');

    


    Route::post(
    '/mascotas/{id}/solicitar',
    [MascotaController::class, 'solicitarAdopcion']
)->name('mascotas.solicitar');

Route::get(
    '/rescatista/solicitudes',
    [MascotaController::class, 'solicitudesRecibidas']
)->name('rescatista.solicitudes');

Route::get(
    '/adoptante/perfil/{id}',
    [MascotaController::class, 'verPerfilAdoptante']
)->name('adoptante.perfil');

Route::post(
    '/solicitudes/{id}/aprobar',
    [MascotaController::class, 'aprobarSolicitud']
)->name('solicitudes.aprobar');

Route::post(
    '/solicitudes/{id}/rechazar',
    [MascotaController::class, 'rechazarSolicitud']
)->name('solicitudes.rechazar');

Route::get(
    '/rescatista/publicaciones',
    [MascotaController::class, 'misPublicaciones']
)->name('rescatista.publicaciones');

Route::get(
    '/mascotas/{id}/edit',
    [MascotaController::class, 'edit']
)->name('mascotas.edit');

Route::put(
    '/mascotas/{id}',
    [MascotaController::class, 'update']
)->name('mascotas.update');

Route::delete(
    '/mascotas/{id}',
    [MascotaController::class, 'destroy']
)->name('mascotas.destroy');

Route::get(
    '/adoptante/solicitudes',
    [MascotaController::class, 'misSolicitudes']
)->name('adoptante.solicitudes');

Route::get(
    '/solicitudes/{id}/edit',
    [MascotaController::class, 'editarSolicitud']
)->name('solicitudes.edit');

Route::put(
    '/solicitudes/{id}',
    [MascotaController::class, 'actualizarSolicitud']
)->name('solicitudes.update');

Route::delete(
    '/solicitudes/{id}',
    [MascotaController::class, 'cancelarSolicitud']
)->name('solicitudes.destroy');

});

require __DIR__.'/auth.php';