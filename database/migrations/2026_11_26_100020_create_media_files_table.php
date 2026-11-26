<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Single registry of every uploaded file. Binary data is never stored in the DB:
        // only disk + path, so the disk can be swapped (local → S3/R2) without schema changes.
        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // Null owner = admin library file (e.g. stock music) available to everyone.
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('kind', 10);          // image | audio | video
            $table->string('collection', 40);    // gallery, couple_photo, hero_background, music ...
            $table->string('disk', 30);
            $table->string('path');               // generated, never derived from the original filename
            $table->string('mime_type', 100);
            $table->string('extension', 10);
            $table->unsignedBigInteger('size_bytes');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            // Generated derivatives, e.g. {"webp": "...", "thumb": "...", "md": "..."}
            $table->json('conversions')->nullable();
            // Sanitised original name for display only.
            $table->string('original_name')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'collection']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_files');
    }
};
