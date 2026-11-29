<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            // Optional custom WhatsApp message (default wording comes from lang/mr/share.php).
            $table->text('share_message_mr')->nullable()->after('closing_names_mr');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn('share_message_mr');
        });
    }
};
