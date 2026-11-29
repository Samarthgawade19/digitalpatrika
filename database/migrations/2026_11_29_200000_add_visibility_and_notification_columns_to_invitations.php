<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            // Privacy-first: invitations are NOT indexed by search engines unless the couple opts in.
            // (WhatsApp / Facebook link previews work regardless.)
            $table->boolean('is_indexable')->default(false)->after('seo_description');
            // When the "expiring soon" reminder was sent (prevents duplicate mails).
            $table->timestamp('expiry_notified_at')->nullable()->after('expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn(['is_indexable', 'expiry_notified_at']);
        });
    }
};
