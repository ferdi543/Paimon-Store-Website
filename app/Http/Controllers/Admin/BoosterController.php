<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booster;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BoosterController extends Controller
{
    /**
     * Daftar worker (penjoki) beserta order aktif yang sedang ditangani.
     */
    public function index(Request $request): View|JsonResponse
    {
        $boosters = Booster::with(['activeOrder.game', 'activeOrder.items'])
            ->orderBy('id')
            ->get();

        if ($request->expectsJson() || ! view()->exists('admin.boosters.index')) {
            return response()->json(['boosters' => $boosters]);
        }

        return view('admin.boosters.index', compact('boosters'));
    }

    /**
     * Tambah worker (penjoki) baru.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'status' => ['nullable', 'string', Rule::in(['kosong', 'sibuk', 'offline'])],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $booster = Booster::create([
            'nama' => $validated['nama'],
            'status' => $validated['status'] ?? 'kosong',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['booster' => $booster], 201);
        }

        return back()->with('success', 'Worker berhasil ditambahkan.');
    }

    /**
     * Perbarui data atau status ketersediaan worker.
     */
    public function update(Request $request, Booster $booster): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(['kosong', 'sibuk', 'offline'])],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $booster->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['booster' => $booster->fresh()]);
        }

        return back()->with('success', 'Data worker berhasil diperbarui.');
    }

    /**
     * Hapus worker jika tidak sedang mengerjakan pesanan aktif.
     */
    public function destroy(Request $request, Booster $booster): RedirectResponse|JsonResponse
    {
        if ($booster->orders()->where('status', 'dikerjakan')->exists()) {
            $message = "Worker \"{$booster->nama}\" masih memiliki pesanan yang sedang dikerjakan.";

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $booster->delete();

        return $request->expectsJson()
            ? response()->json(['deleted' => true])
            : back()->with('success', 'Worker berhasil dihapus.');
    }
}
