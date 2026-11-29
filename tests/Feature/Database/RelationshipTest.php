<?php

namespace Tests\Feature\Database;

use App\Models\Category;
use App\Models\Reply;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_relations(): void
    {
        $ticket = Ticket::factory()->create();
        Reply::factory()->count(2)->for($ticket)->create();

        $this->assertInstanceOf(User::class, $ticket->user);
        $this->assertInstanceOf(Category::class, $ticket->category);
        $this->assertInstanceOf(Status::class, $ticket->status);
        $this->assertCount(2, $ticket->replies);
        $this->assertTrue($ticket->category->tickets->contains($ticket));
        $this->assertTrue($ticket->status->tickets->contains($ticket));
    }

    public function test_replies_are_ordered_oldest_first(): void
    {
        $ticket = Ticket::factory()->create();
        $newer = Reply::factory()->for($ticket)->create(['created_at' => now()]);
        $older = Reply::factory()->for($ticket)->create(['created_at' => now()->subDay()]);

        $this->assertSame([$older->id, $newer->id], $ticket->replies->pluck('id')->all());
    }

    public function test_deleting_ticket_cascades_to_replies(): void
    {
        $ticket = Ticket::factory()->create();
        Reply::factory()->count(3)->for($ticket)->create();

        $ticket->delete();

        $this->assertDatabaseCount('replies', 0);
    }

    public function test_deleting_user_cascades_to_their_tickets_and_replies(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();
        Reply::factory()->for($ticket)->create();

        $user->delete();

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
        $this->assertDatabaseCount('replies', 0);
    }

    public function test_category_in_use_cannot_be_deleted_at_database_level(): void
    {
        $ticket = Ticket::factory()->create();

        $this->expectException(QueryException::class);
        $ticket->category->delete();
    }

    public function test_status_in_use_cannot_be_deleted_at_database_level(): void
    {
        $ticket = Ticket::factory()->create();

        $this->expectException(QueryException::class);
        $ticket->status->delete();
    }

    public function test_ticket_requires_existing_foreign_keys(): void
    {
        $this->expectException(QueryException::class);
        Ticket::factory()->create(['category_id' => 9999]);
    }
}
