<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GameController extends Controller
{
    /**
     * Tampilkan daftar game di panel admin beserta fitur pencarian.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $games = Game::withCount('services')->withMin('services', 'harga')->when($search !== '', function ($query) use ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('nama_game', 'like', "%{$search}%")
                    ->orWhere('developer', 'like', "%{$search}%");
            });
        })
            ->orderBy('id')
            ->get();

        return view('admin.games.index', compact('games'));
    }

    /**
     * Simpan game baru dari modal Tambah Game.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGame($request);
        $validated['slug'] = $this->uniqueSlug($validated['nama_game']);
        $validated['icon'] = 'bi-controller';
        $validated['theme'] = 'gi';

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('games', 'public');
        }

        Game::create($validated);

        return back()->with('success', 'Game berhasil ditambahkan.');
    }

    /**
     * Perbarui data game dari modal Edit Game.
     */
    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $this->validateGame($request);

        if ($game->nama_game !== $validated['nama_game']) {
            $validated['slug'] = $this->uniqueSlug($validated['nama_game'], $game->id);
        }

        if ($request->hasFile('gambar')) {
            $this->deleteLocalImage($game->gambar);
            $validated['gambar'] = $request->file('gambar')->store('games', 'public');
        } else {
            unset($validated['gambar']);
        }

        $game->update($validated);

        return back()->with('success', 'Data game berhasil diperbarui.');
    }

    /**
     * Hapus game beserta seluruh layanannya.
     */
    public function destroy(Game $game): RedirectResponse
    {
        $this->deleteLocalImage($game->gambar);
        $game->delete();

        return back()->with('success', 'Game berhasil dihapus.');
    }

    private function validateGame(Request $request): array
    {
        return $request->validate([
            'nama_game' => ['required', 'string', 'max:100'],
            'developer' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'game';
        $slug = $base;
        $suffix = 2;

        while (
            Game::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function deleteLocalImage(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
