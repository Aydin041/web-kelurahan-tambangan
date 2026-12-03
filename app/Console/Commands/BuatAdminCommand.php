<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class BuatAdminCommand extends Command
{
    /**
     * Nama dan signature perintah artisan.
     */
    protected $signature = 'admin:buat
                            {--nama= : Nama lengkap Super Admin}
                            {--email= : Alamat email Super Admin}';

    /**
     * Deskripsi perintah artisan.
     */
    protected $description = 'Membuat akun Super Admin baru secara interaktif';

    /**
     * Jalankan perintah artisan.
     */
    public function handle(): int
    {
        $nama = $this->option('nama') ?: $this->ask('Nama lengkap Super Admin');
        $email = $this->option('email') ?: $this->ask('Email Super Admin');
        $password = $this->secret('Password (minimal 10 karakter)');
        $passwordConfirmation = $this->secret('Ulangi password');

        $validator = Validator::make(
            [
                'name' => $nama,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:10', 'confirmed'],
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 10 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $nama,
            'email' => $email,
            'password' => $password,
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        $this->info("Akun Super Admin berhasil dibuat: {$user->email}");

        return self::SUCCESS;
    }
}
