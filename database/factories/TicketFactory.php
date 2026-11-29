<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'TKT-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'status_id' => fn () => Status::where('name', 'Baru')->value('id') ?? Status::factory(),
            'subject' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement(['rendah', 'sedang', 'tinggi']),
        ];
    }

    /**
     * Tiket dengan status tertentu, misalnya ->withStatus('Selesai').
     */
    public function withStatus(string $name): static
    {
        return $this->state(fn (array $attributes) => [
            'status_id' => Status::where('name', $name)->firstOrFail()->id,
        ]);
    }
}
