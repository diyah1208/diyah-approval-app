<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // jika tabel users belum ada (mis. fresh install) -> buat tabel lengkap (safe)
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name')->default('user');
                $table->string('role')->default('user');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
            return;
        }

        // jika tabel users sudah ada -> tambahkan hanya kolom yang belum ada
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name')->default('user')->after('id');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('name');
            }
        });
    }

    public function down(): void
    {
        // Hati-hati: drop hanya kalau ada
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'role')) {
                    $table->dropColumn('role');
                }
                // jangan otomatis drop name karena bisa dipakai oleh auth; hapus jika memang ingin.
                // if (Schema::hasColumn('users', 'name')) {
                //     $table->dropColumn('name');
                // }
            });
        }
    }
};
