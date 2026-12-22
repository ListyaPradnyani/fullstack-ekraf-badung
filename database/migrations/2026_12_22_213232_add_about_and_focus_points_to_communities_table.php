<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            if (!Schema::hasColumn('communities', 'about')) {
                $table->text('about')->nullable()->after('description');
            }
            if (!Schema::hasColumn('communities', 'focus_points')) {
                $table->json('focus_points')->nullable()->after('about');
            }
        });
    }

    public function down(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            $table->dropColumn(['about', 'focus_points']);
        });
    }
};
