<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Columna `blocked`: permite "tapar" desde /admin un correo autorizado aunque venga del
 * config/registrantes.php (que está en código). blocked=true = NO autorizado; false = autorizado.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('authorized_registrants', function (Blueprint $t) {
            $t->boolean('blocked')->default(false)->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('authorized_registrants', function (Blueprint $t) {
            $t->dropColumn('blocked');
        });
    }
};
