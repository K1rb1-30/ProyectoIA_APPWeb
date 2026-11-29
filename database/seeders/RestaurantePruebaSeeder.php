<?php

namespace Database\Seeders;

use App\Models\Restaurante;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Un quinto restaurante inventado en PRUEBA GRATUITA (rama 27), para enseñar
 * en la demo el estado «Prueba» y el aviso del panel de que acaba pronto.
 *
 *  - Recién dado de alta: sin carta, sin mesas y sin Stripe propio
 *    (como un restaurante nuevo de verdad).
 *  - La prueba empezó hace 28 días y acaba dentro de 2: sale el aviso.
 *  - Admin: admin@bar-recien-llegado.test con la contraseña de desarrollo
 *    de UserFactory ("password").
 *
 * Ojo: no tiene suscripción real en Stripe, así que «Gestionar en Stripe»
 * responde con un aviso en vez de abrir el portal.
 *
 * Va en un seeder aparte, al final de DatabaseSeeder, para no cambiar los 4
 * restaurantes de demo de RestaurantesSeeder (ni sus mesas, carta y ventas).
 */
class RestaurantePruebaSeeder extends Seeder
{
    public function run(): void
    {
        $restaurante = Restaurante::firstOrCreate(['slug' => 'bar-recien-llegado'], ['nombre' => 'Bar Recién Llegado']);

        // forceFill: las columnas de la suscripción no están en Fillable.
        $restaurante->forceFill([
            'suscripcion_estado' => Restaurante::SUSCRIPCION_PRUEBA,
            'prueba_empezada_en' => now()->subDays(28),
            // En la app de verdad esta fecha la da Stripe (trial_end).
            'suscripcion_fin_en' => now()->addDays(2),
        ])->save();

        $correo = 'admin@'.$restaurante->slug.'.test';
        if (! User::where('email', $correo)->exists()) {
            User::factory()->create([
                'email' => $correo,
                'rol' => 'admin',
                'restaurante_id' => $restaurante->id,
            ]);
        }

        // Es el admin con el que se enseña la guía de primeros pasos en la demo
        // (rama 28): cada vez que se ejecuta el seeder, vuelve a no haberla
        // visto. El resto de usuarios del seeder la tienen ya vista.
        User::where('email', $correo)->first()->forceFill(['primeros_pasos_vistos_en' => null])->save();
    }
}
