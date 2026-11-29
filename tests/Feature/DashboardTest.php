<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_pelapor_dashboard_counts_only_own_tickets(): void
    {
        $user = User::factory()->create();
        Ticket::factory()->for($user)->count(2)->create();
        Ticket::factory()->for($user)->withStatus('Selesai')->create();
        Ticket::factory()->count(5)->create(); // milik pengguna lain

        $response = $this->actingAs($user)->get('/dashboard')->assertOk();

        $this->assertSame(3, $response->viewData('total'));
        $totals = $response->viewData('statuses')->pluck('total', 'name');
        $this->assertSame(2, $totals['Baru']);
        $this->assertSame(1, $totals['Selesai']);
        $this->assertSame(0, $totals['Diproses']);
        $this->assertCount(3, $response->viewData('recent'));
    }

    public function test_petugas_dashboard_counts_all_tickets(): void
    {
        $petugas = User::factory()->petugas()->create();
        Ticket::factory()->count(4)->create();
        Ticket::factory()->withStatus('Ditutup')->count(4)->create();

        $response = $this->actingAs($petugas)->get('/dashboard')->assertOk();

        $this->assertSame(8, $response->viewData('total'));
        $this->assertSame(4, $response->viewData('statuses')->firstWhere('name', 'Ditutup')->total);
        $this->assertCount(6, $response->viewData('recent'), 'Dashboard menampilkan maksimal 6 tiket terbaru.');
    }
}
