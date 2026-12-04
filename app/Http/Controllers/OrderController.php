<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Riwayat pesanan milik pengguna yang sedang login.
     */
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['game', 'items'])
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }

    /**
     * Simpan pesanan baru dengan perhitungan harga dan biaya di sisi server.
     */
    public function store(Request $request, Game $game): RedirectResponse
    {
        $paymentMap = collect(config('paimon.payment_methods'))
            ->flatten(1)
            ->keyBy('name');

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'integer', 'min:1', 'max:99'],
            'login_via' => ['required', 'string', Rule::in(config('paimon.login_via'))],
            'account_email' => ['required', 'string', 'max:150'],
            'account_password' => ['required', 'string', 'max:255'],
            'server' => ['required', 'string', Rule::in(config('paimon.servers'))],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in($paymentMap->keys()->all())],
            'whatsapp' => ['required', 'regex:/^[0-9\s\-]{8,20}$/'],
        ]);

        $services = $game->services()
            ->where('is_active', true)
            ->whereIn('id', array_keys($validated['items']))
            ->get()
            ->keyBy('id');

        if ($services->count() !== count($validated['items'])) {
            throw ValidationException::withMessages([
                'items' => 'Sebagian layanan tidak tersedia untuk game ini.',
            ]);
        }

        $subtotal = 0;
        $totalJam = 0;
        $lineItems = [];

        foreach ($validated['items'] as $serviceId => $qty) {
            $service = $services->get((int) $serviceId);
            $qtyInt = (int) $qty;
            $subtotal += $service->harga * $qtyInt;
            // Layanan satuan persen: estimasi proporsional (qty = jumlah persen), bukan dikali qty.
            $jam = $service->isPercentUnit()
                ? (int) ceil($service->estimasi_jam * $qtyInt / 100)
                : $service->estimasi_jam * $qtyInt;
            $totalJam += $jam;

            $lineItems[] = [
                'service_id' => $service->id,
                'kategori' => $service->kategori,
                'nama_layanan' => $service->nama_layanan,
                'harga' => $service->harga,
                'estimasi_jam' => $service->estimasi_jam,
                'qty' => $qtyInt,
            ];
        }

        $biaya = (int) $paymentMap[$validated['payment_method']]['fee'];
        $whatsappClean = preg_replace('/\D+/', '', $validated['whatsapp']);

        $order = DB::transaction(function () use ($request, $game, $validated, $whatsappClean, $subtotal, $biaya, $totalJam, $lineItems) {
            $order = Order::create([
                'invoice' => 'PS-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $request->user()->id,
                'game_id' => $game->id,
                'login_via' => $validated['login_via'],
                'account_email' => $validated['account_email'],
                'account_password' => $validated['account_password'],
                'server' => $validated['server'],
                'catatan' => $validated['catatan'] ?? null,
                'whatsapp' => $whatsappClean,
                'metode_bayar' => $validated['payment_method'],
                'subtotal' => $subtotal,
                'biaya' => $biaya,
                'total' => $subtotal + $biaya,
                'total_estimasi_jam' => $totalJam,
                'status' => 'unpaid',
                'expires_at' => now()->addHours((int) config('paimon.payment_ttl_hours', 3)),
            ]);

            $order->items()->createMany($lineItems);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order->invoice)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    /**
     * Halaman detail pembayaran & status transaksi.
     */
    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrder($request, $order);
        $order->load(['game', 'items']);

        return view('orders.show', compact('order'));
    }

    /**
     * Halaman E-Receipt transaksi (tersedia sejak pembayaran berhasil).
     */
    public function receipt(Request $request, Order $order): View|RedirectResponse
    {
        $this->authorizeOrder($request, $order);

        if (! $order->has_receipt) {
            return redirect()
                ->route('orders.show', $order->invoice)
                ->with('error', 'E-Receipt baru tersedia setelah pembayaran berhasil.');
        }

        $order->load(['game', 'items']);

        return view('orders.receipt', compact('order'));
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_if(
            $order->user_id !== $request->user()->id && ! $request->user()->isAdmin(),
            403
        );
    }
}
