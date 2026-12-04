<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Data awal toko (3 game, 10 kategori, 120 layanan dari Google Sheets Price Normal) + 2 akun contoh + 3 penjoki.
 * Memakai DB::table agar tidak bergantung pada $fillable di model, dan hanya mengisi tabel yang masih kosong.
 * Jalankan: php artisan db:seed --class=PaimonSeeder
 *
 * PERINGATAN: password akun contoh ini hanya untuk development. Ganti sebelum dipakai sungguhan.
 */
class PaimonSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insertOrIgnore([
            ['name' => 'Admin', 'email' => 'admin@paimon.test', 'password' => Hash::make('password'), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pelanggan Contoh', 'email' => 'user@paimon.test', 'password' => Hash::make('password'), 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
        ]);

        if (DB::table('categories')->count() === 0) {
            foreach (config('paimon.kategori', []) as $kat) {
                DB::table('categories')->insert([
                    'nama' => $kat,
                    'slug' => Str::slug($kat),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $games = [
            ['nama_game' => 'Genshin Impact', 'slug' => 'genshin-impact', 'developer' => 'Hoyoverse', 'deskripsi' => 'Open world action RPG dari Hoyoverse', 'gambar' => 'https://i.pinimg.com/736x/dd/d6/7a/ddd67a00297de983b9c275294f4e66b6.jpg', 'icon' => null, 'theme' => 'gi'],
            ['nama_game' => 'Honkai: Star Rail', 'slug' => 'honkai-star-rail', 'developer' => 'Hoyoverse', 'deskripsi' => 'Turn-based space fantasy RPG', 'gambar' => 'img/games/honkai-star-rail.jpg', 'icon' => 'bi-train-front', 'theme' => 'hsr'],
            ['nama_game' => 'Zenless Zone Zero', 'slug' => 'zenless-zone-zero', 'developer' => 'Hoyoverse', 'deskripsi' => 'Urban fantasy action RPG', 'gambar' => 'img/games/zenless-zone-zero.webp', 'icon' => 'bi-lightning-charge', 'theme' => 'zzz'],
        ];

        if (DB::table('games')->count() === 0) {
            foreach ($games as $g) {
                DB::table('games')->insert($g + ['created_at' => $now, 'updated_at' => $now]);
            }
        }

        // [game, kategori, nama_layanan, harga, estimasi_hari, estimasi_jam]
        $services = [
            ['Genshin Impact', 'Archon Quest', 'Traveler', 15000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'Mondstat', 8000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'Liyue', 13000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'Inazuma', 13000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'Sumeru', 15000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'Fontaine', 15000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'Natlan', 15000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'NodKrai', 20000, 2, 48],
            ['Genshin Impact', 'Archon Quest', 'Snezhnanya', 20000, 2, 48],
            ['Genshin Impact', 'Quest', 'Quest Story Character B5', 15000, 2, 48],
            ['Genshin Impact', 'Quest', 'Quest Story Character B4', 13000, 2, 48],
            ['Genshin Impact', 'Quest', 'Quest Dunia', 20000, 2, 48],
            ['Genshin Impact', 'Event', 'Main Event Patch (Mini Game)', 20000, 2, 48],
            ['Genshin Impact', 'Event', 'Main Event Patch (Quest)', 15000, 2, 48],
            ['Genshin Impact', 'Event', 'Side Event Patch', 15000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Mondstat', 100000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Mondstat (1%)', 750, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Liyue', 150000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Liyue (1%)', 1250, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Inazuma', 200000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Inazuma (1%)', 1500, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Sumeru Hutan', 300000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Sumeru Hutan (1%)', 2500, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Sumeru Desert', 500000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Sumeru Desert (1%)', 4500, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Fontaine', 230000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Fontaine (1%)', 1800, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Natlan', 300000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Natlan (1%)', 2250, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Nod Krai', 350000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Nod Krai (1%)', 4000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Snezhnaya', 150000, 2, 48],
            ['Genshin Impact', 'Explore (Main World)', 'Snezhnaya (1%)', 1250, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Enkanomiya', 80000, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Enkanomiya (1%)', 500, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'The Chasm', 120000, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'The Chasm (1%)', 850, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Sea of the Baygone', 120000, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Sea of the Baygone (1%)', 850, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Chenyu Vale', 100000, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Chenyu Vale (1%)', 850, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Dragonspine', 40000, 2, 48],
            ['Genshin Impact', 'Explore (Side World)', 'Dragonspine (1%)', 200, 2, 48],
            ['Genshin Impact', 'Daily Piloting', 'Piloting Regular (Harian)', 3000, 2, 48],
            ['Genshin Impact', 'Daily Piloting', 'Piloting Gold (Mingguan)', 30000, 2, 48],
            ['Genshin Impact', 'Daily Piloting', 'Piloting VIP Standard (Bulanan)', 150000, 2, 48],
            ['Genshin Impact', 'Daily Piloting', 'Piloting VIP Premium (1 Patch)', 250000, 2, 48],
            ['Genshin Impact', 'End Game', 'Imaginarium Teater', 25000, 2, 48],
            ['Genshin Impact', 'End Game', 'Spiral Abys', 25000, 2, 48],
            ['Genshin Impact', 'End Game', 'Stygian Onslought', 15000, 2, 48],
            ['Genshin Impact', 'Other Services', 'Leveling Character', 35000, 2, 48],
            ['Genshin Impact', 'Other Services', 'Leveling Senjata', 25000, 2, 48],
            ['Genshin Impact', 'Other Services', 'Well Build Chara', 80000, 2, 48],
            ['Genshin Impact', 'Other Services', 'Currency / Interwinet Fate / IF', 30000, 2, 48],
            ['Genshin Impact', 'Other Services', 'Mancing Senjata', 20000, 2, 48],
            ['Honkai: Star Rail', 'Quest', 'Act Bundle', 140000, 2, 48],
            ['Honkai: Star Rail', 'Quest', 'Quest Trailblaze', 15000, 2, 48],
            ['Honkai: Star Rail', 'Quest', 'Quest Adventure', 12000, 2, 48],
            ['Honkai: Star Rail', 'Quest', 'Quest Companion', 12000, 2, 48],
            ['Honkai: Star Rail', 'Event', 'Main Event Patch', 25000, 2, 48],
            ['Honkai: Star Rail', 'Event', 'Side Event Patch', 15000, 2, 48],
            ['Honkai: Star Rail', 'Event', 'Old Event', 10000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Herta Space Station (all map)', 30000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Herta Space Station (part)', 7000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Belobog (All Map)', 40000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Belobog (part)', 7000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Xianzhou Luofu (All Map)', 45000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Xianzhou Luofu (Part)', 7000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Penacony (All Map)', 90000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Penacony (Part)', 10000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Amphoreus (All Map)', 105000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Amphoreus (Part)', 10000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Planacardia (All Map)', 120000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Planacardia (Part)', 12000, 2, 48],
            ['Honkai: Star Rail', 'Explore', 'Astropolis', 35000, 2, 48],
            ['Honkai: Star Rail', 'Daily Piloting', 'Piloting Daily', 5000, 2, 48],
            ['Honkai: Star Rail', 'Daily Piloting', 'Piloting Weekly', 50000, 2, 48],
            ['Honkai: Star Rail', 'Daily Piloting', 'Piloting Patch', 150000, 2, 48],
            ['Honkai: Star Rail', 'End Game', 'Pure Fiction', 40000, 2, 48],
            ['Honkai: Star Rail', 'End Game', 'Apocalyptic Shadow', 50000, 2, 48],
            ['Honkai: Star Rail', 'End Game', 'Memory of Chaos', 60000, 2, 48],
            ['Honkai: Star Rail', 'End Game', 'Anomaly Arbitration', 140000, 2, 48],
            ['Honkai: Star Rail', 'End Game', 'Divergent Universe', 185000, 2, 48],
            ['Honkai: Star Rail', 'End Game', 'Curency Wars', 410000, 2, 48],
            ['Honkai: Star Rail', 'End Game', 'Curency Wars Bundle', 25000, 2, 48],
            ['Zenless Zone Zero', 'Story', 'Season Bundle', 85000, 2, 48],
            ['Zenless Zone Zero', 'Story', 'Season 1', 13000, 2, 48],
            ['Zenless Zone Zero', 'Story', 'Season 2', 11000, 2, 48],
            ['Zenless Zone Zero', 'Story', 'Season 3', 10000, 2, 48],
            ['Zenless Zone Zero', 'Story', 'Story Agent', 10000, 2, 48],
            ['Zenless Zone Zero', 'Quest', 'Quest Eksplorasi HDD', 10000, 2, 48],
            ['Zenless Zone Zero', 'Quest', 'Quest Pertempuran HDD', 5000, 2, 48],
            ['Zenless Zone Zero', 'Quest', 'Quest Urban HDD', 3000, 2, 48],
            ['Zenless Zone Zero', 'Event', 'Main Event Patch', 15000, 2, 48],
            ['Zenless Zone Zero', 'Event', 'Event Patch', 10000, 2, 48],
            ['Zenless Zone Zero', 'Event', 'Old Event', 8000, 2, 48],
            ['Zenless Zone Zero', 'Event', 'Old Event (Kisah Mimpi Musim Panas)', 12000, 2, 48],
            ['Zenless Zone Zero', 'Event', 'Old Event ( Kompetisi Elpis, Perjamuan Overlord)', 10000, 2, 48],
            ['Zenless Zone Zero', 'Explore', 'MewMew Officer', 16000, 2, 48],
            ['Zenless Zone Zero', 'Explore', 'Hingga Ke Tanah Yang Pucat', 20000, 2, 48],
            ['Zenless Zone Zero', 'Explore', 'Buyan Store', 35000, 2, 48],
            ['Zenless Zone Zero', 'Explore', 'Waifei Peninsula', 12000, 2, 48],
            ['Zenless Zone Zero', 'Explore', 'Roscalifier', 20000, 2, 48],
            ['Zenless Zone Zero', 'Daily Piloting', 'Piloting Regular', 2000, 2, 48],
            ['Zenless Zone Zero', 'Daily Piloting', 'Piloting Gold', 20000, 2, 48],
            ['Zenless Zone Zero', 'Daily Piloting', 'Piloting Premium', 110000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Shiyu Defense', 25000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Deadly Assault', 25000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Hollow Zero (kota layu dan dimensi tanpa arah', 15000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Hollow Zero Arpegio', 15000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Hollow Papago (MC Pyrois + W Engine)', 30000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Hollow Papago (All Story Eous)', 35000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Hollow Papago ( All Facility Upgrade)', 40000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Hollow Papago (season mission)', 15000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Hollow Papago (bundle 1)', 50000, 2, 48],
            ['Zenless Zone Zero', 'End Game', 'Tower Battle', 15000, 2, 48],
            ['Zenless Zone Zero', 'Other Services', 'Leveling Agent', 10000, 2, 48],
            ['Zenless Zone Zero', 'Other Services', 'Leveling W - Engine', 8000, 2, 48],
            ['Zenless Zone Zero', 'Other Services', 'Bundle Up Agent', 35000, 2, 48],
            ['Zenless Zone Zero', 'Other Services', 'Polychrome 1600', 22000, 2, 48],
        ];

        if (DB::table('services')->count() === 0) {
            $gameId = DB::table('games')->pluck('id', 'nama_game');
            $validCategories = DB::table('categories')->pluck('nama')->flip();

            // Peta foto layanan: "Game|Kategori|Nama layanan" => path di public/.
            // Bagian antara penanda di bawah DITULIS OTOMATIS oleh: php artisan services:export-images
            $images = [
                // <service-images>
                // </service-images>
            ];

            foreach ($services as [$game, $kategori, $nama, $harga, $hari, $jam]) {
                if (! isset($gameId[$game]) || ! isset($validCategories[$kategori])) {
                    continue;
                }

                DB::table('services')->insert([
                    'game_id' => $gameId[$game],
                    'kategori' => $kategori,
                    'nama_layanan' => $nama,
                    'gambar' => $images[$game.'|'.$kategori.'|'.$nama] ?? null,
                    'harga' => $harga,
                    'estimasi_hari' => $hari,
                    'estimasi_jam' => $jam,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        if (DB::table('boosters')->count() === 0) {
            DB::table('boosters')->insert([
                ['nama' => 'Penjoki 1 (Teyvat)', 'status' => 'kosong', 'catatan' => 'Siap menerima pesanan baru.', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Penjoki 2 (Astral)', 'status' => 'kosong', 'catatan' => 'Siap menerima pesanan baru.', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Penjoki 3 (New Eridu)', 'status' => 'kosong', 'catatan' => 'Siap menerima pesanan baru.', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
    }
}