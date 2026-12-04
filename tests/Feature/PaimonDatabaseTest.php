<?php

namespace Tests\Feature;

use App\Models\Booster;
use App\Models\Category;
use App\Models\Game;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\PaimonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaimonDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_paimon_seeder_populates_three_games_unique_pricelists_and_boosters(): void
    {
        $this->seed(PaimonSeeder::class);

        $this->assertDatabaseCount('categories', 10);
        $this->assertDatabaseCount('games', 3);
        $this->assertDatabaseCount('services', 120);
        $this->assertDatabaseCount('boosters', 3);

        $genshin = Game::where('slug', 'genshin-impact')->firstOrFail();
        $hsr = Game::where('slug', 'honkai-star-rail')->firstOrFail();
        $zzz = Game::where('slug', 'zenless-zone-zero')->firstOrFail();

        $this->assertCount(55, $genshin->services);
        $this->assertCount(30, $hsr->services);
        $this->assertCount(35, $zzz->services);
        $this->assertTrue(Service::where('estimasi_jam', '<=', 0)->doesntExist());

        $admin = User::where('email', 'admin@paimon.test')->firstOrFail();
        $customer = User::where('email', 'user@paimon.test')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($customer->isAdmin());
    }

    public function test_order_history_hourly_progress_and_booster_status_relationships(): void
    {
        $this->seed(PaimonSeeder::class);

        $customer = User::where('email', 'user@paimon.test')->firstOrFail();
        $game = Game::where('slug', 'genshin-impact')->firstOrFail();
        $service = $game->services()->firstOrFail();
        $booster = Booster::firstOrFail();

        $booster->update(['status' => 'sibuk']);

        $order = Order::create([
            'invoice' => 'PS-20261203-0001',
            'user_id' => $customer->id,
            'game_id' => $game->id,
            'booster_id' => $booster->id,
            'login_via' => 'HoYoverse (Email / Username)',
            'account_email' => 'traveler@example.com',
            'account_password' => 'secret123',
            'server' => 'Asia',
            'catatan' => 'Prioritaskan karakter utama',
            'whatsapp' => '81234567890',
            'metode_bayar' => 'QRIS',
            'subtotal' => $service->harga,
            'biaya' => 504,
            'total' => $service->harga + 504,
            'total_estimasi_jam' => $service->estimasi_jam,
            'status' => 'dikerjakan',
            'expires_at' => now()->addHours(3),
            'started_at' => now(),
            'estimated_finish_at' => now()->addHours($service->estimasi_jam),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'nama_layanan' => $service->nama_layanan,
            'harga' => $service->harga,
            'estimasi_jam' => $service->estimasi_jam,
            'qty' => 1,
        ]);

        $order->refresh();

        $this->assertSame('dikerjakan', $order->effective_status);
        $this->assertSame($service->estimasi_jam, $order->remaining_hours);
        $this->assertTrue($booster->fresh()->isBusy());
        $this->assertSame($order->id, $booster->activeOrder->id);
        $this->assertCount(1, $customer->orders);
        $this->assertCount(1, $order->items);
    }

    public function test_paimon_seeder_preserves_admin_edits_and_avoids_duplicates(): void
    {
        $this->seed(PaimonSeeder::class);

        $genshin = Game::where('slug', 'genshin-impact')->firstOrFail();
        $genshin->update([
            'nama_game' => 'Genshin Impact Asia',
            'slug' => 'genshin-impact-asia',
            'deskripsi' => 'Diedit oleh admin',
        ]);

        $category = Category::where('slug', 'archon-quest')->firstOrFail();
        $category->update([
            'nama' => 'Misi Utama',
            'slug' => 'misi-utama',
        ]);

        $editedService = Service::where('game_id', $genshin->id)->firstOrFail();
        $editedService->update(['harga' => 999999]);

        $deletedService = Service::where('game_id', $genshin->id)
            ->where('id', '!=', $editedService->id)
            ->firstOrFail();
        $deletedService->delete();

        $this->seed(PaimonSeeder::class);
        $this->seed(PaimonSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('categories', 10);
        $this->assertDatabaseCount('games', 3);
        $this->assertDatabaseCount('services', 119);
        $this->assertDatabaseCount('boosters', 3);

        $this->assertSame('Genshin Impact Asia', $genshin->fresh()->nama_game);
        $this->assertSame('Diedit oleh admin', $genshin->fresh()->deskripsi);
        $this->assertSame('Misi Utama', $category->fresh()->nama);
        $this->assertSame(999999, $editedService->fresh()->harga);
        $this->assertDatabaseMissing('services', ['id' => $deletedService->id]);
    }

    public function test_paimon_seeder_skips_missing_games_or_categories_without_crashing(): void
    {
        $this->seed(PaimonSeeder::class);

        Game::where('slug', 'genshin-impact')->delete();
        Service::query()->delete();

        $this->seed(PaimonSeeder::class);

        $this->assertDatabaseCount('games', 2);
        $this->assertDatabaseCount('services', 65);
    }
}
