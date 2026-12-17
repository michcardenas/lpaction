<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Inscrito autorizado a registrarse, cargado por Excel/CSV o añadido/editado desde /admin.
 * Se combina con config/registrantes.php en App\Support\Registrantes.
 * blocked=true = tapa (quita) ese correo aunque esté en el config.
 */
class AuthorizedRegistrant extends Model
{
    protected $fillable = ['email', 'document', 'name', 'blocked'];

    protected $casts = ['blocked' => 'boolean'];
}
