<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Migrasi data (tanpa perubahan skema): akun yang dibuat sebelum verifikasi email
// diberlakukan dianggap sudah terverifikasi, supaya tidak terkunci saat login.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->whereNull('email_verified_at')->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        // Sengaja kosong: akun lama tidak bisa dibedakan lagi dari yang diverifikasi lewat email.
    }
};
