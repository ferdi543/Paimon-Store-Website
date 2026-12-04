<?php

namespace Tests\Feature;

use App\Models\Booster;
use App\Models\Game;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\PaimonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WorkStatusBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_five_stage_order_lifecycle_queue_receipt_and_hourly_timer(): void
    {
        $this->seed(PaimonSeeder::class);

        $admin = User::where('email', 'admin@paimon.test')->firstOrFail();
        $customer = User::where('email', 'user@paimon.test')->firstOrFail();
        $game = Game::where('slug', 'genshin-impact')->firstOrFail();
        $service = $game->services()->firstOrFail();

        $this->actingAs($customer)
            ->post(route('orders.store', $game->slug), [
                'items' => [$service->id => 1],
                'login_via' => 'HoYoverse (Email / Username)',
                'account_email' => 'traveler.rahasia@gmail.com',
                'account_password' => 'supersecret123',
                'server' => 'Asia',
                'payment_method' => 'QRIS',
                'whatsapp' => '81234567890',
            ])
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('unpaid', $order->status);
        $this->assertFalse($order->isPaid());
        $this->assertFalse($order->has_receipt);
        $this->assertSame($service->kategori, $order->items->first()->kategori);

        $this->actingAs($customer)
            ->get(route('orders.receipt', $order->invoice))
            ->assertRedirect(route('orders.show', $order->invoice))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'paid',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertTrue($order->has_receipt);
        $this->assertNull($order->booster_id);
        $this->assertNull($order->started_at);

        $this->actingAs($customer)
            ->get(route('orders.receipt', $order->invoice))
            ->assertOk()
            ->assertSee($order->invoice);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'antrian',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('antrian', $order->status);
        $this->assertNotNull($order->queued_at);
        $this->assertNull($order->booster_id);

        $this->getJson(route('status.feed'))
            ->assertOk()
            ->assertJsonPath('summary.available_count', 3)
            ->assertJsonPath('summary.busy_count', 0)
            ->assertJsonPath('summary.queued_orders_count', 1)
            ->assertJsonPath('summary.active_orders_count', 0)
            ->assertJsonPath('queue.0.invoice', $order->invoice)
            ->assertJsonPath('queue.0.position', 1)
            ->assertJsonPath('queue.0.masked_account', 'tr***@gmail.com')
            ->assertJsonCount(0, 'active_jobs');

        Carbon::setTestNow(now());

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'dikerjakan',
            ])
            ->assertRedirect();

        $order->refresh();
        $assignedBooster = $order->booster;

        $this->assertNotNull($assignedBooster);
        $this->assertSame('sibuk', $assignedBooster->status);
        $this->assertNotNull($order->started_at);
        $this->assertNotNull($order->estimated_finish_at);

        Carbon::setTestNow(now()->addHours(2)->addMinutes(30));

        $feed = $this->getJson(route('status.feed'))
            ->assertOk()
            ->assertJsonPath('summary.total_workers', 3)
            ->assertJsonPath('summary.available_count', 2)
            ->assertJsonPath('summary.busy_count', 1)
            ->assertJsonPath('summary.queued_orders_count', 0)
            ->assertJsonPath('summary.active_orders_count', 1)
            ->assertJsonPath('summary.queue_status', 'kosong')
            ->assertJsonPath('active_jobs.0.invoice', $order->invoice)
            ->assertJsonPath('active_jobs.0.worker.nama', $assignedBooster->nama)
            ->assertJsonPath('active_jobs.0.masked_account', 'tr***@gmail.com')
            ->assertJsonPath('active_jobs.0.categories.0', $service->kategori)
            ->assertJsonPath('active_jobs.0.elapsed_hours', 2.5)
            ->assertJsonPath('active_jobs.0.elapsed_label', '2 jam 30 menit')
            ->assertJsonPath('active_jobs.0.total_estimasi_jam', $service->estimasi_jam);

        $feed->assertDontSee('traveler.rahasia@gmail.com');
        $feed->assertDontSee('supersecret123');

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'selesai',
            ])
            ->assertRedirect();

        $this->assertSame('kosong', $assignedBooster->fresh()->status);
        $this->assertNotNull($order->fresh()->completed_at);

        $this->actingAs($customer)
            ->get(route('orders.receipt', $order->invoice))
            ->assertOk();

        $this->getJson(route('status.feed'))
            ->assertOk()
            ->assertJsonPath('summary.available_count', 3)
            ->assertJsonPath('summary.busy_count', 0)
            ->assertJsonCount(0, 'active_jobs');

        Carbon::setTestNow();
    }

    public function test_admin_can_reassign_worker_release_on_downgrade_and_manage_boosters(): void
    {
        $this->seed(PaimonSeeder::class);

        $admin = User::where('email', 'admin@paimon.test')->firstOrFail();
        $customer = User::where('email', 'user@paimon.test')->firstOrFail();
        $game = Game::where('slug', 'honkai-star-rail')->firstOrFail();
        $service = $game->services()->firstOrFail();

        $this->actingAs($customer)->getJson(route('admin.boosters.index'))->assertForbidden();

        $this->actingAs($admin)
            ->postJson(route('admin.boosters.store'), [
                'nama' => 'Penjoki 4 (Express)',
                'status' => 'kosong',
                'catatan' => 'Spesialis Endgame',
            ])
            ->assertCreated();

        $boosters = Booster::orderBy('id')->get();
        $worker1 = $boosters[0];
        $worker4 = $boosters[3];

        $order = Order::create([
            'invoice' => 'PS-20261204-WORK1',
            'user_id' => $customer->id,
            'game_id' => $game->id,
            'login_via' => 'HoYoverse (Email / Username)',
            'account_email' => 'trailblazer_id',
            'account_password' => 'pass1234',
            'server' => 'Asia',
            'whatsapp' => '81234567890',
            'metode_bayar' => 'QRIS',
            'subtotal' => $service->harga,
            'biaya' => 504,
            'total' => $service->harga + 504,
            'total_estimasi_jam' => 48,
            'status' => 'antrian',
            'paid_at' => now(),
            'queued_at' => now(),
            'expires_at' => now()->addHours(3),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'dikerjakan',
                'booster_id' => $worker1->id,
            ])
            ->assertRedirect();

        $this->assertSame('sibuk', $worker1->fresh()->status);

        $this->actingAs($admin)
            ->deleteJson(route('admin.boosters.destroy', $worker1->id))
            ->assertUnprocessable();

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'dikerjakan',
                'booster_id' => $worker4->id,
            ])
            ->assertRedirect();

        $this->assertSame('kosong', $worker1->fresh()->status);
        $this->assertSame('sibuk', $worker4->fresh()->status);
        $this->assertSame($worker4->id, $order->fresh()->booster_id);
        $this->assertSame('tr***d', $order->fresh()->masked_account);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'antrian',
            ])
            ->assertRedirect();

        $this->assertSame('kosong', $worker4->fresh()->status);
        $this->assertNull($order->fresh()->booster_id);
        $this->assertNull($order->fresh()->started_at);
        $this->assertNotNull($order->fresh()->paid_at);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order->id), [
                'status' => 'unpaid',
            ])
            ->assertRedirect();

        $this->assertNull($order->fresh()->paid_at);
        $this->assertFalse($order->fresh()->has_receipt);
    }

    public function test_when_all_workers_are_busy_new_order_is_queued_with_warning_and_no_timer(): void
    {
        $this->seed(PaimonSeeder::class);

        $this->assertSame('Asia/Jakarta', config('app.timezone'));

        $admin = User::where('email', 'admin@paimon.test')->firstOrFail();
        $customer = User::where('email', 'user@paimon.test')->firstOrFail();
        $game = Game::where('slug', 'genshin-impact')->firstOrFail();

        $orders = [];
        for ($i = 1; $i <= 4; $i++) {
            $orders[] = Order::create([
                'invoice' => "PS-20261204-FULL{$i}",
                'user_id' => $customer->id,
                'game_id' => $game->id,
                'login_via' => 'HoYoverse (Email / Username)',
                'account_email' => "acc{$i}@example.com",
                'account_password' => 'pass1234',
                'server' => 'Asia',
                'whatsapp' => '81234567890',
                'metode_bayar' => 'QRIS',
                'subtotal' => 50000,
                'biaya' => 504,
                'total' => 50504,
                'total_estimasi_jam' => 24,
                'status' => 'paid',
                'paid_at' => now(),
                'expires_at' => now()->addHours(3),
            ]);
        }

        foreach ([0, 1, 2] as $idx) {
            $this->actingAs($admin)
                ->patch(route('admin.orders.update', $orders[$idx]->id), ['status' => 'dikerjakan'])
                ->assertSessionHas('success');
        }

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Penjoki sedang penuh!');

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $orders[3]->id), ['status' => 'dikerjakan'])
            ->assertRedirect()
            ->assertSessionHas('warning');

        $queuedOrder = $orders[3]->fresh();
        $this->assertSame('antrian', $queuedOrder->status);
        $this->assertNull($queuedOrder->booster_id);
        $this->assertNull($queuedOrder->started_at);
        $this->assertNull($queuedOrder->elapsed_seconds);

        $this->getJson(route('status.feed'))
            ->assertOk()
            ->assertJsonPath('summary.is_all_busy', true)
            ->assertJsonPath('summary.available_count', 0)
            ->assertJsonPath('summary.queued_orders_count', 1)
            ->assertJsonPath('summary.active_orders_count', 3);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $orders[0]->id), ['status' => 'selesai'])
            ->assertSessionHas('success');

        Carbon::setTestNow($startMoment = now()->addMinutes(45));

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $orders[3]->id), ['status' => 'dikerjakan'])
            ->assertSessionHas('success');

        $startedOrder = $orders[3]->fresh();
        $this->assertSame('dikerjakan', $startedOrder->status);
        $this->assertNotNull($startedOrder->booster_id);
        $this->assertSame($startMoment->timestamp, $startedOrder->started_at->timestamp);

        Carbon::setTestNow();
    }
}
