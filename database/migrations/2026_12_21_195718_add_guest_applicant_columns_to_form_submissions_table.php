<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('form_submissions', function (Blueprint $table) {
            $table->foreignId('umkm_id')->nullable()->change();
            $table->foreignId('user_id')->nullable()->change();

            $table->string('registration_code', 32)->unique()->nullable()->after('id');
            $table->string('applicant_type', 30)->default('pelaku_usaha')->after('registration_code'); // pelaku_usaha, komunitas
            $table->string('applicant_name')->nullable()->after('applicant_type');
            $table->string('applicant_email')->nullable()->index()->after('applicant_name');
            $table->string('applicant_phone', 30)->nullable()->after('applicant_email');
        });
    }

    public function down(): void
    {
        Schema::table('form_submissions', function (Blueprint $table) {
            $table->dropColumn([
                'registration_code',
                'applicant_type',
                'applicant_name',
                'applicant_email',
                'applicant_phone',
            ]);
            $table->foreignId('umkm_id')->nullable(false)->change();
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
