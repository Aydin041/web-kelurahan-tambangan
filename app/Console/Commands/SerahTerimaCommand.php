<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class SerahTerimaCommand extends Command
{
    protected $signature = 'serah:terima';

    protected $description = 'Membuat akun Super Admin baru untuk kelurahan dan menonaktifkan Super Admin lama bila disetujui';

    public function handle(): int
    {
        $nama = $this->ask('Nama Super Admin kelurahan', 'Admin Kelurahan Tambangan');
        $email = $this->ask('Email Super Admin baru');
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

        $baru = User::create([
            'name' => $nama,
            'email' => $email,
            'password' => $password,
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        $this->info("Akun Super Admin kelurahan berhasil dibuat: {$baru->email}");

        $jumlahLain = User::where('role', 'super_admin')
            ->where('aktif', true)
            ->where('id', '!=', $baru->id)
            ->count();

        if ($jumlahLain > 0) {
            if ($this->confirm("Ditemukan {$jumlahLain} akun Super Admin aktif lain. Nonaktifkan semua akun Super Admin lain?", false)) {
                User::where('role', 'super_admin')
                    ->where('id', '!=', $baru->id)
                    ->update(['aktif' => false]);

                $this->info("Sebanyak {$jumlahLain} akun Super Admin lain telah dinonaktifkan.");
            } else {
                $this->line('Akun Super Admin lain tetap aktif.');
            }
        }

        return self::SUCCESS;
    }
}
