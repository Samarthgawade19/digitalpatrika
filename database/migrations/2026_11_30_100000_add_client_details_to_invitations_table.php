<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            // Managed-service mode: the admin creates invitations on behalf of a client
            // who ordered on WhatsApp (the client has no login).
            $table->string('client_name', 150)->nullable()->after('plan_id');
            $table->string('client_phone', 20)->nullable()->after('client_name')->index();
            $table->string('client_notes', 1000)->nullable()->after('client_phone');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['client_phone']);
            $table->dropColumn(['client_name', 'client_phone', 'client_notes']);
        });
    }
};
