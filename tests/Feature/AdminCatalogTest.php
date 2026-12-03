<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\PaimonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $this->seed(PaimonSeeder::class);
        $customer = User::where('email', 'user@paimon.test')->firstOrFail();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.games.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.services.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
    }

    public function test_admin_can_crud_games_with_image_upload_and_search(): void
    {
        Storage::fake('public');
        $this->seed(PaimonSeeder::class);
        $admin = User::where('email', 'admin@paimon.test')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $image = UploadedFile::fake()->createWithContent('wuthering.png', $pngBytes);

        $this->actingAs($admin)
            ->post(route('admin.games.store'), [
                'nama_game' => 'Wuthering Waves',
                'developer' => 'Kuro Games',
                'deskripsi' => 'Open world action RPG.',
                'gambar' => $image,
            ])
            ->assertRedirect();

        $game = Game::where('slug', 'wuthering-waves')->firstOrFail();
        Storage::disk('public')->assertExists($game->gambar);

        $this->actingAs($admin)
            ->get(route('admin.games.index', ['q' => 'Kuro']))
            ->assertOk()
            ->assertSee('Wuthering Waves');

        $this->actingAs($admin)
            ->put(route('admin.games.update', $game->id), [
                'nama_game' => 'Wuthering Waves Updated',
                'developer' => 'Kuro Games',
                'deskripsi' => 'Updated description.',
            ])
            ->assertRedirect();

        $game->refresh();
        $this->assertSame('wuthering-waves-updated', $game->slug);
        Storage::disk('public')->assertExists($game->gambar);

        $oldImage = $game->gambar;

        $this->actingAs($admin)
            ->delete(route('admin.games.destroy', $game->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('games', ['id' => $game->id]);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_admin_can_crud_services_and_filter_pricelist(): void
    {
        $this->seed(PaimonSeeder::class);
        $admin = User::where('email', 'admin@paimon.test')->firstOrFail();
        $genshin = Game::where('slug', 'genshin-impact')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'game_id' => $genshin->id,
                'kategori' => 'End Game',
                'nama_layanan' => 'Stygian Onslaught Clear',
                'harga' => 125000,
                'estimasi_hari' => 2,
            ])
            ->assertRedirect();

        $service = Service::where('nama_layanan', 'Stygian Onslaught Clear')->firstOrFail();
        $this->assertSame(48, $service->estimasi_jam);

        $this->actingAs($admin)
            ->get(route('admin.services.index', [
                'game' => $genshin->id,
                'kategori' => 'End Game',
                'q' => 'Stygian',
            ]))
            ->assertOk()
            ->assertSee('Stygian Onslaught Clear');

        $this->actingAs($admin)
            ->put(route('admin.services.update', $service->id), [
                'game_id' => $genshin->id,
                'kategori' => 'Event',
                'nama_layanan' => 'Stygian Onslaught Fast',
                'harga' => 140000,
                'estimasi_hari' => 1,
            ])
            ->assertRedirect();

        $service->refresh();
        $this->assertSame('Event', $service->kategori);
        $this->assertSame(140000, $service->harga);
        $this->assertSame(24, $service->estimasi_jam);

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_admin_can_crud_categories_and_sync_services(): void
    {
        $this->seed(PaimonSeeder::class);
        $admin = User::where('email', 'admin@paimon.test')->firstOrFail();
        $genshin = Game::where('slug', 'genshin-impact')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'nama' => 'Co-op Boss',
            ])
            ->assertRedirect();

        $category = Category::where('slug', 'co-op-boss')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'game_id' => $genshin->id,
                'kategori' => 'Co-op Boss',
                'nama_layanan' => 'Weekly Boss Clear',
                'harga' => 60000,
                'estimasi_hari' => 1,
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category->id), [
                'edit_nama' => 'Weekly Boss',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'nama' => 'Weekly Boss',
            'slug' => 'weekly-boss',
        ]);
        $this->assertDatabaseHas('services', [
            'nama_layanan' => 'Weekly Boss Clear',
            'kategori' => 'Weekly Boss',
        ]);

        Service::where('nama_layanan', 'Weekly Boss Clear')->delete();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_storefront_displays_games_pricelist_and_allows_customer_order(): void
    {
        $this->seed(PaimonSeeder::class);
        $customer = User::where('email', 'user@paimon.test')->firstOrFail();
        $genshin = Game::where('slug', 'genshin-impact')->firstOrFail();
        $service = $genshin->services()->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Genshin Impact')
            ->assertSee('Honkai: Star Rail')
            ->assertSee('Zenless Zone Zero');

        $this->get(route('games.show', $genshin->slug))
            ->assertOk()
            ->assertSee($service->nama_layanan);

        $response = $this->actingAs($customer)
            ->post(route('orders.store', $genshin->slug), [
                'items' => [$service->id => 2],
                'login_via' => 'HoYoverse (Email / Username)',
                'account_email' => 'traveler@hoyoverse.test',
                'account_password' => 'rahasia123',
                'server' => 'Asia',
                'catatan' => 'Kerjakan malam hari',
                'payment_method' => 'QRIS',
                'whatsapp' => '81234567890',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'game_id' => $genshin->id,
            'subtotal' => $service->harga * 2,
            'biaya' => 504,
            'total' => ($service->harga * 2) + 504,
            'total_estimasi_jam' => $service->estimasi_jam * 2,
            'status' => 'unpaid',
        ]);

        $this->actingAs($customer)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($service->nama_layanan);
    }
}
