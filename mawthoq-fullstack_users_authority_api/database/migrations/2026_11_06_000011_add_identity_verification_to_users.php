<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chapter 4.1 + 16.4: identity verification for every self-registered
     * account. The image itself stays on the private disk; only its path and
     * the review outcome live in the database.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('identity_status', 20)->default('unsubmitted')->after('is_verified');
            $table->string('identity_document_type', 20)->nullable()->after('identity_status');
            $table->timestamp('identity_submitted_at')->nullable()->after('identity_document_type');
            $table->foreignId('identity_reviewed_by')->nullable()->after('identity_submitted_at')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('identity_reviewed_at')->nullable()->after('identity_reviewed_by');
            $table->string('identity_review_notes', 500)->nullable()->after('identity_reviewed_at');

            $table->index('identity_status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['identity_reviewed_by']);
            $table->dropColumn([
                'identity_status',
                'identity_document_type',
                'identity_submitted_at',
                'identity_reviewed_by',
                'identity_reviewed_at',
                'identity_review_notes',
            ]);
        });
    }
};
