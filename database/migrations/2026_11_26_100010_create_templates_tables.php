<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            // "key" maps to resources/views/templates/{key}; must be a safe identifier.
            $table->string('key', 50)->unique();
            $table->string('name', 100);
            $table->string('name_mr', 150)->nullable();
            $table->text('description')->nullable();
            $table->text('description_mr')->nullable();
            $table->string('preview_image_path')->nullable();
            // Template design tokens (colours, fonts) — genuinely flexible, so JSON.
            $table->json('default_theme')->nullable();
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('template_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained()->cascadeOnDelete();
            $table->string('section_type', 30);
            $table->boolean('is_default_enabled')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->json('default_settings')->nullable();
            $table->timestamps();

            $table->unique(['template_id', 'section_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_sections');
        Schema::dropIfExists('templates');
    }
};
