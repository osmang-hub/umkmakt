<?php

namespace App\Console\Commands;

use App\Models\Umkm;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ImportLegacyUmkm extends Command
{
    protected $signature = 'umkm:import-legacy {--dry-run : Periksa jumlah data tanpa menyimpan}';

    protected $description = 'Salin data UMKM dari database umkmakt ke direktori SCAN UMKM AKT';

    public function handle(): int
    {
        $records = DB::connection('legacy_umkm')
            ->table('data_ekonomi')
            ->where('kategori', 'UMKM')
            ->orderBy('id')
            ->get(['id', 'nama_tempat', 'jenis_umkm', 'alamat', 'titik_koordinat', 'foto']);

        if ($records->isEmpty()) {
            $this->warn('Tidak ada data dengan kategori UMKM di database sumber.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->info("Ditemukan {$records->count()} data UMKM. Belum ada data atau foto yang disalin.");

            return self::SUCCESS;
        }

        $sourceDirectory = rtrim((string) config('umkm.legacy_photo_directory'), '\\/');
        $missingPhotos = 0;
        $imported = 0;

        foreach ($records as $record) {
            [$latitude, $longitude] = $this->coordinates($record->titik_koordinat);
            $photoPath = $this->copyPhoto($sourceDirectory, $record->foto);

            if ($record->foto && ! $photoPath) {
                $missingPhotos++;
            }

            Umkm::updateOrCreate(
                ['legacy_id' => (int) $record->id],
                [
                    'nama_tempat' => trim((string) $record->nama_tempat),
                    'jenis_umkm' => Umkm::canonicalCategory($record->jenis_umkm),
                    'alamat' => $this->nullableText($record->alamat),
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'foto_path' => $photoPath,
                ],
            );

            $imported++;
        }

        $this->info("{$imported} data UMKM berhasil disalin atau diperbarui.");
        if ($missingPhotos > 0) {
            $this->warn("{$missingPhotos} foto tidak ditemukan; data tetap diimpor tanpa foto.");
        }

        return self::SUCCESS;
    }

    /** @return array{float|null, float|null} */
    private function coordinates(?string $value): array
    {
        if (! $value || count($parts = explode(',', trim($value), 2)) !== 2) {
            return [null, null];
        }

        $latitude = trim($parts[0]);
        $longitude = trim($parts[1]);

        if (! is_numeric($latitude) || ! is_numeric($longitude)) {
            return [null, null];
        }

        $latitude = (float) $latitude;
        $longitude = (float) $longitude;

        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            return [null, null];
        }

        return [$latitude, $longitude];
    }

    private function nullableText(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function copyPhoto(string $sourceDirectory, ?string $filename): ?string
    {
        $filename = trim((string) $filename);
        if ($filename === '' || basename($filename) !== $filename || $sourceDirectory === '') {
            return null;
        }

        $source = $sourceDirectory.DIRECTORY_SEPARATOR.$filename;
        if (! File::isFile($source)) {
            return null;
        }

        $relativePath = 'umkm/legacy/'.$filename;
        $target = Storage::disk('public')->path($relativePath);
        File::ensureDirectoryExists(dirname($target));

        if (! File::exists($target)) {
            File::copy($source, $target);
        }

        return $relativePath;
    }
}
