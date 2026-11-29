<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Prueba gratuita de la suscripción (rama 27). Solo hay UNA prueba por
// restaurante: aquí se guarda cuándo empezó. Si no es null, ya la ha usado.
// La fecha en que acaba no se guarda aparte: es suscripcion_fin_en, que
// durante la prueba Stripe pone igual al final de la prueba.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurantes', function (Blueprint $table) {
            $table->timestamp('prueba_empezada_en')->nullable()->after('suscripcion_fin_en');
        });
    }

    public function down(): void
    {
        Schema::table('restaurantes', function (Blueprint $table) {
            $table->dropColumn('prueba_empezada_en');
        });
    }
};
