<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Existing accounts predate email verification and already had access.
        // Preserve that access while requiring verification for new registrations.
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        // Keep verification timestamps on rollback; some accounts may have
        // completed a real verification after this migration was applied.
    }
};
