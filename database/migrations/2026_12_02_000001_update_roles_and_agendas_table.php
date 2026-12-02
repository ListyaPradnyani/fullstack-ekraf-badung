<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('user')->change();
        });

        Schema::table('agendas', function (Blueprint $table) {
            $table->string('jenis', 30)->default('meeting')->after('nama')->index();
            $table->string('peserta', 255)->nullable()->after('lokasi');
            $table->string('tautan', 255)->nullable()->after('peserta');
            $table->text('deskripsi')->nullable()->after('tautan');
            $table->foreignId('user_id')->nullable()->after('deskripsi')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['jenis', 'peserta', 'tautan', 'deskripsi']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 10)->default('user')->change();
        });
    }
};
