<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah community_id ke umkm_form_fields (untuk form builder per komunitas)
        Schema::table('umkm_form_fields', function (Blueprint $table) {
            if (!Schema::hasColumn('umkm_form_fields', 'community_id')) {
                $table->foreignId('community_id')->nullable()->after('form_type')->constrained('communities')->cascadeOnDelete();
            }
        });

        // 2. Tambah community_id ke community_registrations (pendaftar per komunitas)
        Schema::table('community_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('community_registrations', 'community_id')) {
                $table->foreignId('community_id')->nullable()->after('id')->constrained('communities')->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('umkm_form_fields', function (Blueprint $table) {
            $table->dropForeign(['community_id']);
            $table->dropColumn('community_id');
        });

        Schema::table('community_registrations', function (Blueprint $table) {
            $table->dropForeign(['community_id']);
            $table->dropColumn('community_id');
        });
    }
};
