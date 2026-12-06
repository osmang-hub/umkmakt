<?php

namespace App\Console\Commands;

use App\Models\AdminUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Membuat akun administrator SCAN UMKM AKT';

    public function handle(): int
    {
        $name = $this->ask('Nama admin');
        $username = $this->ask('Username admin');

        if (! is_string($name) || trim($name) === '' || ! is_string($username) || trim($username) === '' || mb_strlen(trim($username)) > 50) {
            $this->error('Nama dan username admin (maksimal 50 karakter) wajib diisi.');

            return self::FAILURE;
        }

        if (AdminUser::where('username', trim($username))->exists()) {
            $this->error('Username tersebut sudah digunakan.');

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi admin (minimal 12 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');

        if (! is_string($password) || strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Kata sandi harus minimal 12 karakter dan kedua isian harus sama.');

            return self::FAILURE;
        }

        AdminUser::create([
            'nama' => trim($name),
            'username' => mb_strtolower(trim($username)),
            'password_hash' => Hash::make($password),
        ]);

        $this->info('Akun admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
