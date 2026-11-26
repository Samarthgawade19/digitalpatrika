<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->constrained()->restrictOnDelete();
            // Plan currently applied (free plan or the plan of the paid order).
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();

            // Public URL: https://domain/{slug}. Unique across ALL rows (incl. soft-deleted)
            // so an old link can never be hijacked by another customer.
            $table->string('slug', 80)->unique();

            // Couple: Marathi is primary; English is used for SEO titles / Latin display.
            $table->string('bride_name', 100)->nullable();
            $table->string('groom_name', 100)->nullable();
            $table->string('bride_name_mr', 150)->nullable();
            $table->string('groom_name_mr', 150)->nullable();
            // Honorific shown before names (template/lang default when null).
            $table->string('bride_title_mr', 50)->nullable();
            $table->string('groom_title_mr', 50)->nullable();
            // Short line under the name, e.g. qualification / profession.
            $table->string('bride_about_mr', 255)->nullable();
            $table->string('groom_about_mr', 255)->nullable();
            $table->foreignId('bride_photo_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->foreignId('groom_photo_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->foreignId('couple_photo_id')->nullable()->constrained('media_files')->nullOnDelete();
            // Hero background: image OR looping muted video.
            $table->foreignId('hero_background_id')->nullable()->constrained('media_files')->nullOnDelete();

            // Wedding moment, stored in the app timezone (Asia/Kolkata). `timezone` lets the
            // public page render an absolute ISO-8601 timestamp for the countdown.
            $table->dateTime('wedding_at')->nullable();
            $table->string('timezone', 40)->default('Asia/Kolkata');

            // Content (Marathi primary, English optional).
            $table->string('headline_mr', 150)->nullable();
            $table->string('tagline_mr', 255)->nullable();
            $table->text('introduction_mr')->nullable();
            $table->text('introduction_en')->nullable();
            $table->text('message_mr')->nullable();
            $table->text('message_en')->nullable();
            $table->text('shloka_mr')->nullable();
            $table->string('closing_names_mr', 500)->nullable();

            // Music & video.
            $table->foreignId('music_track_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('music_autoplay')->default(true);
            // Only the validated provider + id are stored; embed URLs are rebuilt server-side.
            $table->string('video_provider', 20)->nullable();
            $table->string('video_id', 50)->nullable();

            // Customer theme overrides, validated against the template's allowed tokens.
            $table->json('theme_overrides')->nullable();

            // SEO overrides (auto-generated when null).
            $table->string('seo_title', 150)->nullable();
            $table->string('seo_description', 300)->nullable();

            // Lifecycle.
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->string('suspension_reason', 255)->nullable();

            // Builder progress (furthest step the customer reached).
            $table->unsignedTinyInteger('builder_step')->default(1);

            // Denormalised counters (detail rows live in invitation_views / invitation_shares).
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('shares_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'expires_at']);
            $table->index('wedding_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
