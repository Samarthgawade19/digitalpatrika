<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Raw view log; written asynchronously so public page loads stay fast.
        // IPs are stored only as salted hashes (privacy) for unique-visitor counts.
        Schema::create('invitation_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->char('visitor_hash', 64);
            $table->string('device', 10)->nullable();   // mobile | tablet | desktop
            $table->string('referrer_host', 150)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['invitation_id', 'created_at']);
        });

        Schema::create('invitation_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('channel', 20);
            $table->char('visitor_hash', 64)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['invitation_id', 'created_at']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string'); // string | int | bool | json
            $table->string('group', 50)->default('general');
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 80);
            $table->nullableMorphs('subject');
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['action', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('invitation_shares');
        Schema::dropIfExists('invitation_views');
    }
};
