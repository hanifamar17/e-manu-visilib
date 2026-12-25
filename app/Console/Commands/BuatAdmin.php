<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class BuatAdmin extends Command
{
    protected $signature = 'visilib:admin {email} {nama=Admin}';
    protected $description = 'Buat / reset akun petugas perpustakaan';

    public function handle(): int
    {
        $pw = (string) $this->secret('Kata sandi (min. 8 karakter)');
        if (strlen($pw) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');
            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $this->argument('email')],
            ['name' => $this->argument('nama'), 'password' => Hash::make($pw)]
        );
        $this->info('Akun siap.');
        return self::SUCCESS;
    }
}
