<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Rama 28: guía de primeros pasos del panel del admin.
 *
 * Que se abra sola se ve en el HTML: el componente escribe "abierto: true"
 * (o false) en el x-data de Alpine. Lo que pasa después (páginas, foco,
 * teclas) es JavaScript y se ha probado en el navegador.
 */
class PrimerosPasosTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_admin_nuevo_ve_los_primeros_pasos(): void
    {
        $admin = User::factory()->sinPrimerosPasos()->create();

        $this->actingAs($admin)->get('/panel')
            ->assertOk()
            ->assertSee('role="dialog"', false)
            ->assertSee('abierto: true', false)
            ->assertSee('Bienvenido a MesaYa');
    }

    public function test_el_admin_que_ya_los_vio_no_los_ve_otra_vez(): void
    {
        $admin = User::factory()->create(); // la factoría la deja ya vista

        $this->actingAs($admin)->get('/panel')
            ->assertOk()
            ->assertSee('abierto: false', false)
            ->assertDontSee('abierto: true', false);
    }

    public function test_solo_se_abre_sola_en_el_panel(): void
    {
        $admin = User::factory()->sinPrimerosPasos()->create();

        $this->actingAs($admin)->get('/admin/carta')
            ->assertOk()
            ->assertSee('abierto: false', false);
    }

    public function test_saltar_la_introduccion_la_marca_como_vista(): void
    {
        $admin = User::factory()->sinPrimerosPasos()->create();

        // Saltar, terminar, Esc e «Ir a …» envían este mismo POST.
        $this->actingAs($admin)->post('/admin/primeros-pasos')->assertNoContent();

        $this->assertNotNull($admin->fresh()->primeros_pasos_vistos_en);
        $this->actingAs($admin)->get('/panel')->assertSee('abierto: false', false);
    }

    public function test_marcarla_como_vista_solo_afecta_al_usuario_logueado(): void
    {
        $admin = User::factory()->sinPrimerosPasos()->create();
        $otroAdmin = User::factory()->sinPrimerosPasos()->create(['restaurante_id' => $admin->restaurante_id]);

        $this->actingAs($admin)->post('/admin/primeros-pasos')->assertNoContent();

        $this->assertNull($otroAdmin->fresh()->primeros_pasos_vistos_en);
    }

    public function test_camarero_y_cocina_no_ven_los_primeros_pasos(): void
    {
        $camarero = User::factory()->camarero()->sinPrimerosPasos()->create();
        $cocina = User::factory()->cocina()->sinPrimerosPasos()->create();

        foreach ([$camarero, $cocina] as $usuario) {
            $this->assertFalse($usuario->debeVerPrimerosPasos());
            // Ni entran en el panel (donde está la guía) ni pueden marcarla.
            $this->actingAs($usuario)->get('/panel')->assertForbidden();
            $this->actingAs($usuario)->post('/admin/primeros-pasos')->assertForbidden();
        }
    }

    public function test_al_desarrollador_no_se_le_abre_sola(): void
    {
        $desarrollador = User::factory()->desarrollador()->sinPrimerosPasos()->create();

        $this->actingAs($desarrollador)->get('/panel')
            ->assertOk()
            ->assertSee('abierto: false', false);
    }

    public function test_se_pueden_volver_a_abrir_desde_el_menu(): void
    {
        $admin = User::factory()->create();

        // El botón del menú lanza el evento que escucha el modal, que sigue en
        // la página aunque ya esté vista.
        $this->actingAs($admin)->get('/admin/mesas')
            ->assertOk()
            ->assertSee("\$dispatch('abrir-primeros-pasos')", false)
            ->assertSee('abrir-primeros-pasos.window', false)
            ->assertSee('Primeros pasos');
    }
}
