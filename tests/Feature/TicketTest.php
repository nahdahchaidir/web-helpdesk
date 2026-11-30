<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $override = []): array
    {
        return $override + [
            'subject' => 'Proyektor ruang 301 rusak',
            'description' => 'Proyektor tidak menyala sejak pagi.',
            'category_id' => Category::factory()->create()->id,
            'priority' => 'tinggi',
        ];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tickets')->assertRedirect('/login');
        $this->get('/tickets/create')->assertRedirect('/login');
        $this->post('/tickets', [])->assertRedirect('/login');
    }

    public function test_ticket_pages_render(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();

        $this->actingAs($user)->get('/tickets')->assertOk()->assertSee($ticket->subject);
        $this->actingAs($user)->get('/tickets/create')->assertOk();
        $this->actingAs($user)->get("/tickets/{$ticket->id}")->assertOk()->assertSee($ticket->code);
        $this->actingAs($user)->get("/tickets/{$ticket->id}/edit")->assertOk();
    }

    public function test_pelapor_can_create_ticket(): void
    {
        $user = User::factory()->create();
        $payload = $this->validPayload();

        $response = $this->actingAs($user)->post('/tickets', $payload);

        $ticket = Ticket::sole();
        $response->assertRedirect(route('tickets.show', $ticket));
        $response->assertSessionHas('ok');
        $this->assertSame($user->id, $ticket->user_id);
        $this->assertSame('Baru', $ticket->status->name);
        $this->assertSame($payload['subject'], $ticket->subject);
        $this->assertMatchesRegularExpression('/^TKT-\d{6}-[A-Z0-9]{4}$/', $ticket->code);
    }

    public function test_petugas_cannot_access_ticket_creation(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)->get('/tickets/create')->assertForbidden();
        $this->actingAs($petugas)->post('/tickets', $this->validPayload())->assertForbidden();

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_user_id_and_status_from_request_are_ignored_on_create(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $selesai = Status::where('name', 'Selesai')->value('id');

        $this->actingAs($user)->post('/tickets', $this->validPayload([
            'user_id' => $other->id,
            'status_id' => $selesai,
            'code' => 'TKT-PALSU',
        ]));

        $ticket = Ticket::sole();
        $this->assertSame($user->id, $ticket->user_id);
        $this->assertSame('Baru', $ticket->status->name);
        $this->assertNotSame('TKT-PALSU', $ticket->code);
    }

    public function test_create_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tickets', [])
            ->assertSessionHasErrors(['subject', 'description', 'category_id', 'priority']);

        $this->actingAs($user)->post('/tickets', $this->validPayload([
            'subject' => str_repeat('a', 121),
            'description' => 'pendek',
            'category_id' => 9999,
            'priority' => 'darurat',
        ]))->assertSessionHasErrors(['subject', 'description', 'category_id', 'priority']);

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_pelapor_can_update_own_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();

        $this->actingAs($user)->put("/tickets/{$ticket->id}", $this->validPayload(['subject' => 'Judul baru']))
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertSame('Judul baru', $ticket->fresh()->subject);
    }

    public function test_pelapor_cannot_change_status(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();
        $selesai = Status::where('name', 'Selesai')->value('id');

        $this->actingAs($user)->put("/tickets/{$ticket->id}", $this->validPayload(['status_id' => $selesai]));

        $this->assertSame('Baru', $ticket->fresh()->status->name);
    }

    public function test_petugas_can_change_status(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->create();
        $diproses = Status::where('name', 'Diproses')->value('id');

        // Meniru form "Ubah status" di halaman detail tiket (field lain dikirim sebagai hidden input).
        $this->actingAs($petugas)->put("/tickets/{$ticket->id}", [
            'subject' => $ticket->subject,
            'description' => $ticket->description,
            'category_id' => $ticket->category_id,
            'priority' => $ticket->priority,
            'status_id' => $diproses,
        ])->assertRedirect(route('tickets.show', $ticket));

        $this->assertSame('Diproses', $ticket->fresh()->status->name);
    }

    public function test_petugas_cannot_set_unknown_status(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($petugas)->put("/tickets/{$ticket->id}", $this->validPayload(['status_id' => 9999]))
            ->assertSessionHasErrors('status_id');
    }

    public function test_pelapor_can_delete_own_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();

        $this->actingAs($user)->delete("/tickets/{$ticket->id}")->assertRedirect(route('tickets.index'));

        $this->assertModelMissing($ticket);
    }

    public function test_search_by_subject_and_code(): void
    {
        $petugas = User::factory()->petugas()->create();
        $wifi = Ticket::factory()->create(['subject' => 'WiFi gedung B putus', 'code' => 'TKT-261101-AAAA']);
        $ac = Ticket::factory()->create(['subject' => 'AC ruang 204 rusak', 'code' => 'TKT-261101-BBBB']);

        $this->actingAs($petugas)->get('/tickets?q=wifi')->assertSee($wifi->subject)->assertDontSee($ac->subject);
        $this->actingAs($petugas)->get('/tickets?q=BBBB')->assertSee($ac->subject)->assertDontSee($wifi->subject);
    }

    public function test_petugas_can_search_tickets_by_reporter_name(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->create(['name' => 'Sari Lestari']);
        $match = Ticket::factory()->for($pelapor)->create(['subject' => 'Perlu diperiksa']);
        $otherReporter = User::factory()->create(['name' => 'Budi Santoso']);
        $other = Ticket::factory()->for($otherReporter)->create(['subject' => 'Tiket lain']);

        $this->actingAs($petugas)->get('/tickets?q=Sari')
            ->assertOk()
            ->assertSee($match->subject)
            ->assertDontSee($other->subject);
    }

    public function test_petugas_can_filter_tickets_by_creation_date(): void
    {
        $petugas = User::factory()->petugas()->create();
        $within = Ticket::factory()->create([
            'subject' => 'Dibuat pada tanggal terpilih',
            'created_at' => '2026-11-12 09:00:00',
        ]);
        $outside = Ticket::factory()->create([
            'subject' => 'Dibuat di luar tanggal',
            'created_at' => '2026-11-13 09:00:00',
        ]);

        $this->actingAs($petugas)->get('/tickets?date_from=2026-11-12&date_to=2026-11-12')
            ->assertOk()
            ->assertSee($within->subject)
            ->assertDontSee($outside->subject);
    }

    public function test_filter_by_status_and_category(): void
    {
        $petugas = User::factory()->petugas()->create();
        $baru = Ticket::factory()->create(['subject' => 'Tiket status baru']);
        $selesai = Ticket::factory()->withStatus('Selesai')->create(['subject' => 'Tiket status selesai']);

        $this->actingAs($petugas)->get('/tickets?status='.$selesai->status_id)
            ->assertSee($selesai->subject)->assertDontSee($baru->subject);
        $this->actingAs($petugas)->get('/tickets?category='.$baru->category_id)
            ->assertSee($baru->subject)->assertDontSee($selesai->subject);
    }

    public function test_index_is_paginated_by_ten(): void
    {
        $petugas = User::factory()->petugas()->create();
        Ticket::factory()->count(11)->create();

        $response = $this->actingAs($petugas)->get('/tickets');

        $this->assertCount(10, $response->viewData('tickets'));
        $this->assertSame(11, $response->viewData('tickets')->total());
    }
}
