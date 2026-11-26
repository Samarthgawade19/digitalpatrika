<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 100);
            $table->string('name_mr', 150)->nullable();
            $table->text('description')->nullable();
            $table->text('description_mr')->nullable();
            // Money is stored in the smallest currency unit (paise) to avoid float errors.
            $table->unsignedInteger('price');
            $table->char('currency', 3)->default('INR');
            // How long a published invitation stays live; null = no expiry.
            $table->unsignedSmallInteger('validity_days')->nullable();
            // Feature limits are explicit typed columns, not JSON, so they can be queried/validated.
            $table->unsignedSmallInteger('max_gallery_images')->default(0);
            $table->unsignedSmallInteger('max_events')->default(3);
            $table->boolean('allows_music')->default(false);
            $table->boolean('allows_video')->default(false);
            $table->boolean('allows_background_video')->default(false);
            $table->boolean('allows_premium_templates')->default(false);
            $table->boolean('removes_branding')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
