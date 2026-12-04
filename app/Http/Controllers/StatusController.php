<?php

namespace App\Http\Controllers;

use App\Services\WorkProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusController extends Controller
{
    /**
     * Data halaman Status Pengerjaan (otomatis merender Blade jika view sudah dibuat,
     * atau mengembalikan JSON jika belum ada UI / diminta via JSON).
     */
    public function index(Request $request, WorkProgressService $progress): View|JsonResponse
    {
        $snapshot = $progress->buildPublicSnapshot();

        if ($request->expectsJson() || ! view()->exists('status.index')) {
            return response()->json($snapshot);
        }

        // Pencarian invoice ("Cek Pesanan"): ?invoice=PS-20261204-XXXXX
        $invoice = trim((string) $request->query('invoice', ''));
        $lookup = $invoice !== '' ? $progress->lookupByInvoice($invoice) : null;

        return view('status.index', $snapshot + [
            'searched' => $invoice,
            'lookup' => $lookup,
        ]);
    }

    /**
     * Endpoint JSON untuk pembaruan real-time status worker & waktu berjalan di browser.
     */
    public function feed(WorkProgressService $progress): JsonResponse
    {
        return response()->json($progress->buildPublicSnapshot());
    }
}
