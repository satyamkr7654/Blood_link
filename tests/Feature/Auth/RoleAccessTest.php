<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_access_user_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_blood_bank_cannot_access_user_dashboard(): void
    {
        $bloodBank = User::factory()->create([
            'role' => 'blood_bank',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($bloodBank)
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }
}
