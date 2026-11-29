<?php

namespace Tests\Feature\Database;

use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_helpdesk_tables_have_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['id', 'name', 'email', 'role', 'password']));
        $this->assertTrue(Schema::hasColumns('categories', ['id', 'name', 'created_at', 'updated_at']));
        $this->assertTrue(Schema::hasColumns('statuses', ['id', 'name', 'color']));
        $this->assertTrue(Schema::hasColumns('tickets', [
            'id', 'code', 'user_id', 'category_id', 'status_id', 'subject', 'description', 'priority', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('replies', ['id', 'ticket_id', 'user_id', 'body', 'created_at', 'updated_at']));
    }

    public function test_default_values(): void
    {
        $user = User::create(['name' => 'A', 'email' => 'a@contoh.test', 'password' => 'password'])->fresh();
        $this->assertSame('pelapor', $user->role);

        $status = Status::create(['name' => 'Tertunda'])->fresh();
        $this->assertSame('slate', $status->color);

        $base = Ticket::factory()->make()->toArray();
        unset($base['priority']);
        $ticket = Ticket::create($base)->fresh();
        $this->assertSame('sedang', $ticket->priority);
    }

    public function test_ticket_statuses_are_seeded_by_migration(): void
    {
        $this->assertSame(
            ['Baru', 'Diproses', 'Selesai', 'Ditutup'],
            Status::orderBy('id')->pluck('name')->all()
        );
    }

    public function test_query_indexes_exist(): void
    {
        $this->assertTrue(Schema::hasIndex('tickets', ['user_id', 'created_at']));
        $this->assertTrue(Schema::hasIndex('tickets', ['status_id']));
        $this->assertTrue(Schema::hasIndex('tickets', ['category_id']));
        $this->assertTrue(Schema::hasIndex('tickets', ['created_at']));
        $this->assertTrue(Schema::hasIndex('replies', ['ticket_id', 'created_at']));
        $this->assertTrue(Schema::hasIndex('replies', ['user_id']));
    }

    public function test_unique_constraints(): void
    {
        $this->assertTrue(Schema::hasIndex('users', ['email'], 'unique'));
        $this->assertTrue(Schema::hasIndex('categories', ['name'], 'unique'));
        $this->assertTrue(Schema::hasIndex('statuses', ['name'], 'unique'));
        $this->assertTrue(Schema::hasIndex('tickets', ['code'], 'unique'));
    }

    public function test_ticket_code_must_be_unique(): void
    {
        Ticket::factory()->create(['code' => 'TKT-000000-AAAA']);

        $this->expectException(QueryException::class);
        Ticket::factory()->create(['code' => 'TKT-000000-AAAA']);
    }

    public function test_status_name_must_be_unique(): void
    {
        $this->expectException(QueryException::class);
        Status::create(['name' => 'Baru']);
    }
}
