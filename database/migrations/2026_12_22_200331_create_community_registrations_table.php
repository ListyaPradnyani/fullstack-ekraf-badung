<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_komunitas');
            $table->string('slug')->nullable()->index();
            $table->string('nama_pengurus');
            $table->string('no_wa', 30);
            $table->string('email')->nullable();
            $table->string('instagram')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_registrations');
    }
};
