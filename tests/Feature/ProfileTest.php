<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_profile(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->patch('/profile', [])->assertRedirect('/login');
    }

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_petugas_can_update_their_profile_without_changing_their_role(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)->patch('/profile', [
            'name' => 'Petugas Baru',
            'email' => 'petugas-baru@example.com',
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $this->assertSame('Petugas Baru', $petugas->fresh()->name);
        $this->assertSame('petugas-baru@example.com', $petugas->fresh()->email);
        $this->assertSame('petugas', $petugas->fresh()->role);
    }

    public function test_user_can_delete_their_account(): void
    {
        $this->markTestSkipped('Account deletion is disabled because it cascades to tickets and replies.');
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $this->markTestSkipped('Account deletion is disabled because it cascades to tickets and replies.');
    }
}
