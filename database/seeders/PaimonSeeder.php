<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data awal diambil dari prototipe HTML (3 game, 22 layanan) + 2 akun contoh.
 * Memakai DB::table agar tidak bergantung pada $fillable di model.
 * Jalankan: php artisan db:seed --class=PaimonSeeder
 *
 * Asumsi kolom (lihat README-FRONTEND.md):
 *   users   : name, email, password, role
 *   games   : nama_game, slug, developer, deskripsi, gambar, icon, theme
 *   services: game_id, kategori, nama_layanan, harga, estimasi_hari
 *
 * PERINGATAN: password akun contoh ini hanya untuk development. Ganti sebelum dipakai sungguhan.
 */
class PaimonSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insert([
            ['name' => 'Admin', 'email' => 'admin@paimon.test', 'password' => Hash::make('password'), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pelanggan Contoh', 'email' => 'user@paimon.test', 'password' => Hash::make('password'), 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $games = [
            ['nama_game' => 'Genshin Impact', 'slug' => 'genshin-impact', 'developer' => 'Hoyoverse', 'deskripsi' => 'Open world action RPG dari Hoyoverse', 'gambar' => 'https://i.pinimg.com/736x/dd/d6/7a/ddd67a00297de983b9c275294f4e66b6.jpg', 'icon' => null, 'theme' => 'gi'],
            ['nama_game' => 'Honkai: Star Rail', 'slug' => 'honkai-star-rail', 'developer' => 'Hoyoverse', 'deskripsi' => 'Turn-based space fantasy RPG', 'gambar' => null, 'icon' => 'bi-train-front', 'theme' => 'hsr'],
            ['nama_game' => 'Zenless Zone Zero', 'slug' => 'zenless-zone-zero', 'developer' => 'Hoyoverse', 'deskripsi' => 'Urban fantasy action RPG', 'gambar' => null, 'icon' => 'bi-lightning-charge', 'theme' => 'zzz'],
        ];

        $gameId = [];
        foreach ($games as $g) {
            $gameId[$g['nama_game']] = DB::table('games')->insertGetId($g + ['created_at' => $now, 'updated_at' => $now]);
        }

        // [game, kategori, nama_layanan, harga, estimasi_hari]
        $services = [
            ['Genshin Impact', 'Exploration', 'Natlan 100% Clear | Sub-Area Completion', 150000, 3],
            ['Genshin Impact', 'Exploration', 'Fontaine 100% Clear | Teleports, Chests', 110000, 3],
            ['Genshin Impact', 'Exploration', 'Mondstadt Dragonspine 100% Clear', 80000, 2],
            ['Genshin Impact', 'Exploration', 'Liyue Chasm 100% Clear | Full Sub-Area', 130000, 3],
            ['Genshin Impact', 'End-Game', 'Spiral Abyss 36 Star | Full Floor 9-12', 100000, 2],
            ['Genshin Impact', 'End-Game', 'Imaginarium Theater Full Clear', 90000, 2],
            ['Genshin Impact', 'Event', 'Side Event Clearance | Full Rewards Claimed', 25000, 1],
            ['Genshin Impact', 'Event', 'Main Event Clearance | Full Rewards Claimed', 50000, 2],
            ['Genshin Impact', 'Maintenance', 'Daily Commission 7 Hari | Resin + BP Daily', 70000, 7],
            ['Genshin Impact', 'Maintenance', 'Week Pass | Daily/Weekly Quests', 24000, 7],
            ['Genshin Impact', 'Maintenance', 'Month Pass | Daily/Weekly + Leveling', 150000, 30],
            ['Honkai: Star Rail', 'End-Game', 'Memory of Chaos 36 Star', 90000, 2],
            ['Honkai: Star Rail', 'End-Game', 'Pure Fiction Full Clear', 110000, 3],
            ['Honkai: Star Rail', 'End-Game', 'Apocalyptic Shadow Full Clear', 100000, 3],
            ['Honkai: Star Rail', 'Exploration', 'Penacony Exploration 100%', 120000, 4],
            ['Honkai: Star Rail', 'Exploration', 'Amphoreus Exploration 100%', 130000, 4],
            ['Honkai: Star Rail', 'Maintenance', 'Daily Task 7 Hari | Stamina + Assignments', 65000, 7],
            ['Honkai: Star Rail', 'Maintenance', 'Month Pass | Daily/Weekly', 140000, 30],
            ['Zenless Zone Zero', 'End-Game', 'Shiyu Defense Full Clear', 85000, 2],
            ['Zenless Zone Zero', 'End-Game', 'Hollow Zero Clear | Full Rewards', 105000, 3],
            ['Zenless Zone Zero', 'Event', 'Event Pass Clear | Full Rewards Claimed', 75000, 4],
            ['Zenless Zone Zero', 'Maintenance', 'Daily Task 7 Hari | Battery + Commissions', 60000, 7],
        ];

        foreach ($services as [$game, $kategori, $nama, $harga, $hari]) {
            DB::table('services')->insert([
                'game_id' => $gameId[$game], 'kategori' => $kategori, 'nama_layanan' => $nama,
                'harga' => $harga, 'estimasi_hari' => $hari, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
