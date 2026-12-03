<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Tambah kategori layanan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['nama' => trim((string) $request->input('nama'))]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:categories,nama'],
        ]);

        Category::create([
            'nama' => $validated['nama'],
            'slug' => $this->uniqueSlug($validated['nama']),
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Ubah nama kategori dan sinkronkan ke seluruh layanan terkait.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $request->merge(['edit_nama' => trim((string) $request->input('edit_nama'))]);

        $validated = $request->validate([
            'edit_nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'nama')->ignore($category->id),
            ],
        ]);

        $oldName = $category->nama;
        $newName = $validated['edit_nama'];

        DB::transaction(function () use ($category, $oldName, $newName) {
            $category->update([
                'nama' => $newName,
                'slug' => $this->uniqueSlug($newName, $category->id),
            ]);

            if ($oldName !== $newName) {
                Service::where('kategori', $oldName)->update(['kategori' => $newName]);
            }
        });

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori jika tidak sedang dipakai oleh layanan apa pun.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if (Service::where('kategori', $category->nama)->exists()) {
            return back()->with('error', "Kategori \"{$category->nama}\" masih dipakai oleh layanan.");
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $suffix = 2;

        while (
            Category::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
