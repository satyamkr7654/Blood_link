<?php

namespace Tests\Feature\BloodBank;

use App\Models\BloodBank;
use App\Models\BloodStock;
use App\Models\BloodStockBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockExpiryTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_blood_bank_can_add_expiry_tracked_batch(): void
    {
        $user = User::factory()->create([
            'role' => 'blood_bank',
            'email_verified_at' => now(),
        ]);

        $bank = BloodBank::create([
            'user_id' => $user->id,
            'name' => 'Test Blood Bank',
            'address' => 'Jaipur',
            'contact' => '9999999999',
            'latitude' => null,
            'longitude' => null,
            'is_verified' => true,
        ]);

        $this->actingAs($user)
            ->post(route('blood_bank.stock.batches.store'), [
                'group_type' => 'O-',
                'units' => 12,
                'expiry_date' => now()->addDays(2)->toDateString(),
            ])
            ->assertRedirect();

        $stock = BloodStock::where('blood_bank_id', $bank->id)->where('group_type', 'O-')->first();

        $this->assertNotNull($stock);
        $this->assertSame(12, $stock->units_available);
        $this->assertDatabaseHas('blood_stock_batches', [
            'blood_stock_id' => $stock->id,
            'units' => 12,
        ]);
    }

    public function test_expired_batches_are_auto_removed_on_stock_page(): void
    {
        $user = User::factory()->create([
            'role' => 'blood_bank',
            'email_verified_at' => now(),
        ]);

        $bank = BloodBank::create([
            'user_id' => $user->id,
            'name' => 'Test Blood Bank',
            'address' => 'Jaipur',
            'contact' => '9999999999',
            'latitude' => null,
            'longitude' => null,
            'is_verified' => true,
        ]);

        $stock = BloodStock::create([
            'blood_bank_id' => $bank->id,
            'group_type' => 'A+',
            'units_available' => 20,
        ]);

        BloodStockBatch::create([
            'blood_stock_id' => $stock->id,
            'units' => 8,
            'expiry_date' => now()->subDay()->toDateString(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('blood_bank.stock.index'));

        $response->assertOk();
        $response->assertSee('Auto cleanup complete');

        $this->assertDatabaseMissing('blood_stock_batches', [
            'blood_stock_id' => $stock->id,
            'units' => 8,
        ]);

        $this->assertSame(12, $stock->refresh()->units_available);
    }
}
