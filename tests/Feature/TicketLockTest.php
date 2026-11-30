<?php

namespace Tests\Feature;

use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Pelapor hanya boleh mengubah atau menghapus tiket miliknya selama statusnya Baru.
 * Setelah ditangani petugas, tiket terkunci untuk pelapor tetapi tetap bisa ditanggapi.
 */
class TicketLockTest extends TestCase
{
    use RefreshDatabase;

    private function payload(Ticket $ticket): array
    {
        return [
            'subject' => 'Judul diubah pelapor',
            'description' => 'Deskripsi diubah oleh pelapor.',
            'category_id' => $ticket->category_id,
            'priority' => 'tinggi',
        ];
    }

    public function test_pelapor_can_modify_ticket_while_status_is_baru(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();

        $this->actingAs($user)->get("/tickets/{$ticket->id}")->assertSee('Edit')->assertDontSee('sudah ditangani petugas');
        $this->actingAs($user)->get("/tickets/{$ticket->id}/edit")->assertOk();
        $this->actingAs($user)->put("/tickets/{$ticket->id}", $this->payload($ticket))->assertRedirect(route('tickets.show', $ticket));
    }

    public function test_pelapor_cannot_modify_ticket_after_it_is_handled(): void
    {
        foreach (['Diproses', 'Selesai', 'Ditutup'] as $status) {
            $user = User::factory()->create();
            $ticket = Ticket::factory()->for($user)->withStatus($status)->create(['subject' => 'Judul asli']);

            $this->actingAs($user)->get("/tickets/{$ticket->id}")
                ->assertOk()
                ->assertSee('sudah ditangani petugas')
                ->assertDontSee(route('tickets.edit', $ticket));
            $this->actingAs($user)->get("/tickets/{$ticket->id}/edit")->assertForbidden();
            $this->actingAs($user)->put("/tickets/{$ticket->id}", $this->payload($ticket))->assertForbidden();
            $this->actingAs($user)->delete("/tickets/{$ticket->id}")->assertForbidden();

            $this->assertSame('Judul asli', $ticket->fresh()->subject, "Status {$status}");
        }
    }

    public function test_pelapor_can_still_reply_to_handled_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->withStatus('Diproses')->create();

        $this->actingAs($user)->post("/tickets/{$ticket->id}/replies", ['body' => 'Masih belum diperbaiki.'])->assertSessionHas('ok');

        $this->assertDatabaseHas('replies', ['ticket_id' => $ticket->id, 'user_id' => $user->id]);
    }

    public function test_petugas_can_modify_any_ticket_regardless_of_status(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->withStatus('Selesai')->create();

        $this->actingAs($petugas)->get("/tickets/{$ticket->id}/edit")->assertOk();
        $this->actingAs($petugas)->delete("/tickets/{$ticket->id}")->assertRedirect(route('tickets.index'));
        $this->assertModelMissing($ticket);
    }

    public function test_status_lock_follows_status_changes(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->withStatus('Diproses')->create();
        $this->assertFalse($ticket->canBeModifiedBy($user));

        $ticket->update(['status_id' => Status::where('name', 'Baru')->value('id')]);
        $this->assertTrue($ticket->fresh()->canBeModifiedBy($user));
    }

    public function test_generated_ticket_code_skips_codes_already_in_use(): void
    {
        $prefix = 'TKT-'.now()->format('ymd').'-';
        Ticket::factory()->create(['code' => $prefix.'AAAA']);

        Str::createRandomStringsUsingSequence(['aaaa', 'bbbb']);
        $code = Ticket::generateCode();
        Str::createRandomStringsNormally();

        $this->assertSame($prefix.'BBBB', $code);
    }

    public function test_search_treats_percent_and_underscore_as_plain_text(): void
    {
        $petugas = User::factory()->petugas()->create();
        Ticket::factory()->create(['subject' => 'Diskon 50% UKT belum masuk']);
        Ticket::factory()->create(['subject' => 'Proyektor rusak']);
        Ticket::factory()->create(['subject' => 'File laporan_akhir hilang']);

        $this->assertCount(1, $this->actingAs($petugas)->get('/tickets?q=%25')->viewData('tickets'));
        $this->assertCount(1, $this->actingAs($petugas)->get('/tickets?q=_')->viewData('tickets'));
        $this->assertCount(3, $this->actingAs($petugas)->get('/tickets')->viewData('tickets'));
    }
}
