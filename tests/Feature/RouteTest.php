<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use Tests\TestCase;

class RouteTest extends TestCase
{

    use RefreshDatabase;
    public function test_administrator_redirected_to_admin_dashboard()
    {
        $admin = User::factory()->create([
            'role' => 'administrator',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_redirected_to_user_home()
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('user.home.view'));
    }

    public function test_unknown_role_gets_403()
    {
        $stranger = User::factory()->create([
            'role' => 'alien',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($stranger)->get('/dashboard');

        $response->assertStatus(403);
        $response->assertSee('Role tidak dikenal');
    }

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }
}
