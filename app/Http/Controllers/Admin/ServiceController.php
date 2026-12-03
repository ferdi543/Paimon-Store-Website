<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Tampilkan pricelist layanan joki dengan tab game, filter kategori, dan pencarian.
     */
    public function index(Request $request): View
    {
        $games = Game::withCount('services')->orderBy('id')->get();
        $categories = Category::withCount('services')->orderBy('id')->get();
        $search = trim((string) $request->query('q', ''));
        $gameId = $request->query('game');
        $kategori = $request->query('kategori');

        $services = Service::with('game')
            ->when($gameId, fn ($query) => $query->where('game_id', $gameId))
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->when($search !== '', fn ($query) => $query->where('nama_layanan', 'like', "%{$search}%"))
            ->orderBy('game_id')
            ->orderBy('kategori')
            ->orderBy('harga')
            ->get();

        return view('admin.services.index', compact('games', 'services', 'categories'));
    }

    /**
     * Simpan layanan pricelist baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['estimasi_jam'] ??= $validated['estimasi_hari'] * 24;
        $validated['is_active'] = true;

        Service::create($validated);

        return back()->with('success', 'Layanan pricelist berhasil ditambahkan.');
    }

    /**
     * Perbarui layanan pricelist.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['estimasi_jam'] ??= $validated['estimasi_hari'] * 24;

        $service->update($validated);

        return back()->with('success', 'Layanan pricelist berhasil diperbarui.');
    }

    /**
     * Hapus layanan pricelist.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return back()->with('success', 'Layanan pricelist berhasil dihapus.');
    }

    private function validateService(Request $request): array
    {
        return $request->validate([
            'game_id' => ['required', 'integer', 'exists:games,id'],
            'kategori' => ['required', 'string', Rule::exists('categories', 'nama')],
            'nama_layanan' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'estimasi_hari' => ['required', 'integer', 'min:1', 'max:365'],
            'estimasi_jam' => ['nullable', 'integer', 'min:1', 'max:8760'],
        ]);
    }
}
