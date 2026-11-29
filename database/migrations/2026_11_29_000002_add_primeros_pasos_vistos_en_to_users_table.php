<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Primeros pasos (rama 28): cuándo vio (o saltó) el usuario la guía del panel.
// Null = todavía no la ha visto, así que se le abre sola en el Panel.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('primeros_pasos_vistos_en')->nullable()->after('puede_cambiar_restaurante');
        });

        // Los usuarios que ya existían conocen la app: no se la abrimos de golpe.
        // Solo la verán sola los admins que se den de alta a partir de ahora.
        DB::table('users')->update(['primeros_pasos_vistos_en' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('primeros_pasos_vistos_en');
        });
    }
};
