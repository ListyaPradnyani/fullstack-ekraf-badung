<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landing_section_id')->constrained('landing_sections')->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('subtitle', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('link_url')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['landing_section_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_items');
    }
};
