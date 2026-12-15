<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Accounts that existed before registration required an email code are
     * treated as verified. New accounts are created with a null value and
     * must confirm the code before they can log in.
     */
    public function up(): void
    {
        $pendingRegistrations = DB::table('verification_codes')
            ->where('purpose', 'registration')
            ->whereNull('consumed_at')
            ->pluck('user_id');

        DB::table('users')
            ->whereNull('email_verified_at')
            ->whereNotIn('id', $pendingRegistrations)
            ->update(['email_verified_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        // This backfill cannot be reversed without touching legitimate data.
    }
};
