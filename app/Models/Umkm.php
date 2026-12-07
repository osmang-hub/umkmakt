<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['nama_tempat', 'jenis_umkm', 'alamat', 'latitude', 'longitude', 'foto_path', 'legacy_id'])]
class Umkm extends Model
{
    public function photoUrl(): ?string
    {
        if (! $this->foto_path) {
            return null;
        }

        return Storage::disk(config('filesystems.umkm_photo_disk', 'public'))->url($this->foto_path);
    }

    public static function canonicalCategory(?string $category): string
    {
        $category = trim((string) $category);
        if ($category === '') {
            return 'UMKM Lainnya';
        }

        foreach (config('umkm.legacy_category_aliases', []) as $legacyCategory => $canonicalCategory) {
            if (mb_strtolower($category) === mb_strtolower($legacyCategory)) {
                return $canonicalCategory;
            }
        }

        foreach (config('umkm.categories', []) as $canonicalCategory) {
            if (mb_strtolower($category) === mb_strtolower($canonicalCategory)) {
                return $canonicalCategory;
            }
        }

        return $category;
    }

    /** @return list<string> */
    public static function legacyCategoryAliases(string $category): array
    {
        return array_keys(array_filter(
            config('umkm.legacy_category_aliases', []),
            fn (string $canonicalCategory): bool => $canonicalCategory === $category,
        ));
    }

    public function getJenisUmkmAttribute(?string $value): string
    {
        return self::canonicalCategory($value);
    }

    public function coordinatesForMaps(): ?string
    {
        $latitude = $this->normalizeCoordinate($this->latitude, 'latitude');
        $longitude = $this->normalizeCoordinate($this->longitude, 'longitude');

        if ($latitude === null || $longitude === null) {
            return null;
        }

        return $latitude.','.$longitude;
    }

    private function normalizeCoordinate(?string $value, string $axis): ?string
    {
        $value = trim((string) $value);

        if (! preg_match('/^\s*([NSEW])?\s*([+-]?\d+(?:[.,]\d+)?)\s*(?:(?:°|º)\s*(\d+(?:[.,]\d+)?)\s*(?:[\'′’]\s*(\d+(?:[.,]\d+)?)\s*(?:["″”])?)?)?\s*([NSEW])?\s*$/iu', $value, $matches)) {
            return null;
        }

        if (! empty($matches[1]) && ! empty($matches[5])) {
            return null;
        }

        $direction = strtoupper($matches[1] ?: ($matches[5] ?? ''));
        $validDirections = $axis === 'latitude' ? ['N', 'S'] : ['E', 'W'];

        if ($direction !== '' && ! in_array($direction, $validDirections, true)) {
            return null;
        }

        $degrees = (float) str_replace(',', '.', $matches[2]);
        $minutes = isset($matches[3]) && $matches[3] !== '' ? (float) str_replace(',', '.', $matches[3]) : 0.0;
        $seconds = isset($matches[4]) && $matches[4] !== '' ? (float) str_replace(',', '.', $matches[4]) : 0.0;

        if ($minutes >= 60 || $seconds >= 60) {
            return null;
        }

        $coordinate = abs($degrees) + ($minutes / 60) + ($seconds / 3600);

        if ($degrees < 0) {
            $coordinate *= -1;
        }

        if ($direction !== '') {
            $coordinate = abs($coordinate) * (in_array($direction, ['S', 'W'], true) ? -1 : 1);
        }

        $limit = $axis === 'latitude' ? 90 : 180;

        if (abs($coordinate) > $limit) {
            return null;
        }

        if ($coordinate === 0.0) {
            return '0';
        }

        return rtrim(rtrim(sprintf('%.7F', $coordinate), '0'), '.');
    }
}
