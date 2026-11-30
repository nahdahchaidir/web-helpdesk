<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Antarmuka memakai bahasa Indonesia: pesan validasi, pesan login, keterangan waktu, dan halaman error.
 */
class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_app_uses_indonesian_and_helpdesk_name(): void
    {
        $this->assertSame('id', app()->getLocale());
        $this->assertSame('Helpdesk', config('app.name'));
    }

    public function test_validation_messages_are_in_indonesian(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tickets', [])->assertSessionHasErrors([
            'subject' => 'Judul wajib diisi.',
            'category_id' => 'Kategori wajib diisi.',
            'description' => 'Deskripsi wajib diisi.',
        ]);
    }

    public function test_failed_login_message_is_in_indonesian(): void
    {
        $this->post('/login', ['email' => 'tidak-ada@contoh.test', 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
    }

    public function test_relative_time_is_in_indonesian(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->for($user)->create();
        $ticket->replies()->create(['user_id' => $user->id, 'body' => 'Tanggapan lama.', 'created_at' => now()->subDay()]);

        $this->actingAs($user)->get("/tickets/{$ticket->id}")->assertSee('1 hari yang lalu');
    }

    public function test_forgot_password_page_is_in_indonesian(): void
    {
        $this->get('/forgot-password')->assertSee('Lupa kata sandi?')->assertDontSee('No problem');
    }

    public function test_error_pages_are_in_indonesian(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/halaman-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
        $this->actingAs($user)->get('/categories')->assertForbidden()->assertSee('Akses ditolak')->assertDontSee('This action is unauthorized');
    }
}
