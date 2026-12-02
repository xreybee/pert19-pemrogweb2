<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ReportAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('report.admin_email');
        $password = config('report.admin_password');
        if (!$email || !$password) {
            throw new \RuntimeException('Isi akun petugas laporan di .env.');
        }

        User::firstOrCreate(['email' => $email], [
            'name' => 'Petugas Laporan',
            'password' => Hash::make($password),
        ]);
    }
}
