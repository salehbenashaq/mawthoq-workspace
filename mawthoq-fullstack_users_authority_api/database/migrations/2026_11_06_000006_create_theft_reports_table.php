<?php

declare(strict_types=1);

use App\Enums\TheftReportStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chapter 13.6 + 9: theft reports are kept forever, even after the device
     * is recovered and the report resolved.
     */
    public function up(): void
    {
        Schema::create('theft_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('device_id')->constrained()->restrictOnDelete();
            $table->foreignId('reporter_id')->constrained('users')->restrictOnDelete();
            $table->text('incident_details');
            $table->string('police_report_number', 64)->nullable();
            $table->string('evidence_path')->nullable();
            $table->enum('status', TheftReportStatus::values())
                ->default(TheftReportStatus::Active->value);
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->timestamps();

            $table->index(['device_id', 'status']);
            $table->index('reporter_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theft_reports');
    }
};
