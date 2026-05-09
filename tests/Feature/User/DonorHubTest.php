<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonorHubTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_as_donor(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('user.donor.register'))
            ->assertRedirect();

        $user->refresh();

        $this->assertTrue($user->is_donor);
        $this->assertNotNull($user->donor_registered_at);
    }

    public function test_user_can_record_donation_and_gain_points(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
            'is_donor' => true,
            'donor_registered_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('user.donor.record'), [
                'donation_date' => now()->toDateString(),
            ])
            ->assertRedirect();

        $user->refresh();

        $this->assertSame(1, $user->total_donations);
        $this->assertSame(100, $user->donor_points);
        $this->assertNotNull($user->last_donation_at);
    }

    public function test_user_cannot_record_donation_during_cooldown(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
            'is_donor' => true,
            'donor_registered_at' => now()->subMonths(6),
            'last_donation_at' => now()->subMonth(),
            'total_donations' => 2,
            'donor_points' => 200,
        ]);

        $this->actingAs($user)
            ->post(route('user.donor.record'), [
                'donation_date' => now()->toDateString(),
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $user->refresh();

        $this->assertSame(2, $user->total_donations);
        $this->assertSame(200, $user->donor_points);
    }

    public function test_donor_can_download_card_pdf(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
            'is_donor' => true,
            'donor_registered_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.donor.card'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_donor_hub_displays_badges_based_on_donations(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'email_verified_at' => now(),
            'is_donor' => true,
            'total_donations' => 5,
            'donor_points' => 500,
        ]);

        $this->actingAs($user)
            ->get(route('user.donor.index'))
            ->assertOk()
            ->assertSee('First Time')
            ->assertSee('Hero')
            ->assertDontSee('Lifesaver');
    }

    public function test_donor_hub_displays_leaderboard_ordered_by_points(): void
    {
        $loggedInUser = User::factory()->create([
            'name' => 'Current User',
            'role' => 'user',
            'email_verified_at' => now(),
            'is_donor' => true,
            'total_donations' => 2,
            'donor_points' => 200,
        ]);

        User::factory()->create([
            'name' => 'Top Donor',
            'role' => 'user',
            'email_verified_at' => now(),
            'is_donor' => true,
            'total_donations' => 8,
            'donor_points' => 800,
        ]);

        User::factory()->create([
            'name' => 'Mid Donor',
            'role' => 'user',
            'email_verified_at' => now(),
            'is_donor' => true,
            'total_donations' => 4,
            'donor_points' => 400,
        ]);

        $this->actingAs($loggedInUser)
            ->get(route('user.donor.index'))
            ->assertOk()
            ->assertSeeInOrder(['Top Donor', 'Mid Donor', 'Current User']);
    }
}
