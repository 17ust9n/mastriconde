<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopCartController;
use App\Models\User;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'home'])
    ->name('home');

Route::get('quienes-somos', [\App\Http\Controllers\HomeController::class, 'about'])
    ->name('about');

Route::get('noticias/listado', [\App\Http\Controllers\NewsController::class, 'index'])
    ->name('news.index');

Route::get('noticias/{id}', [\App\Http\Controllers\NewsController::class, 'view'])
    ->name('news.view')
    ->whereNumber('id');

Route::get('noticias/publicar', [\App\Http\Controllers\NewsController::class, 'create'])
    ->name('news.create')
    ->middleware('auth');

Route::post('noticias/publicar', [\App\Http\Controllers\NewsController::class, 'store'])
    ->name('news.store')
    ->middleware('auth');

Route::get('noticias/{id}/eliminar', [\App\Http\Controllers\NewsController::class, 'delete'])
    ->name('news.delete')
    ->whereNumber('id')
    ->middleware('auth');

Route::delete('noticias/{id}/eliminar', [\App\Http\Controllers\NewsController::class, 'destroy'])
    ->name('news.destroy')
    ->whereNumber('id')
    ->middleware('auth');

Route::get('noticias/editar/{id}', [\App\Http\Controllers\NewsController::class, 'edit'])
    ->name('news.edit')
    ->whereNumber('id')
    ->middleware('auth');

Route::put('noticias/editar/{id}', [\App\Http\Controllers\NewsController::class, 'update'])
    ->name('news.update')
    ->whereNumber('id')
    ->middleware('auth');




Route::get('productos/listado', [\App\Http\Controllers\ShoesController::class, 'index'])
    ->name('shoes.index');

Route::get('productos/{id}', [\App\Http\Controllers\ShoesController::class, 'view'])
    ->name('shoes.view')
    ->whereNumber('id');

Route::get('productos/publicar', [\App\Http\Controllers\ShoesController::class, 'create'])
    ->name('shoes.create')
    ->middleware('auth');

Route::post('productos/publicar', [\App\Http\Controllers\ShoesController::class, 'store'])
    ->name('shoes.store')
    ->middleware('auth');

Route::get('productos/{id}/eliminar', [\App\Http\Controllers\ShoesController::class, 'delete'])
    ->name('shoes.delete')
    ->whereNumber('id')
    ->middleware('auth');

Route::delete('productos/{id}/eliminar', [\App\Http\Controllers\ShoesController::class,'destroy'])
    ->name('shoes.destroy')
    ->whereNumber('id')
    ->middleware('auth');

Route::get('productos/editar/{id}', [\App\Http\Controllers\ShoesController::class, 'edit'])
    ->name('shoes.edit')
    ->whereNumber('id')
    ->middleware('auth');

Route::put('productos/editar/{id}', [\App\Http\Controllers\ShoesController::class, 'update'])
    ->name('shoes.update')
    ->whereNumber('id')
    ->middleware('auth');





Route::get('usuarios/listado', [\App\Http\Controllers\UserProfilesController::class, 'index'])
    ->name('userprofiles.index');

Route::get('usuarios/{id}', [\App\Http\Controllers\UserProfilesController::class, 'view'])
    ->name('userprofiles.view')
    ->whereNumber('id');

Route::get('usuarios/publicar', [\App\Http\Controllers\UserProfilesController::class, 'create'])
    ->name('userprofiles.create')
    ->middleware('auth');

Route::post('usuarios/publicar', [\App\Http\Controllers\UserProfilesController::class,'store'])
    ->name('userprofiles.store')
    ->middleware('auth');

Route::get('usuarios/{id}/eliminar', [\App\Http\Controllers\UserProfilesController:: class,'delete'])
    ->name('userprofiles.delete')
    ->whereNumber('id')
    ->middleware('auth');

Route::delete('usuarios/{id}/eliminar', [\App\Http\Controllers\UserProfilesController ::class,'destroy'])
    ->name('userprofiles.destroy')
    ->whereNumber('id')
    ->middleware('auth');

Route::get('usuarios/editar/{id}', [\App\Http\Controllers\UserProfilesController ::class, 'edit'])
    ->name('userprofiles.edit')
    ->whereNumber('id')
    ->middleware('auth');

Route::put('usuarios/editar/{id}', [\App\Http\Controllers\UserProfilesController ::class, 'update'])
    ->name('userprofiles.update')
    ->whereNumber('id')
    ->middleware('auth');





Route::get('/shopcart', [ShopCartController::class, 'index'])
->name('shopcart.index');

Route::post('/shopcart/agregar/{id}', [ShopCartController::class, 'agregar'])
->name('shopcart.agregar');

Route::post('/shopcart/quitar/{id}', [ShopCartController::class, 'quitar'])
->name('shopcart.quitar');

Route::post('/shopcart/vaciar', [ShopCartController::class, 'vaciar'])
->name('shopcart.vaciar');

Route::post('/shopcart/aumentar/{id}', [ShopCartController::class, 'aumentarCantidad'])
->name('shopcart.aumentar');

Route::post('/shopcart/disminuir/{id}', [ShopCartController::class, 'disminuirCantidad'])
->name('shopcart.disminuir');





Route::get('iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'login'])
    ->name('auth.login');

Route::post('iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'authenticate'])
    ->name('auth.authenticate');

Route::get('registrarse', [\App\Http\Controllers\AuthController::class, 'showRegister'])
    ->name('auth.register.form');

Route::post('registrarse', [\App\Http\Controllers\AuthController::class, 'register'])
    ->name('auth.register');

Route::post('cerrar-sesion', [\App\Http\Controllers\AuthController::class, 'logout'])
    ->name('auth.logout');

Route::get('/dashboard', [\App\Http\Controllers\AuthController::class, 'showDashboard'])
    ->name('dashboard')
    ->middleware('auth');

Route::get('/user', function () {
    $users = User::all();
    return view('user', compact('users'));
})->name('user');
