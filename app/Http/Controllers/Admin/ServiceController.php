<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
        $validated = $this->withImage($request, $validated);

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

        $validated = $this->withImage($request, $validated, $service);

        $service->update($validated);

        return back()->with('success', 'Layanan pricelist berhasil diperbarui.');
    }

    /**
     * Hapus layanan pricelist.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $this->deleteLocalImage($service->gambar);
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
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    /**
     * Simpan foto upload (jika ada) dan buang foto lama; tanpa upload, foto lama dibiarkan.
     */
    private function withImage(Request $request, array $validated, ?Service $service = null): array
    {
        if ($request->hasFile('gambar')) {
            if ($service) {
                $this->deleteLocalImage($service->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('services', 'public');
        } else {
            unset($validated['gambar']);
        }

        return $validated;
    }

    private function deleteLocalImage(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://', 'img/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
