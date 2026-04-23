<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnuncioController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\VersoDelDiaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NoticiaController::class, 'index'])->name('noticias.index');
Route::get('/noticia/{id}', [NoticiaController::class, 'show'])->name('noticias.show');
Route::get('/sobre-nosotros', [NoticiaController::class, 'sobreNosotros'])->name('nosotros');
Route::get('/programacion', [HorarioController::class, 'publicIndex'])->name('programacion');
Route::get('/verso-del-dia', [VersoDelDiaController::class, 'publicIndex'])->name('verso-del-dia');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/authenticate', [AuthController::class, 'login'])->name('admin.authenticate');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::get('/', function() {
        return redirect()->route('admin.noticias.index');
    });

    Route::get('/noticias', [NoticiaController::class, 'admin'])->name('admin.noticias.index');
    Route::get('/noticias/create', [NoticiaController::class, 'create'])->name('admin.noticias.create');
    Route::post('/noticias', [NoticiaController::class, 'store'])->name('admin.noticias.store');
    Route::get('/noticias/{id}/edit', [NoticiaController::class, 'edit'])->name('admin.noticias.edit');
    Route::put('/noticias/{id}', [NoticiaController::class, 'update'])->name('admin.noticias.update');
    Route::delete('/noticias/{id}', [NoticiaController::class, 'destroy'])->name('admin.noticias.destroy');
    Route::post('/noticias/{id}/toggle', [NoticiaController::class, 'togglePublicada'])->name('admin.noticias.toggle');

    Route::get('/anuncios', [AnuncioController::class, 'admin'])->name('admin.anuncios.index');
    Route::get('/anuncios/create', [AnuncioController::class, 'create'])->name('admin.anuncios.create');
    Route::post('/anuncios', [AnuncioController::class, 'store'])->name('admin.anuncios.store');
    Route::get('/anuncios/{id}/edit', [AnuncioController::class, 'edit'])->name('admin.anuncios.edit');
    Route::put('/anuncios/{id}', [AnuncioController::class, 'update'])->name('admin.anuncios.update');
    Route::delete('/anuncios/{id}', [AnuncioController::class, 'destroy'])->name('admin.anuncios.destroy');
    Route::post('/anuncios/{id}/toggle', [AnuncioController::class, 'toggleActivo'])->name('admin.anuncios.toggle');

    Route::get('/configuracion', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/configuracion', [SettingController::class, 'update'])->name('admin.settings.update');

    Route::get('/horarios', [HorarioController::class, 'index'])->name('admin.horarios.index');
    Route::get('/horarios/create', [HorarioController::class, 'create'])->name('admin.horarios.create');
    Route::post('/horarios', [HorarioController::class, 'store'])->name('admin.horarios.store');
    Route::get('/horarios/{id}/edit', [HorarioController::class, 'edit'])->name('admin.horarios.edit');
    Route::put('/horarios/{id}', [HorarioController::class, 'update'])->name('admin.horarios.update');
    Route::delete('/horarios/{id}', [HorarioController::class, 'destroy'])->name('admin.horarios.destroy');
    Route::post('/horarios/{id}/toggle', [HorarioController::class, 'toggle'])->name('admin.horarios.toggle');

    Route::get('/verso-del-dia', [VersoDelDiaController::class, 'index'])->name('admin.verso-del-dia.index');
    Route::get('/verso-del-dia/create', [VersoDelDiaController::class, 'create'])->name('admin.verso-del-dia.create');
    Route::post('/verso-del-dia', [VersoDelDiaController::class, 'store'])->name('admin.verso-del-dia.store');
    Route::get('/verso-del-dia/{id}/edit', [VersoDelDiaController::class, 'edit'])->name('admin.verso-del-dia.edit');
    Route::put('/verso-del-dia/{id}', [VersoDelDiaController::class, 'update'])->name('admin.verso-del-dia.update');
    Route::delete('/verso-del-dia/{id}', [VersoDelDiaController::class, 'destroy'])->name('admin.verso-del-dia.destroy');
    Route::post('/verso-del-dia/{id}/toggle', [VersoDelDiaController::class, 'toggle'])->name('admin.verso-del-dia.toggle');
});
