<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->petugas = User::factory()->petugas()->create();
    }

    public function test_petugas_can_view_categories(): void
    {
        $category = Category::factory()->create(['name' => 'Fasilitas']);

        $this->actingAs($this->petugas)->get('/categories')->assertOk()->assertSee('Fasilitas');
    }

    public function test_petugas_can_create_category(): void
    {
        $this->actingAs($this->petugas)->post('/categories', ['name' => 'Perpustakaan'])->assertSessionHas('ok');

        $this->assertDatabaseHas('categories', ['name' => 'Perpustakaan']);
    }

    public function test_category_name_is_required_unique_and_max_60(): void
    {
        Category::factory()->create(['name' => 'Akademik']);

        $this->actingAs($this->petugas)->post('/categories', ['name' => ''])->assertSessionHasErrors('name');
        $this->actingAs($this->petugas)->post('/categories', ['name' => 'Akademik'])->assertSessionHasErrors('name');
        $this->actingAs($this->petugas)->post('/categories', ['name' => str_repeat('a', 61)])->assertSessionHasErrors('name');

        $this->assertSame(1, Category::count());
    }

    public function test_petugas_can_rename_category(): void
    {
        $category = Category::factory()->create(['name' => 'Jaringan']);

        $this->actingAs($this->petugas)->put("/categories/{$category->id}", ['name' => 'Jaringan & Internet'])->assertSessionHas('ok');
        // Menyimpan dengan nama yang sama tidak boleh dianggap duplikat.
        $this->actingAs($this->petugas)->put("/categories/{$category->id}", ['name' => 'Jaringan & Internet'])->assertSessionHasNoErrors();

        $this->assertSame('Jaringan & Internet', $category->fresh()->name);
    }

    public function test_cannot_rename_to_existing_name(): void
    {
        Category::factory()->create(['name' => 'Akademik']);
        $category = Category::factory()->create(['name' => 'Keuangan']);

        $this->actingAs($this->petugas)->put("/categories/{$category->id}", ['name' => 'Akademik'])->assertSessionHasErrors('name');
    }

    public function test_petugas_can_delete_unused_category(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->petugas)->delete("/categories/{$category->id}")->assertSessionHas('ok');

        $this->assertModelMissing($category);
    }

    public function test_category_in_use_is_not_deleted(): void
    {
        $ticket = Ticket::factory()->create();

        $this->actingAs($this->petugas)->delete("/categories/{$ticket->category_id}")->assertSessionHas('err');

        $this->assertModelExists($ticket->category);
    }
}
