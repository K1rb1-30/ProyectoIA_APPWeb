<?php

namespace Database\Factories;

use App\Models\Restaurante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            // Por defecto, admin: así los tests de Breeze siguen yendo al panel.
            'rol' => 'admin',
            // Si no se indica restaurante, se crea uno nuevo para este usuario.
            'restaurante_id' => Restaurante::factory(),
            // Rama 28: la guía de primeros pasos ya vista, para que no salga en
            // la demo ni en los tests. Un admin recién dado de alta la tiene a null.
            'primeros_pasos_vistos_en' => now(),
        ];
    }

    /**
     * Admin que todavía no ha visto la guía de primeros pasos (se le abre sola).
     */
    public function sinPrimerosPasos(): static
    {
        return $this->state(fn (array $attributes) => ['primeros_pasos_vistos_en' => null]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Desarrollador: admin que puede cambiar de restaurante y entrar en las
     * pantallas de todos los roles (cuentas del equipo y del profesor).
     */
    public function desarrollador(): static
    {
        return $this->state(fn (array $attributes) => ['rol' => 'admin', 'puede_cambiar_restaurante' => true]);
    }

    /**
     * Camarero: sin correo ni contraseña, entra con su PIN (1234 en los tests)
     * en un dispositivo emparejado.
     */
    public function camarero(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol' => 'camarero',
            'email' => null,
            'email_verified_at' => null,
            'password' => null,
            'pin' => '1234',
        ]);
    }

    /**
     * Usuario con rol de cocina.
     */
    public function cocina(): static
    {
        return $this->state(fn (array $attributes) => ['rol' => 'cocina']);
    }
}
