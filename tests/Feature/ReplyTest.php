<?php

namespace Tests\Feature;

use App\Models\Reply;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_can_reply_to_own_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();

        $this->actingAs($user)->from("/tickets/{$ticket->id}")
            ->post("/tickets/{$ticket->id}/replies", ['body' => 'Masih belum diperbaiki.'])
            ->assertRedirect("/tickets/{$ticket->id}")
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('replies', ['ticket_id' => $ticket->id, 'user_id' => $user->id, 'body' => 'Masih belum diperbaiki.']);
    }

    public function test_petugas_can_reply_to_any_ticket(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($petugas)->post("/tickets/{$ticket->id}/replies", ['body' => 'Sedang kami tindak lanjuti.']);

        $this->assertDatabaseHas('replies', ['ticket_id' => $ticket->id, 'user_id' => $petugas->id]);
    }

    public function test_petugas_reply_inbox_shows_new_and_unanswered_reporter_replies(): void
    {
        $petugas = User::factory()->petugas()->create();
        $newTicket = Ticket::factory()->withStatus('Baru')->create(['subject' => 'Tiket baru']);
        $waitingTicket = Ticket::factory()->withStatus('Diproses')->create(['subject' => 'Pelapor menambahkan info']);
        $waitingTicket->replies()->create([
            'user_id' => $waitingTicket->user_id,
            'body' => 'Masalah masih terjadi.',
        ]);
        $answeredTicket = Ticket::factory()->withStatus('Diproses')->create(['subject' => 'Sudah dibalas petugas']);
        $answeredTicket->replies()->create([
            'user_id' => $answeredTicket->user_id,
            'body' => 'Mohon bantuannya.',
        ]);
        $answeredTicket->replies()->create([
            'user_id' => $petugas->id,
            'body' => 'Kami sedang menindaklanjuti.',
        ]);
        $closedTicket = Ticket::factory()->withStatus('Ditutup')->create(['subject' => 'Tiket ditutup']);
        $closedFollowUp = Ticket::factory()->withStatus('Ditutup')->create(['subject' => 'Pelapor membalas tiket ditutup']);
        $closedFollowUp->replies()->create([
            'user_id' => $closedFollowUp->user_id,
            'body' => 'Saya masih memerlukan bantuan.',
        ]);

        $response = $this->actingAs($petugas)->get('/replies')->assertOk();

        $response->assertSee($newTicket->subject)
            ->assertSee($waitingTicket->subject)
            ->assertSee($closedFollowUp->subject)
            ->assertDontSee($answeredTicket->subject)
            ->assertDontSee($closedTicket->subject);
    }

    public function test_pelapor_cannot_view_staff_reply_inbox(): void
    {
        $this->actingAs(User::factory()->create())->get('/replies')->assertForbidden();
    }

    public function test_reply_appears_on_ticket_page(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();
        Reply::factory()->for($ticket)->create(['body' => 'Teknisi akan datang besok.']);

        $this->actingAs($user)->get("/tickets/{$ticket->id}")->assertSee('Teknisi akan datang besok.')->assertSee('Petugas');
    }

    public function test_reply_validation(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();

        $this->actingAs($user)->post("/tickets/{$ticket->id}/replies", ['body' => ''])->assertSessionHasErrors('body');
        $this->actingAs($user)->post("/tickets/{$ticket->id}/replies", ['body' => str_repeat('a', 2001)])->assertSessionHasErrors('body');

        $this->assertDatabaseCount('replies', 0);
    }

    public function test_reply_body_is_escaped(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();
        Reply::factory()->for($ticket)->create(['body' => '<script>alert(1)</script>']);

        $this->actingAs($user)->get("/tickets/{$ticket->id}")
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_petugas_can_delete_reply(): void
    {
        $petugas = User::factory()->petugas()->create();
        $reply = Reply::factory()->create();

        $this->actingAs($petugas)->delete("/replies/{$reply->id}")->assertSessionHas('ok');

        $this->assertModelMissing($reply);
    }
}
