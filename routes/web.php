<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\SiteContentController;
use App\Http\Controllers\TutoriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/registro', [RegisterController::class, 'show'])->name('register');
Route::post('/registro', [RegisterController::class, 'store']);

// Textos legales (páginas públicas).
Route::view('/aviso-legal', 'legal.aviso-legal')->name('aviso.legal');
Route::view('/politica-privacidad', 'legal.politica-privacidad')->name('politica.privacidad');
Route::view('/politica-cookies', 'legal.politica-cookies')->name('politica.cookies');

// Recuperación de contraseña (enlace por correo, plantilla 02).
Route::get('/recuperar', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/recuperar', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/restablecer/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/restablecer', [PasswordResetController::class, 'reset'])->name('password.update');

// Curso (requiere sesión iniciada)
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->middleware('admin')->name('admin');
    Route::post('/admin/alumno/{user}/test', [AdminController::class, 'toggleTest'])->middleware('admin')->name('admin.toggle-test');
    Route::post('/admin/alumno/{user}/cert-icomem', [AdminController::class, 'toggleCertIcomem'])->middleware('admin')->name('admin.toggle-cert-icomem');
    Route::post('/admin/alumno/{user}/desregistrar', [AdminController::class, 'desregistrar'])->middleware('admin')->name('admin.desregistrar');
    Route::get('/admin/registrantes/plantilla', [AdminController::class, 'plantillaRegistrantes'])->middleware('admin')->name('admin.registrantes.plantilla');
    Route::post('/admin/registrantes/importar', [AdminController::class, 'importarRegistrantes'])->middleware('admin')->name('admin.registrantes.importar');
    Route::post('/admin/registrantes/agregar', [AdminController::class, 'agregarRegistrante'])->middleware('admin')->name('admin.registrantes.agregar');
    Route::post('/admin/registrantes/editar', [AdminController::class, 'editarRegistrante'])->middleware('admin')->name('admin.registrantes.editar');
    Route::post('/admin/registrantes/eliminar', [AdminController::class, 'eliminarRegistrante'])->middleware('admin')->name('admin.registrantes.eliminar');
    Route::get('/admin/informe', [AdminController::class, 'informe'])->middleware('admin')->name('admin.informe');
    Route::get('/admin/informe-dinamico', [AdminController::class, 'informeDinamico'])->middleware('admin')->name('admin.informe.dinamico');
    Route::get('/admin/encuestas', [AdminController::class, 'encuestas'])->middleware('admin')->name('admin.encuestas');
    Route::get('/admin/preguntas', [AdminController::class, 'preguntas'])->middleware('admin')->name('admin.preguntas');
    // Vista previa de los correos automáticos (para revisión del cliente).
    Route::get('/admin/correos', [AdminController::class, 'correos'])->middleware('admin')->name('admin.correos');
    Route::get('/admin/correos/{plantilla}', [AdminController::class, 'correoPreview'])->middleware('admin')->name('admin.correos.preview');
    Route::get('/admin/contenido/{area?}', [SiteContentController::class, 'edit'])->middleware('admin')->name('admin.contenido');
    Route::post('/admin/contenido', [SiteContentController::class, 'update'])->middleware('admin')->name('admin.contenido.update');
    Route::get('/curso', [CursoController::class, 'index'])->name('curso');
    Route::post('/bienvenida/entrar', [CursoController::class, 'entrarBienvenida'])->name('bienvenida.entrar');
    Route::get('/tutoria', [TutoriaController::class, 'show'])->name('tutoria');
    Route::post('/tutoria', [TutoriaController::class, 'send'])->name('tutoria.send');
    Route::view('/autores', 'autores')->name('autores');
    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil');
    Route::put('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');
    Route::get('/evaluacion', [CursoController::class, 'evaluacion'])->name('evaluacion');
    Route::post('/evaluacion/comenzar', [CursoController::class, 'evaluacionComenzar'])->name('evaluacion.comenzar');
    Route::get('/evaluacion/pregunta', [CursoController::class, 'evaluacionPregunta'])->name('evaluacion.pregunta');
    Route::post('/evaluacion/responder', [CursoController::class, 'evaluacionResponder'])->name('evaluacion.responder');
    Route::get('/evaluacion/resultado', [CursoController::class, 'evaluacionResultado'])->name('evaluacion.resultado');
    Route::get('/diploma', [CursoController::class, 'diploma'])->name('diploma');
    // Diploma adicional UEMS-ICOMEN (solo especialidades acreditadas → 2 diplomas).
    Route::get('/diploma/uems', [CursoController::class, 'diplomaUems'])->name('diploma.uems');
    Route::get('/encuesta', [CursoController::class, 'encuesta'])->name('encuesta');
    Route::post('/encuesta', [CursoController::class, 'encuestaGuardar'])->name('encuesta.guardar');
    Route::post('/curso/{ingreso}/marcar', [CursoController::class, 'marcar'])->name('curso.marcar');
    Route::post('/curso/{ingreso}/avanzar', [CursoController::class, 'avanzar'])->name('curso.avanzar');
    Route::post('/curso/{ingreso}/reiniciar', [CursoController::class, 'reiniciar'])->name('curso.reiniciar');
    Route::get('/curso/{ingreso}/descargar-caso', [CursoController::class, 'descargarCaso'])->name('curso.descargar');
    Route::get('/curso/{ingreso}/resumen-caso', [CursoController::class, 'resumenCaso'])->name('curso.resumen');
    Route::get('/curso/{ingreso}/{etapa?}', [CursoController::class, 'etapa'])->name('curso.etapa');
});
