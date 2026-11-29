<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Configuración asistida (rama 29): el pago único para que el equipo de
// MesaYa prepare el restaurante. Solo se crea la fila cuando Stripe confirma
// el pago, así que una fila = un servicio pagado.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_configuracion', function (Blueprint $table) {
            $table->id();
            // unique: un restaurante solo contrata el servicio una vez.
            $table->foreignId('restaurante_id')->unique()->constrained('restaurantes')->cascadeOnDelete();
            // solicitada → en_curso → entregada (lo cambia el equipo).
            $table->string('estado', 20)->default('solicitada');
            // Para organizar las reuniones (ver la página de privacidad).
            $table->string('telefono', 20);
            $table->string('horario_preferido', 100);
            $table->unsignedInteger('importe_centimos');
            // Id de la sesión de Checkout (cs_test_...): así el mismo pago no crea dos filas.
            $table->string('referencia_stripe')->unique();
            $table->timestamp('pagada_en');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_configuracion');
    }
};
