<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
    }

    public function test_admin_dashboard_displays_correctly()
    {
        $response = $this->actingAs($this->user)
            ->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/Dashboard')
            );
    }

    public function test_guest_cannot_access_admin_dashboard()
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect();
    }

    public function test_dashboard_redirect_works_for_authenticated_users()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertRedirect('admin/dashboard');
    }

    public function test_dashboard_redirect_requires_authentication()
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect();
    }
}