<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessAndLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cs_login_and_dashboard_redirect_to_live_support(): void
    {
        $cs = User::factory()->create(['role' => UserRole::Cs]);

        $this->post(route('login.store'), [
            'email' => $cs->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard.support.index'));

        $this->actingAs($cs)
            ->get(route('login'))
            ->assertRedirect(route('dashboard.support.index'));

        $this->actingAs($cs)
            ->get(route('dashboard'))
            ->assertRedirect(route('dashboard.support.index'));
    }

    public function test_cs_can_only_access_support_kpi_and_orders(): void
    {
        $cs = User::factory()->create(['role' => UserRole::Cs]);
        $order = Order::factory()->create();
        $inquiry = Inquiry::factory()->create();

        // Allowed routes: Komunikasi (except Inbox & Prospek) and Penjualan
        $this->actingAs($cs)->get(route('dashboard.support.index'))->assertOk();
        $this->actingAs($cs)->get(route('dashboard.support.reports'))->assertOk();
        $this->actingAs($cs)->get(route('orders.index'))->assertOk();
        $this->actingAs($cs)->get(route('orders.show', $order))->assertOk();

        // Forbidden routes: Inbox & Prospek, Publikasi, Sistem
        $this->actingAs($cs)->get(route('inquiries.index'))->assertForbidden();
        $this->actingAs($cs)->get(route('inquiries.show', $inquiry))->assertForbidden();
        $this->actingAs($cs)->get(route('projects.index'))->assertForbidden();
        $this->actingAs($cs)->get(route('posts.index'))->assertForbidden();
        $this->actingAs($cs)->get(route('short.index'))->assertForbidden();
        $this->actingAs($cs)->get(route('settings.edit'))->assertForbidden();
    }

    public function test_cs_and_admin_see_distinct_layouts_and_navigation_menus(): void
    {
        $cs = User::factory()->create(['role' => UserRole::Cs, 'name' => 'Alya CS']);
        $admin = User::factory()->create(['role' => UserRole::Admin, 'name' => 'Lead Admin']);

        $this->actingAs($cs)
            ->get(route('dashboard.support.index'))
            ->assertOk()
            ->assertSee('data-role-shell="cs"', false)
            ->assertSee('Support Desk')
            ->assertSee('Komunikasi')
            ->assertSee('Live Support')
            ->assertSee('Laporan KPI CS')
            ->assertSee('Penjualan')
            ->assertSee('Pesanan')
            ->assertDontSee('Inbox &amp; Prospek', false)
            ->assertDontSee('CMS Studio')
            ->assertDontSee('Ringkasan')
            ->assertDontSee('Artikel Blog')
            ->assertDontSee('Short Links')
            ->assertDontSee('Pengaturan');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-role-shell="admin"', false)
            ->assertSee('CMS Studio')
            ->assertSee('Ringkasan')
            ->assertSee('Artikel Blog')
            ->assertSee('Proyek')
            ->assertSee('Short Links')
            ->assertSee('Live Support')
            ->assertSee('Laporan KPI CS')
            ->assertSee('Inbox &amp; Prospek', false)
            ->assertSee('Pesanan')
            ->assertSee('Pengaturan');
    }
}
