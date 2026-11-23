<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
    }

    public function test_overview_can_be_rendered(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Overview')
            ->assertSee('Tren Pendapatan')
            ->assertSee('Reservasi Terbaru')
            ->assertSee('Activity Log');
    }

    public function test_overview_shows_empty_states_without_demo_data(): void
    {
        config(['venyou.demo_data' => false]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada data booking')
            ->assertDontSee('Pratinjau data contoh');
    }

    public function test_overview_shows_labelled_demo_data_when_enabled(): void
    {
        config(['venyou.demo_data' => true]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pratinjau data contoh')
            ->assertSee('Aditya Pratama');
    }

    public function test_overview_ignores_invalid_range(): void
    {
        $this->get(route('admin.dashboard', ['range' => 999]))->assertOk();
    }
}
