<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Chapter 4.1: an account is verified only when its identity was approved.
     * Older rows were flipped by the removed manual verify path, so the flag is
     * realigned with the identity decision it must always mirror.
     */
    public function up(): void
    {
        DB::table('users')
            ->where('identity_status', 'verified')
            ->where('is_verified', false)
            ->update(['is_verified' => true]);

        DB::table('users')
            ->where(fn ($query) => $query
                ->whereNull('identity_status')
                ->orWhere('identity_status', '!=', 'verified'))
            ->where('is_verified', true)
            ->update(['is_verified' => false]);
    }

    public function down(): void
    {
        // The previous flag values were inconsistent; there is nothing to restore.
    }
};
