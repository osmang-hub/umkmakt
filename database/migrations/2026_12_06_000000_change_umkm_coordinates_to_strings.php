<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table): void {
            $table->string('latitude', 64)->nullable()->change();
            $table->string('longitude', 64)->nullable()->change();
        });
    }

    public function down(): void
    {
        $hasUnsupportedCoordinates = DB::table('umkms')
            ->get(['latitude', 'longitude'])
            ->contains(function (object $umkm): bool {
                if (! is_numeric($umkm->latitude) || ! is_numeric($umkm->longitude)) {
                    return true;
                }

                $latitude = (float) $umkm->latitude;
                $longitude = (float) $umkm->longitude;

                return $latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180;
            });

        if ($hasUnsupportedCoordinates) {
            throw new \RuntimeException('Cannot restore decimal coordinates while alphabetic or out-of-range coordinates exist.');
        }

        Schema::table('umkms', function (Blueprint $table): void {
            $table->decimal('latitude', 10, 7)->nullable()->change();
            $table->decimal('longitude', 10, 7)->nullable()->change();
        });
    }
};
