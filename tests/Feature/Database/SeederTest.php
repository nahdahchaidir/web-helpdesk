<?php

namespace Tests\Feature\Database;

use App\Models\Category;
use App\Models\Reply;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_expected_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Status::count(), 'Seeder tidak boleh menggandakan status dari migration.');
        $this->assertSame(5, Category::count());
        $this->assertSame(4, User::count());
        $this->assertSame(1, User::where('role', 'petugas')->count());
        $this->assertSame(12, Ticket::count());
        $this->assertSame(9, Reply::count());

        // Setiap status mendapat 3 tiket demo.
        foreach (Status::withCount('tickets')->get() as $status) {
            $this->assertSame(3, $status->tickets_count, "Status {$status->name}");
        }
    }

    public function test_demo_accounts_can_log_in(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['petugas@contoh.test', 'user@contoh.test'] as $email) {
            $this->post('/login', ['email' => $email, 'password' => 'password'])
                ->assertRedirect(route('dashboard', absolute: false));
            $this->assertAuthenticated();
            $this->post('/logout');
        }
    }
}
