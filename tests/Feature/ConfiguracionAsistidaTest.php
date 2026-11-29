<?php

namespace Tests\Feature;

use App\Mail\ConfiguracionAsistidaContratada;
use App\Models\Restaurante;
use App\Models\SolicitudConfiguracion;
use App\Models\User;
use App\Servicios\PasarelaStripe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * Rama 29: configuración asistida (pago único con la cuenta de la plataforma).
 * Stripe siempre simulado con $this->mock(): nunca se llama de verdad.
 */
class ConfiguracionAsistidaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['restaurante_id' => Restaurante::factory()->create()->id]);
    }

    /** Respuesta simulada de consultarSesionConfiguracion(). */
    private function sesion(int $restauranteId, bool $pagada = true): array
    {
        return ['pagada' => $pagada, 'tipo' => 'configuracion_asistida', 'restaurante_id' => $restauranteId, 'importe_centimos' => 5000];
    }

    /** Contrata (manda el formulario) y vuelve de Stripe con la sesión dada. */
    private function contratarYVolver(User $admin, array $sesion): \Illuminate\Testing\TestResponse
    {
        $this->mock(PasarelaStripe::class, function (MockInterface $pasarela) use ($sesion) {
            $pasarela->shouldReceive('crearSesionConfiguracion')->once()
                ->andReturn(['id' => 'cs_test_conf', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_conf']);
            $pasarela->shouldReceive('consultarSesionConfiguracion')->once()->with('cs_test_conf')->andReturn($sesion);
        });

        $this->actingAs($admin)
            ->post(route('admin.configuracion-asistida.contratar'), ['telefono' => '611 222 333', 'horario_preferido' => 'Mañanas de 10 a 12'])
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_conf');

        return $this->get(route('admin.configuracion-asistida.exito', ['session_id' => 'cs_test_conf']));
    }

    public function test_la_landing_muestra_la_configuracion_asistida_con_el_precio_de_config(): void
    {
        config(['services.configuracion_asistida.precio_centimos' => 7350]);

        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('id="configuracion-asistida"', false)
            ->assertSee('¿Sin tiempo? Te lo dejamos listo.')
            ->assertSee('73,50')
            ->assertSee('pago único')
            ->assertSee(route('registro', ['configuracion_asistida' => 1]), false);
    }

    public function test_contratar_la_configuracion_asistida_crea_la_solicitud_al_confirmar_el_pago(): void
    {
        $admin = $this->admin();

        $this->contratarYVolver($admin, $this->sesion($admin->restaurante_id))
            ->assertRedirect(route('admin.configuracion-asistida'));

        $solicitud = SolicitudConfiguracion::firstOrFail();
        $this->assertSame($admin->restaurante_id, $solicitud->restaurante_id);
        $this->assertSame('solicitada', $solicitud->estado);
        $this->assertSame('611 222 333', $solicitud->telefono);
        $this->assertSame(5000, $solicitud->importe_centimos);
        $this->assertSame('cs_test_conf', $solicitud->referencia_stripe);

        $this->get(route('admin.configuracion-asistida'))->assertOk()->assertSee('Solicitada');
    }

    public function test_sin_pago_confirmado_no_se_crea_la_solicitud(): void
    {
        $admin = $this->admin();

        // 1ª vuelta: sesión no pagada. 2ª: pagada pero de OTRO restaurante.
        $this->mock(PasarelaStripe::class, function (MockInterface $pasarela) use ($admin) {
            $pasarela->shouldReceive('consultarSesionConfiguracion')->twice()
                ->andReturn($this->sesion($admin->restaurante_id, pagada: false), $this->sesion($admin->restaurante_id + 1000));
        });

        $this->actingAs($admin);
        $this->get(route('admin.configuracion-asistida.exito', ['session_id' => 'cs_test_a']))->assertSessionHas('aviso');
        $this->get(route('admin.configuracion-asistida.exito', ['session_id' => 'cs_test_b']))->assertSessionHas('aviso');
        // Sin session_id ni siquiera se pregunta a Stripe.
        $this->get(route('admin.configuracion-asistida.exito'))->assertSessionHas('aviso');

        $this->assertSame(0, SolicitudConfiguracion::withoutGlobalScope('restaurante')->count());
    }

    public function test_un_admin_no_ve_la_solicitud_de_otro_restaurante(): void
    {
        $adminA = $this->admin();
        $this->contratarYVolver($adminA, $this->sesion($adminA->restaurante_id));

        $adminB = $this->admin();
        $this->actingAs($adminB)
            ->get(route('admin.configuracion-asistida'))
            ->assertOk()
            ->assertDontSee('611 222 333')
            ->assertSee('Contratar por');
        $this->assertNull(SolicitudConfiguracion::first());

        // El listado de todas es solo del equipo.
        $this->get(route('admin.configuraciones-asistidas'))->assertForbidden();
    }

    public function test_se_avisa_al_equipo_cuando_se_contrata(): void
    {
        Mail::fake();
        config(['services.configuracion_asistida.correo_equipo' => 'equipo@mesaya.test']);
        $admin = $this->admin();

        $this->contratarYVolver($admin, $this->sesion($admin->restaurante_id));

        Mail::assertSent(ConfiguracionAsistidaContratada::class, fn ($correo) => $correo->hasTo('equipo@mesaya.test'));
    }
}
