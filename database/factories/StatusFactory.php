<?php

namespace Database\Factories;

use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Catatan: status standar (Baru, Diproses, Selesai, Ditutup) sudah diisi oleh
 * migration. Factory ini hanya untuk membuat status tambahan saat pengujian.
 *
 * @extends Factory<Status>
 */
class StatusFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'color' => fake()->randomElement(['blue', 'amber', 'green', 'slate']),
        ];
    }
}
