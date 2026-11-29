<?php

namespace Tests\Feature;

use App\Models\Restaurante;
use App\Models\User;
use App\Servicios\PasarelaStripe;
use Database\Seeders\RestaurantePruebaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * Rama 27: prueba gratuita de la suscripción.
 *
 * Aquí NUNCA se llama a Stripe: PasarelaStripe está simulada con
 * $this->mock(). En el webhook simulamos leerEventoWebhook(), que es lo
 * que devuelve el aviso ya comprobado (la firma se prueba en StripeWebhookTest).
 */
class PruebaGratuitaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Valores de config que no son los de por defecto: así se ve que salen de config.
        config([
            'services.stripe.suscripcion_dias_prueba' => 21,
            'services.stripe.suscripcion_precio_centimos' => 3450,
        ]);
        Carbon::setTestNow('2026-11-29 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /** Respuesta simulada de consultarSesionSuscripcion() de un alta con prueba. */
    private function sesionEnPrueba(int $restauranteId): array
    {
        return [
            'pagada' => true,
            'restaurante_id' => $restauranteId,
            'cliente_id' => 'cus_prueba',
            'suscripcion_id' => 'sub_prueba',
            'fin_en' => Carbon::parse('2026-12-20 10:00:00'),
            'estado_stripe' => 'trialing',
            'prueba_fin_en' => Carbon::parse('2026-12-20 10:00:00'),
        ];
    }

    /** Restaurante en prueba con su suscripción de Stripe, y su admin. */
    private function restauranteEnPrueba(string $finEn = '2026-12-20 10:00:00', string $sufijo = ''): Restaurante
    {
        $restaurante = Restaurante::factory()->create();
        $restaurante->forceFill([
            'suscripcion_estado' => Restaurante::SUSCRIPCION_PRUEBA,
            // Los ids de Stripe son únicos: el sufijo permite crear varios.
            'stripe_cliente_id' => 'cus_prueba'.$sufijo,
            'stripe_suscripcion_id' => 'sub_prueba'.$sufijo,
            'suscripcion_fin_en' => Carbon::parse($finEn),
            'prueba_empezada_en' => now(),
        ])->save();

        return $restaurante;
    }

    /** Aviso del webhook tal como lo devuelve leerEventoWebhook(). */
    private function aviso(string $tipo, ?string $estadoStripe = null, ?Carbon $finEn = null): array
    {
        return ['tipo' => $tipo, 'suscripcion_id' => 'sub_prueba', 'estado_stripe' => $estadoStripe, 'fin_en' => $finEn];
    }

    /**
     * Simula que Stripe manda estos avisos al webhook, uno detrás de otro.
     * Se simulan todos de una vez porque Laravel reutiliza el controlador
     * (y su pasarela) entre peticiones del mismo test.
     */
    private function simularWebhook(array ...$avisos): void
    {
        $this->mock(PasarelaStripe::class, fn (MockInterface $pasarela) => $pasarela
            ->shouldReceive('leerEventoWebhook')->times(count($avisos))->andReturn(...$avisos));
    }

    private function enviarWebhook(): void
    {
        $this->postJson(route('stripe.webhook'), [])->assertOk();
    }

    public function test_el_alta_empieza_con_un_mes_de_prueba(): void
    {
        $this->mock(PasarelaStripe::class, function (MockInterface $pasarela) {
            // Se piden a Stripe los días de config (21 en este test).
            $pasarela->shouldReceive('crearSesionSuscripcion')->once()
                ->withArgs(fn (Restaurante $restaurante, string $exito, string $cancelar, int $dias) => $dias === 21)
                ->andReturn(['id' => 'cs_test_1', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_1']);
            $pasarela->shouldReceive('consultarSesionSuscripcion')
                ->andReturnUsing(fn () => $this->sesionEnPrueba(Restaurante::where('slug', 'bar-la-prueba')->value('id')));
        });

        $this->post(route('registro.guardar'), [
            'nombre_restaurante' => 'Bar La Prueba',
            'name' => 'Persona Inventada',
            'email' => 'admin@bar-la-prueba.test',
            'password' => 'contrasena-de-prueba',
            'password_confirmation' => 'contrasena-de-prueba',
        ])->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_1');

        // Vuelve de Stripe: queda en PRUEBA con la fecha de fin que dio Stripe.
        $this->get(route('admin.suscripcion.exito').'?session_id=cs_test_1')
            ->assertRedirect(route('panel'))
            ->assertSessionHas('estado', fn (string $texto) => str_contains($texto, '20/12/2026'));

        $restaurante = Restaurante::where('slug', 'bar-la-prueba')->sole();
        $this->assertSame('prueba', $restaurante->suscripcion_estado);
        $this->assertSame('2026-12-20', $restaurante->suscripcion_fin_en->toDateString());
        $this->assertNotNull($restaurante->prueba_empezada_en);
        $this->assertSame(21, $restaurante->diasDePruebaRestantes());
    }

    public function test_durante_la_prueba_el_restaurante_puede_usar_la_app(): void
    {
        $restaurante = $this->restauranteEnPrueba();
        $admin = User::factory()->create(['restaurante_id' => $restaurante->id]);

        $this->actingAs($admin)->get(route('panel'))->assertOk();
        $this->actingAs($admin)->get(route('admin.carta'))->assertOk();

        // «Suscripción»: estado Prueba, días que quedan, fecha del primer cobro
        // y un solo botón naranja, «Gestionar en Stripe».
        $html = $this->actingAs($admin)->get(route('admin.suscripcion'))
            ->assertOk()
            ->assertSee('Prueba')
            ->assertSee('Quedan de prueba')
            ->assertSee('21')
            ->assertSee('Primer cobro')
            ->assertSee('20/12/2026')
            ->assertSee('Gestionar en Stripe')
            ->getContent();
        // Se corta antes del modal de primeros pasos (rama 28), que está oculto
        // en todas las pantallas del admin y lleva su propio botón naranja.
        $pantalla = strstr($html, 'abrir-primeros-pasos.window', true);
        $this->assertSame(1, substr_count($pantalla, 'bg-primary-container text-on-primary'));
    }

    public function test_el_panel_avisa_en_los_ultimos_dias_de_prueba(): void
    {
        $lejos = $this->restauranteEnPrueba('2026-12-20 10:00:00');
        $cerca = $this->restauranteEnPrueba('2026-12-01 10:00:00', '_cerca');

        $this->actingAs(User::factory()->create(['restaurante_id' => $lejos->id]))
            ->get(route('panel'))->assertOk()->assertDontSee('Tu prueba gratuita acaba');

        $this->actingAs(User::factory()->create(['restaurante_id' => $cerca->id]))
            ->get(route('panel'))->assertOk()
            ->assertSee('Tu prueba gratuita acaba el')
            ->assertSee('01/12/2026');
    }

    public function test_suscripcion_dice_los_dias_que_faltan_y_avisa_si_el_cobro_esta_cerca(): void
    {
        // En prueba, a 2 días del primer cobro: días y aviso con la fecha.
        $enPrueba = $this->restauranteEnPrueba('2026-12-01 10:00:00');
        $this->actingAs(User::factory()->create(['restaurante_id' => $enPrueba->id]))
            ->get(route('admin.suscripcion'))->assertOk()
            ->assertSee('Quedan de prueba')
            ->assertSee('Se te cobrará')
            ->assertSee('01/12/2026');

        // Activa, con el cobro lejos: días que faltan, pero sin aviso.
        $lejos = Restaurante::factory()->create();
        $lejos->forceFill(['suscripcion_fin_en' => Carbon::parse('2026-12-20 10:00:00')])->save();
        $this->actingAs(User::factory()->create(['restaurante_id' => $lejos->id]))
            ->get(route('admin.suscripcion'))->assertOk()
            ->assertSee('Faltan para el cobro')
            ->assertDontSee('Se te cobrará');

        // Activa y se cobra hoy.
        $hoy = Restaurante::factory()->create();
        $hoy->forceFill(['suscripcion_fin_en' => Carbon::parse('2026-11-29 18:00:00')])->save();
        $this->actingAs(User::factory()->create(['restaurante_id' => $hoy->id]))
            ->get(route('admin.suscripcion'))->assertOk()
            ->assertSee('hoy,');

        // Cancelada: no hay cobro previsto, ni días ni aviso.
        $cancelada = Restaurante::factory()->create();
        $cancelada->forceFill(['suscripcion_estado' => Restaurante::SUSCRIPCION_CANCELADA, 'suscripcion_fin_en' => Carbon::parse('2026-11-30')])->save();
        $this->assertNull($cancelada->diasHastaElCobro());
        $this->assertFalse($cancelada->cobroCercano());
    }

    public function test_al_acabar_la_prueba_con_cobro_correcto_pasa_a_activa(): void
    {
        $restaurante = $this->restauranteEnPrueba();

        // Stripe cobra la primera cuota: la suscripción pasa de trialing a active.
        $this->simularWebhook($this->aviso('customer.subscription.updated', 'active', Carbon::parse('2027-01-20 10:00:00')));
        $this->enviarWebhook();

        $restaurante->refresh();
        $this->assertSame('activa', $restaurante->suscripcion_estado);
        $this->assertSame('2027-01-20', $restaurante->suscripcion_fin_en->toDateString());
        $this->assertTrue($restaurante->tieneSuscripcionActiva());
    }

    public function test_al_acabar_la_prueba_sin_pago_el_restaurante_se_bloquea(): void
    {
        $restaurante = $this->restauranteEnPrueba();
        $admin = User::factory()->create(['restaurante_id' => $restaurante->id]);

        $this->simularWebhook(
            $this->aviso('invoice.payment_failed'),
            $this->aviso('customer.subscription.deleted', 'canceled'),
        );

        // El cobro del final de la prueba falla: impagada y bloqueado.
        $this->enviarWebhook();
        $this->assertSame('impagada', $restaurante->fresh()->suscripcion_estado);
        $this->actingAs($admin)->get(route('panel'))->assertRedirect(route('admin.suscripcion'));

        // Si al final Stripe la cancela: cancelada y sigue bloqueado.
        $this->enviarWebhook();
        $this->assertSame('cancelada', $restaurante->fresh()->suscripcion_estado);
        $this->actingAs($admin)->get(route('panel'))->assertRedirect(route('admin.suscripcion'));
    }

    public function test_el_webhook_traduce_trialing_a_prueba(): void
    {
        $restaurante = Restaurante::factory()->pendiente()->create();
        $restaurante->forceFill(['stripe_suscripcion_id' => 'sub_prueba'])->save();

        $this->simularWebhook($this->aviso('customer.subscription.updated', 'trialing', Carbon::parse('2026-12-20')));
        $this->enviarWebhook();

        $this->assertSame('prueba', $restaurante->fresh()->suscripcion_estado);
    }

    public function test_un_restaurante_no_puede_tener_dos_pruebas_gratuitas(): void
    {
        // Ya usó la prueba y la canceló: al reactivar, Stripe no recibe días de prueba.
        $restaurante = $this->restauranteEnPrueba();
        $restaurante->forceFill(['suscripcion_estado' => Restaurante::SUSCRIPCION_CANCELADA])->save();
        // Un restaurante que pagó (antes de la rama 27) y canceló tampoco.
        $antiguo = Restaurante::factory()->create();
        $antiguo->forceFill(['suscripcion_estado' => Restaurante::SUSCRIPCION_CANCELADA, 'stripe_cliente_id' => 'cus_antiguo'])->save();

        $this->assertFalse($restaurante->fresh()->puedeTenerPrueba());
        $this->assertFalse($antiguo->fresh()->puedeTenerPrueba());

        $this->mock(PasarelaStripe::class, fn (MockInterface $pasarela) => $pasarela
            ->shouldReceive('crearSesionSuscripcion')->twice()
            ->withArgs(fn (Restaurante $r, string $exito, string $cancelar, int $dias) => $dias === 0)
            ->andReturn(['id' => 'cs_test_2', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_2']));

        foreach ([$restaurante, $antiguo] as $cada) {
            $this->actingAs(User::factory()->create(['restaurante_id' => $cada->id]))
                ->post(route('admin.suscripcion.pagar'))
                ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_2');
        }

        // Y aunque Stripe dijera que está en prueba, no se borra cuándo empezó la primera.
        $empezada = $restaurante->fresh()->prueba_empezada_en;
        $restaurante->fresh()->activarSuscripcion('cus_prueba', 'sub_otra', now()->addDays(21), Restaurante::SUSCRIPCION_PRUEBA);
        $this->assertTrue($empezada->equalTo($restaurante->fresh()->prueba_empezada_en));
    }

    public function test_un_restaurante_nuevo_si_tiene_prueba(): void
    {
        $this->assertTrue(Restaurante::factory()->pendiente()->create()->puedeTenerPrueba());
    }

    public function test_un_admin_solo_ve_la_prueba_de_su_restaurante(): void
    {
        $enPrueba = $this->restauranteEnPrueba();
        $otro = Restaurante::factory()->create();

        $this->actingAs(User::factory()->create(['restaurante_id' => $otro->id]))
            ->get(route('admin.suscripcion'))
            ->assertOk()
            ->assertSee('Activa')
            ->assertDontSee('Quedan de prueba')
            ->assertDontSee('20/12/2026');

        $this->assertSame('prueba', $enPrueba->fresh()->suscripcion_estado);
    }

    public function test_la_landing_muestra_los_dias_de_prueba_y_el_precio_de_config(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('21')
            ->assertSee('días gratis y después', false)
            ->assertSee('34,50')
            ->assertDontSee('29,00')
            ->assertSee('Si la cancelas desde el portal de Stripe antes de que acaben los 21 días, no se te cobra nada.')
            ->assertDontSee('sin compromiso')
            ->assertDontSee('¡GRATIS!');
    }

    public function test_el_registro_dice_cuando_es_el_primer_cobro(): void
    {
        $this->get(route('registro'))
            ->assertOk()
            ->assertSee('Empezar la prueba gratuita')
            // 29/11/2026 + 21 días
            ->assertSee('20/12/2026')
            ->assertSee('Si la cancelas desde el portal de Stripe antes de esa fecha, no se te cobra nada.')
            ->assertSee('4242 4242 4242 4242');
    }

    public function test_con_cero_dias_no_hay_prueba(): void
    {
        config(['services.stripe.suscripcion_dias_prueba' => 0]);

        $this->get(route('registro'))->assertOk()->assertSee('Continuar al pago')->assertDontSee('prueba gratuita');
        $this->get(route('inicio'))->assertOk()->assertDontSee('días gratis');

        $this->mock(PasarelaStripe::class, fn (MockInterface $pasarela) => $pasarela
            ->shouldReceive('crearSesionSuscripcion')->once()
            ->withArgs(fn (Restaurante $r, string $exito, string $cancelar, int $dias) => $dias === 0)
            ->andReturn(['id' => 'cs_test_3', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_3']));

        $restaurante = Restaurante::factory()->pendiente()->create();
        $this->actingAs(User::factory()->create(['restaurante_id' => $restaurante->id]))
            ->post(route('admin.suscripcion.pagar'))
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_3');
    }

    public function test_el_seeder_deja_un_restaurante_en_prueba_a_punto_de_acabar(): void
    {
        $this->seed(RestaurantePruebaSeeder::class);

        $restaurante = Restaurante::where('slug', 'bar-recien-llegado')->sole();
        $this->assertSame('prueba', $restaurante->suscripcion_estado);
        $this->assertTrue($restaurante->pruebaAcabaPronto());
        $this->assertFalse($restaurante->puedeTenerPrueba());
    }
}
