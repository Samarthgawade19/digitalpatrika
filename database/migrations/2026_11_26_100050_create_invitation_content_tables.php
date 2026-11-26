<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Per-invitation section toggles + order. JSON `settings` only for genuinely
        // section-specific options (e.g. background media, layout variant).
        Schema::create('invitation_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('section_type', 30);
            $table->boolean('enabled')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('heading_mr', 150)->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();

            $table->unique(['invitation_id', 'section_type']);
            $table->index(['invitation_id', 'sort_order']);
        });

        // Main wedding venue (one per invitation).
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('name_mr', 200)->nullable();
            $table->text('address')->nullable();
            $table->text('address_mr')->nullable();
            $table->string('city', 100)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('google_maps_url', 2048)->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150)->nullable();
            $table->string('title_mr', 150);
            $table->date('event_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            // Optional free-text date line for traditional (tithi) wording.
            $table->string('date_text_mr', 255)->nullable();
            // Venue fields are optional: when empty the main venue is shown.
            $table->string('venue_name', 200)->nullable();
            $table->text('address')->nullable();
            $table->string('map_url', 2048)->nullable();
            $table->text('description_mr')->nullable();
            // Key from a fixed icon set; never raw HTML/SVG.
            $table->string('icon', 30)->nullable();
            $table->foreignId('image_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['invitation_id', 'sort_order']);
        });

        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('side', 10);
            $table->string('relation_mr', 100)->nullable();
            $table->string('names_mr', 500);
            $table->string('note_mr', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['invitation_id', 'side', 'sort_order']);
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_file_id')->constrained()->cascadeOnDelete();
            $table->string('caption_mr', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['invitation_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('family_members');
        Schema::dropIfExists('events');
        Schema::dropIfExists('venues');
        Schema::dropIfExists('invitation_sections');
    }
};
