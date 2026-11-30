<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Reply;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Hak akses: pelapor hanya boleh melihat & mengelola tiket miliknya,
 * petugas boleh mengelola semua tiket, kategori, dan tanggapan.
 */
class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_only_sees_own_tickets_in_list(): void
    {
        $user = User::factory()->create();
        $own = Ticket::factory()->for($user)->create(['subject' => 'Tiket milik sendiri']);
        $other = Ticket::factory()->create(['subject' => 'Tiket orang lain']);

        $this->actingAs($user)->get('/tickets')->assertSee($own->subject)->assertDontSee($other->subject);
    }

    public function test_petugas_sees_all_tickets(): void
    {
        $petugas = User::factory()->petugas()->create();
        $tickets = Ticket::factory()->count(3)->create();

        $response = $this->actingAs($petugas)->get('/tickets');
        foreach ($tickets as $t) {
            $response->assertSee($t->subject);
        }
    }

    public function test_navigation_shows_only_features_for_the_current_role(): void
    {
        $pelapor = User::factory()->create();
        $reporterDashboard = $this->actingAs($pelapor)->get('/dashboard')->assertOk();

        $reporterDashboard->assertSee(route('tickets.create'))
            ->assertSee(route('tickets.index'))
            ->assertSee(route('profile.edit'))
            ->assertDontSee(route('categories.index'))
            ->assertDontSee(route('replies.index'));

        $petugas = User::factory()->petugas()->create();
        $staffDashboard = $this->actingAs($petugas)->get('/dashboard')->assertOk();

        $staffDashboard->assertSee(route('tickets.index'))
            ->assertSee(route('replies.index'))
            ->assertSee(route('categories.index'))
            ->assertSee(route('profile.edit'))
            ->assertDontSee(route('tickets.create'));
    }

    public function test_pelapor_cannot_access_other_users_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();
        $payload = [
            'subject' => 'Diubah orang lain', 'description' => 'Deskripsi diubah orang lain.',
            'category_id' => $ticket->category_id, 'priority' => 'rendah',
        ];

        $this->actingAs($user)->get("/tickets/{$ticket->id}")->assertForbidden();
        $this->actingAs($user)->get("/tickets/{$ticket->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/tickets/{$ticket->id}", $payload)->assertForbidden();
        $this->actingAs($user)->delete("/tickets/{$ticket->id}")->assertForbidden();
        $this->actingAs($user)->post("/tickets/{$ticket->id}/replies", ['body' => 'Halo'])->assertForbidden();

        $this->assertModelExists($ticket);
        $this->assertNotSame('Diubah orang lain', $ticket->fresh()->subject);
        $this->assertDatabaseCount('replies', 0);
    }

    public function test_petugas_can_access_any_ticket(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($petugas)->get("/tickets/{$ticket->id}")->assertOk();
        $this->actingAs($petugas)->get("/tickets/{$ticket->id}/edit")->assertOk();
        $this->actingAs($petugas)->delete("/tickets/{$ticket->id}")->assertRedirect(route('tickets.index'));
        $this->assertModelMissing($ticket);
    }

    public function test_pelapor_cannot_manage_categories(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user)->get('/categories')->assertForbidden();
        $this->actingAs($user)->post('/categories', ['name' => 'Baru'])->assertForbidden();
        $this->actingAs($user)->put("/categories/{$category->id}", ['name' => 'Ganti'])->assertForbidden();
        $this->actingAs($user)->delete("/categories/{$category->id}")->assertForbidden();

        $this->assertSame(1, Category::count());
    }

    public function test_pelapor_cannot_delete_replies(): void
    {
        $user = User::factory()->create();
        $reply = Reply::factory()->for(Ticket::factory()->for($user))->create();

        $this->actingAs($user)->delete("/replies/{$reply->id}")->assertForbidden();
        $this->assertModelExists($reply);
    }

    public function test_nonexistent_ticket_returns_404(): void
    {
        $this->actingAs(User::factory()->petugas()->create())->get('/tickets/9999')->assertNotFound();
    }
}
