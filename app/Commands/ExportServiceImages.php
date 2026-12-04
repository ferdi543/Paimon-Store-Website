<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Mengekspor foto layanan yang di-upload lewat panel admin (storage/app/public/services)
 * ke public/img/services (ikut git) dan menulis pemetaannya langsung ke dalam database/seeders/PaimonSeeder.php
 * (di antara penanda <service-images>), supaya komputer anggota lain mendapat foto yang sama lewat seeder.
 *
 * Jalankan SEKALI di komputer yang database-nya sudah berisi foto: php artisan services:export-images
 */
class ExportServiceImages extends Command
{
    protected $signature = 'services:export-images';

    protected $description = 'Salin foto layanan hasil upload admin ke public/img/services dan buat peta untuk seeder';

    public function handle(): int
    {
        $rows = DB::table('services')
            ->join('games', 'games.id', '=', 'services.game_id')
            ->whereNotNull('services.gambar')
            ->where('services.gambar', '!=', '')
            ->select('games.nama_game', 'services.kategori', 'services.nama_layanan', 'services.gambar')
            ->get();

        File::ensureDirectoryExists(public_path('img/services'));

        $map = [];
        $copied = 0;

        foreach ($rows as $row) {
            $gambar = $row->gambar;
            $key = $row->nama_game.'|'.$row->kategori.'|'.$row->nama_layanan;

            // Sudah berupa URL atau file bawaan proyek: cukup dicatat apa adanya.
            if (Str::startsWith($gambar, ['http://', 'https://', 'img/'])) {
                $map[$key] = $gambar;
                continue;
            }

            if (! Storage::disk('public')->exists($gambar)) {
                $this->warn("File tidak ditemukan, dilewati: {$gambar} ({$row->nama_layanan})");
                continue;
            }

            $ext = pathinfo($gambar, PATHINFO_EXTENSION);
            $name = Str::slug($row->nama_game.' '.$row->kategori.' '.$row->nama_layanan).'.'.$ext;

            File::copy(Storage::disk('public')->path($gambar), public_path('img/services/'.$name));

            $map[$key] = 'img/services/'.$name;
            $copied++;
        }

        $lines = [];
        foreach ($map as $key => $path) {
            $lines[] = "                '".addcslashes($key, "'\\")."' => '".addcslashes($path, "'\\")."',";
        }

        $seederPath = database_path('seeders/PaimonSeeder.php');
        $seeder = File::get($seederPath);
        $pattern = '#(// <service-images>\R)(.*?)([ \t]*// </service-images>)#s';

        if (! preg_match($pattern, $seeder)) {
            $this->error('Penanda // <service-images> ... // </service-images> tidak ditemukan di PaimonSeeder.php');

            return self::FAILURE;
        }

        $block = $lines ? implode("\n", $lines)."\n" : '';
        $seeder = preg_replace_callback($pattern, fn ($m) => $m[1].$block.'                '.ltrim($m[3]), $seeder, 1);
        File::put($seederPath, $seeder);

        $this->info("Selesai: {$copied} file disalin, ".count($map).' layanan ditulis ke PaimonSeeder.php');
        $this->line('Lanjut: git add public/img/services database/seeders && git commit && git push');

        return self::SUCCESS;
    }
}