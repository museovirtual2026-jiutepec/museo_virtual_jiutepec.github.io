<?php

namespace Database\Factories;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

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
            'Nombre' => fake()->firstName(),
            'ApellidoPaterno' => fake()->lastName(),
            'ApellidoMaterno' => fake()->lastName(),
            'Correo' => fake()->unique()->safeEmail(),
            'Contrasena' => static::$password ??= Hash::make('password'),
            'Estado' => 'Activo',
            'idRol' => Rol::query()->value('idRol') ?? 1,
        ];
    }

    /**
     * Indica que la cuenta debe estar inactiva.
     */
    public function inactivo(): static
    {
        return $this->state(fn (array $attributes) => [
            'Estado' => 'Inactivo',
        ]);
    }
}
