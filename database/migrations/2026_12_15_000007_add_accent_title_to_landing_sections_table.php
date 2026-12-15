<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('landing_sections', 'accent_title')) {
            Schema::table('landing_sections', function (Blueprint $table) {
                $table->string('accent_title', 180)->nullable()->after('title');
            });
        }

        DB::table('landing_sections')
            ->where('key', 'hero')
            ->whereNull('accent_title')
            ->update(['accent_title' => 'buat semua orang.']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('landing_sections', 'accent_title')) {
            Schema::table('landing_sections', function (Blueprint $table) {
                $table->dropColumn('accent_title');
            });
        }
    }
};
