<?php

declare(strict_types=1);

use App\Enums\TransactionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chapter 13.4 + 7: seller-initiated ownership transfer with the buyer's
     * identification details captured at sale time (the buyer needs no
     * account in this version, hence buyer_id is nullable).
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('device_id')->constrained()->restrictOnDelete();
            $table->foreignId('seller_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('buyer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('buyer_full_name', 150);
            $table->string('buyer_national_id_or_passport', 32);
            $table->string('buyer_phone', 32)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->enum('status', TransactionStatus::values())
                ->default(TransactionStatus::Pending->value);
            $table->unsignedTinyInteger('holding_hours');
            $table->timestamp('holding_expires_at');
            $table->string('contract_pdf_path')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason', 500)->nullable();
            $table->timestamp('disputed_at')->nullable();
            $table->foreignId('initiated_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['device_id', 'status']);
            $table->index(['status', 'holding_expires_at']);
            $table->index('seller_id');
        });

        // Chapter 8.2: the approved holding window is 24..72 hours. Enforced by
        // the database as well as by the application so bad data cannot exist.
        DB::statement(
            'ALTER TABLE transactions ADD CONSTRAINT chk_transactions_holding_hours '
            .'CHECK (holding_hours BETWEEN 24 AND 72)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
